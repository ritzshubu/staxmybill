<?php

namespace App\Jobs;

use App\Models\Central\PendingRegistration;
use App\Tenant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Laravel\Passport\ClientRepository;

class ProvisionTenantWorkspace implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;
    public int $timeout = 2000;

    public function __construct(
        protected string $tenantId,
        protected bool $forceReprovision = false,
    ) {
        $this->onQueue('default');
    }

    public function handle(): void
    {
        set_time_limit(2000);
        ignore_user_abort(true);

        $tenant = Tenant::find($this->tenantId);

        if (! $tenant) {
            Log::error("ProvisionTenantWorkspace: Tenant {$this->tenantId} not found.");
            return;
        }

        if ($tenant->status === 'active' && ! $this->forceReprovision) {
            Log::info("ProvisionTenantWorkspace: Tenant {$this->tenantId} already active, skipping.");
            return;
        }

        try {
            $tenant->update(['status' => 'provisioning']);

            Log::info("ProvisionTenantWorkspace: Starting provisioning for {$this->tenantId}");

            $dbCreated = $this->createDatabase($tenant);
            Log::info("ProvisionTenantWorkspace: Database created/verified for {$this->tenantId}");

            $this->runMigrations($tenant);
            Log::info("ProvisionTenantWorkspace: Migrations complete for {$this->tenantId}");

            $this->seedDatabase($tenant, $dbCreated);
            Log::info("ProvisionTenantWorkspace: Seeding complete for {$this->tenantId}");

            $this->createAdminUser($tenant);
            Log::info("ProvisionTenantWorkspace: Admin user created for {$this->tenantId}");

            $this->installPassport($tenant);
            Log::info("ProvisionTenantWorkspace: Passport installed for {$this->tenantId}");

            $this->configureCompany($tenant);
            Log::info("ProvisionTenantWorkspace: Company configured for {$this->tenantId}");

            $this->copyDefaultImages($tenant);
            Log::info("ProvisionTenantWorkspace: Default images copied for {$this->tenantId}");

            $tenant->update(['status' => 'active']);

            $this->markRegistrationCompleted($tenant);

            Log::info("ProvisionTenantWorkspace: Tenant {$this->tenantId} provisioned successfully.");
        } catch (\Throwable $e) {
            Log::error("ProvisionTenantWorkspace: Failed for tenant {$this->tenantId}: {$e->getMessage()}", [
                'trace' => $e->getTraceAsString(),
            ]);

            $tenant->provisioning_error = $e->getMessage();
            $tenant->status = 'failed';
            $tenant->save();

            // Capture provisioning failure for super admin monitoring.
            // Wrapped because capture() already swallows errors, but we keep a belt-and-braces guard.
            try {
                \App\Models\Central\SystemLog::capture([
                    'tenant_id'       => $tenant->id,
                    'type'            => \App\Models\Central\SystemLog::TYPE_PROVISIONING,
                    'severity'        => \App\Models\Central\SystemLog::SEVERITY_CRITICAL,
                    'message'         => 'Tenant provisioning failed: ' . $e->getMessage(),
                    'context'         => [
                        'exception' => get_class($e),
                        'file'      => $e->getFile(),
                        'line'      => $e->getLine(),
                        'trace'     => collect(explode("\n", $e->getTraceAsString()))->take(15)->implode("\n"),
                    ],
                    'suggested_cause' => 'Check the database credentials, server connectivity, and tenant-side migrations. Use "Re-check" or re-run provisioning from the tenant detail page.',
                    'source'          => 'job.provision_tenant_workspace',
                ]);
            } catch (\Throwable $ignored) {}
        }
    }

    protected function createDatabase(Tenant $tenant): bool
    {
        // When admin-provided DB credentials exist, the database was already
        // created externally — just ensure tenancy_db_name is set.
        if ($tenant->hasDatabaseCredentials()) {
            $dbName = $tenant->tenancy_db_name;
            Log::info("ProvisionTenantWorkspace: Using admin-provided DB '{$dbName}' for tenant {$tenant->id}");

            return true; // treat as fresh for seeding
        }

        $dbName = config('tenancy.database.prefix') . $tenant->id . config('tenancy.database.suffix');

        $charset   = config('database.connections.central.charset', 'utf8mb4');
        $collation = config('database.connections.central.collation', 'utf8mb4_unicode_ci');

        $exists = DB::connection('central')
            ->select("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?", [$dbName]);

        $freshlyCreated = empty($exists);

        DB::connection('central')->statement(
            "CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET {$charset} COLLATE {$collation}"
        );

        // Make sure the tenant knows its database name before any run() calls
        $tenant->setInternal('tenancy_db_name', $dbName);
        $tenant->save();

        // Verify the tenant can resolve its database
        Log::info("ProvisionTenantWorkspace: DB name set to '{$dbName}' for tenant {$tenant->id}, freshly created: " . ($freshlyCreated ? 'yes' : 'no'));

        return $freshlyCreated;
    }

    protected function runMigrations(Tenant $tenant): void
    {
        $tenant->run(function () {
            // Drop all existing tables first to handle retries after failed provisioning
            Artisan::call('db:wipe', ['--force' => true]);

            Artisan::call('migrate', [
                '--path'     => [database_path('migrations/tenant')],
                '--realpath' => true,
                '--force'    => true,
            ]);
        });
    }

    protected function seedDatabase(Tenant $tenant, bool $freshDb = true): void
    {
        if (! $freshDb) {
            $hasData = false;
            $tenant->run(function () use (&$hasData) {
                try {
                    $hasData = DB::table('roles')->exists();
                } catch (\Throwable) {
                    $hasData = false;
                }
            });

            if ($hasData) {
                Log::info("ProvisionTenantWorkspace: Database already seeded for tenant {$tenant->id}, skipping.");
                return;
            }
        }

        $tenant->run(function () {
            Artisan::call('db:seed', [
                '--class' => 'DatabaseSeeder',
                '--force' => true,
            ]);
        });
    }

    protected function createAdminUser(Tenant $tenant): void
    {
        $email        = $tenant->admin_email ?? null;
        $passwordHash = $tenant->admin_password_hash ?? null;

        if (! $email || ! $passwordHash) {
            Log::warning("ProvisionTenantWorkspace: No admin credentials in tenant data for {$tenant->id}.");
            return;
        }

        $tenant->run(function () use ($email, $passwordHash) {
            $user = DB::table('users')->where('id', 1)->first();

            if ($user) {
                DB::table('users')->where('id', 1)->update([
                    'email'    => $email,
                    'password' => $passwordHash,
                ]);
            } else {
                DB::table('users')->insert([
                    'id'        => 1,
                    'firstname' => 'Admin',
                    'lastname'  => '',
                    'username'  => $email,
                    'email'     => $email,
                    'password'  => $passwordHash,
                    'phone'     => '',
                    'role_id'   => 1,
                    'statut'    => 1,
                    'is_all_warehouses' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        $tenant->admin_password_hash = null;
        $tenant->save();
    }

    protected function installPassport(Tenant $tenant): void
    {
        $tenant->run(function () {
            try {
                // Run Passport migrations if not in tenant migrations
                Artisan::call('migrate', [
                    '--path'  => 'vendor/laravel/passport/database/migrations',
                    '--force' => true,
                ]);

                // Create OAuth clients in the tenant database
                $clientRepository = app(ClientRepository::class);
                $appUrl = config('app.url') ?: 'http://localhost';

                $clientRepository->createPersonalAccessClient(
                    null,
                    'Laravel Personal Access Client',
                    $appUrl
                );

                $clientRepository->createPasswordGrantClient(
                    null,
                    'Laravel Password Grant Client',
                    $appUrl
                );

            } catch (\Throwable $e) {
                Log::warning("ProvisionTenantWorkspace: Passport install failed: {$e->getMessage()}");
            }
        });
    }

    protected function configureCompany(Tenant $tenant): void
    {
        $companyName = $tenant->company_name ?? null;

        if (! $companyName) {
            return;
        }

        $tenant->run(function () use ($companyName) {
            $exists = DB::table('companies')->where('id', 1)->exists();

            if ($exists) {
                DB::table('companies')->where('id', 1)->update([
                    'name' => $companyName,
                ]);
            } else {
                DB::table('companies')->insert([
                    'id'         => 1,
                    'name'       => $companyName,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    protected function copyDefaultImages(Tenant $tenant): void
    {
        $source = public_path('images/tenant-default');
        $destination = public_path('images/tenants/' . $tenant->id);

        if (! File::isDirectory($source)) {
            Log::warning("ProvisionTenantWorkspace: Default images template not found at {$source}");
            return;
        }

        File::copyDirectory($source, $destination);
    }

    protected function markRegistrationCompleted(Tenant $tenant): void
    {
        try {
            PendingRegistration::where('tenant_id', $tenant->id)
                ->whereIn('status', [
                    PendingRegistration::STATUS_PROVISIONING,
                    PendingRegistration::STATUS_PAID,
                ])
                ->update(['status' => PendingRegistration::STATUS_COMPLETED]);
        } catch (\Throwable $e) {
            Log::warning("ProvisionTenantWorkspace: Could not mark registration completed: {$e->getMessage()}");
        }
    }
}