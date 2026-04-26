<?php

namespace App\Http\Middleware;

use App\Models\Central\TenantSubscription;
use Closure;
use Illuminate\Http\Request;

class EnsureActiveSubscription
{
    public function handle(Request $request, Closure $next)
    {
        $tenant = tenant();

        if (! $tenant) {
            return $next($request);
        }

        $subscription = TenantSubscription::where('tenant_id', $tenant->id)
            ->whereIn('status', [
                TenantSubscription::STATUS_ACTIVE,
                TenantSubscription::STATUS_TRIAL,
            ])
            ->first();

        if (! $subscription || ! $subscription->isActive()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status'  => 'subscription_required',
                    'message' => 'Your subscription is inactive or expired. Please renew to continue.',
                ], 403);
            }

            return redirect()->route('billing.plans')
                ->with('error', 'Your subscription is inactive or expired. Please renew to continue.');
        }

        return $next($request);
    }
}
