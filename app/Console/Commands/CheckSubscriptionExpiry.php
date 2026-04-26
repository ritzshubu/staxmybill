<?php

namespace App\Console\Commands;

use App\Models\Central\TenantSubscription;
use App\Services\EmailNotificationService;
use App\Tenant;
use Illuminate\Console\Command;

class CheckSubscriptionExpiry extends Command
{
    protected $signature = 'subscriptions:check-expiry';

    protected $description = 'Send email notifications for expiring-soon and expired subscriptions';

    public function handle(): int
    {
        $this->checkExpiringSoon();
        $this->checkExpired();

        return self::SUCCESS;
    }

    protected function checkExpiringSoon(): void
    {
        $daysWarning = (int) config('tenancy.expiry_warning_days', 7);

        $subscriptions = TenantSubscription::where('status', TenantSubscription::STATUS_ACTIVE)
            ->whereNotNull('ends_at')
            ->whereDate('ends_at', '<=', now()->addDays($daysWarning))
            ->whereDate('ends_at', '>', now())
            ->with('tenant', 'plan')
            ->get();

        foreach ($subscriptions as $sub) {
            $tenant = $sub->tenant;
            if (! $tenant) {
                continue;
            }

            $cacheKey = "email_expiring_soon_{$sub->id}_" . $sub->ends_at->format('Y-m-d');
            if (cache()->has($cacheKey)) {
                continue;
            }

            EmailNotificationService::expiringSoon($tenant);

            cache()->put($cacheKey, true, $sub->ends_at);

            $this->info("Expiring-soon email sent for tenant {$tenant->id}");
        }
    }

    protected function checkExpired(): void
    {
        // Expire active subscriptions that have passed their end date
        $subscriptions = TenantSubscription::where('status', TenantSubscription::STATUS_ACTIVE)
            ->whereNotNull('ends_at')
            ->whereDate('ends_at', '<', now())
            ->with('tenant', 'plan')
            ->get();

        foreach ($subscriptions as $sub) {
            $tenant = $sub->tenant;
            if (! $tenant) {
                continue;
            }

            $sub->update(['status' => TenantSubscription::STATUS_EXPIRED]);

            EmailNotificationService::subscriptionExpired($tenant);

            $this->info("Expired email sent for tenant {$tenant->id}");
        }

        // Expire cancelled subscriptions that have reached their end date
        // (user cancelled but kept access until expiry — now revoke access)
        $cancelledExpired = TenantSubscription::where('status', TenantSubscription::STATUS_CANCELLED)
            ->whereNotNull('ends_at')
            ->whereDate('ends_at', '<', now())
            ->with('tenant', 'plan')
            ->get();

        foreach ($cancelledExpired as $sub) {
            $tenant = $sub->tenant;
            if (! $tenant) {
                continue;
            }

            $sub->update(['status' => TenantSubscription::STATUS_EXPIRED]);

            EmailNotificationService::planEnded($tenant);

            $this->info("Plan-ended email sent for tenant {$tenant->id} (was cancelled)");
        }
    }
}
