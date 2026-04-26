<?php

namespace App\Providers;

use App\Models\Central\CentralUser;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Stancl\Tenancy\Database\Models\Domain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomainOrSubdomain;

class RouteServiceProvider extends ServiceProvider
{
    /** @var string */
    protected $namespace = 'App\Http\Controllers';

    public const HOME = '/';

    public function boot()
    {
        Route::model('admin', CentralUser::class);
        Route::model('category', \App\Models\Central\KbCategory::class);
        Route::model('article', \App\Models\Central\KbArticle::class);

        parent::boot();
    }

    /**
     * Central vs tenant: when not installed, always load central routes (setup) so setup works on any host.
     * After install, load central on central domains and tenant routes on tenant domains.
     */
    public function map()
    {
        if (app()->runningInConsole()) {
            $this->mapCentralRoutes();
            return;
        }

        // Not installed: load central routes only (setup, landing). No tenant logic, no tenants table — same as before tenancy.
        if (! file_exists(base_path('storage/app/public/installed'))) {
            $this->mapCentralRoutes();
            return;
        }

        // Universal routes — gateway callbacks that may arrive on external domains (e.g. ngrok)
        $this->mapUniversalRoutes();

        $host = request()->getHost();
        $centralDomains = config('tenancy.central_domains', []);

        if (in_array($host, $centralDomains, true)) {
            $this->mapCentralRoutes();
        } elseif ($this->isTenantDomain($host)) {
            $this->mapTenantRoutes();
        } else {
            // Unknown domain (raw IP, random domain) — load central routes
            // so it doesn't crash trying to resolve a non-existent tenant.
            $this->mapCentralRoutes();
        }
    }

    /**
     * Routes that work on any domain (no tenant/central context required).
     * Reserved for payment gateway callbacks that redirect via external URLs.
     */
    protected function mapUniversalRoutes(): void
    {
        // Flutterwave v3 uses hosted checkout with redirect_url — no universal
        // callback route needed; the redirect goes to the tenant's own success page.
    }

    /**
     * Central (SaaS) routes — setup, landing, signup. No tenant context.
     */
    protected function mapCentralRoutes(): void
    {
        Route::middleware('web')
            ->namespace($this->namespace)
            ->group(base_path('routes/central.php'));
    }

    /**
     * Check if the host matches a known tenant domain.
     */
    protected function isTenantDomain(string $host): bool
    {
        try {
            // Full domain match (custom domains like shop.example.com)
            if (Domain::where('domain', $host)->exists()) {
                return true;
            }

            // Subdomain match: guest.stockysaas.site → look up "guest"
            foreach (config('tenancy.central_domains', []) as $central) {
                if (str_ends_with($host, '.' . $central)) {
                    $subdomain = substr($host, 0, -(strlen($central) + 1));

                    return Domain::where('domain', $subdomain)->exists();
                }
            }

            return false;
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Tenant routes — Stocky app (web, api, portal). Runs with tenant DB when host is tenant subdomain or custom domain.
     */
    protected function mapTenantRoutes(): void
    {
        $tenancy = [
            \App\Http\Middleware\RedirectSetupToCentral::class,
            PreventAccessFromCentralDomains::class,
            InitializeTenancyByDomainOrSubdomain::class,
            'tenant.active',
        ];

        Route::middleware(array_merge(['web'], $tenancy))
            ->namespace($this->namespace)
            ->group(base_path('routes/tenant_web.php'));

        Route::prefix('api')
            ->middleware(array_merge(['api'], $tenancy))
            ->namespace($this->namespace)
            ->group(base_path('routes/tenant_api.php'));

        Route::middleware(array_merge(['web'], $tenancy))
            ->namespace($this->namespace)
            ->group(base_path('routes/portal.php'));
    }
}
