<?php

namespace App\Services;

use App\Models\Central\Plan;
use App\Models\Central\TenantSubscription;

class TenantLimitsService
{
    protected ?Plan $plan = null;
    protected bool $resolved = false;

    protected function resolvePlan(): ?Plan
    {
        if ($this->resolved) {
            return $this->plan;
        }

        $this->resolved = true;
        $tenant = tenant();

        if (! $tenant) {
            return null;
        }

        $subscription = TenantSubscription::where('tenant_id', $tenant->id)
            ->whereIn('status', [
                TenantSubscription::STATUS_ACTIVE,
                TenantSubscription::STATUS_TRIAL,
                TenantSubscription::STATUS_CANCELLED,
            ])
            ->with('plan')
            ->latest()
            ->first();

        $this->plan = $subscription?->plan;

        return $this->plan;
    }

    public function getActivePlan(): ?Plan
    {
        return $this->resolvePlan();
    }

    public function hasFeature(string $feature): bool
    {
        $plan = $this->resolvePlan();

        return $plan ? $plan->hasFeature($feature) : false;
    }

    public function getMaxAllowed(string $limitKey): ?int
    {
        $plan = $this->resolvePlan();
        if (! $plan) {
            return 0;
        }
        $max = $plan->getLimit($limitKey);
        return $max < 0 ? null : $max;
    }

    public function getCurrentUsage(string $limitKey): int
    {
        $meta = Plan::AVAILABLE_LIMITS[$limitKey] ?? null;
        if (! $meta || ! class_exists($meta['model'])) {
            return 0;
        }
        try {
            return $meta['model']::count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public function hasReachedLimit(string $limitKey): bool
    {
        $plan = $this->resolvePlan();

        if (! $plan) {
            return true;
        }

        $max = $plan->getLimit($limitKey);

        if ($max < 0) {
            return false; // unlimited
        }

        $meta = Plan::AVAILABLE_LIMITS[$limitKey] ?? null;

        if (! $meta || ! class_exists($meta['model'])) {
            return false;
        }

        $current = $meta['model']::count();

        return $current >= $max;
    }

    /**
     * Icon mapping from Bootstrap Icons (bi-*) to Iconsmind (i-*) for SPA.
     */
    protected function mapIcon(string $biIcon): string
    {
        $map = [
            'bi-box-seam'         => 'i-Box-Full',
            'bi-people'           => 'i-Business-ManWoman',
            'bi-building'         => 'i-Building',
            'bi-person-lines-fill'=> 'i-Checked-User',
            'bi-truck'            => 'i-Truck',
            'bi-shop'             => 'i-Shop',
            'bi-shop-window'      => 'i-Shop-2',
            'bi-cart3'            => 'i-Full-Cart',
            'bi-person-badge'     => 'i-Administrator',
            'bi-calculator'       => 'i-Calculator',
            'bi-bag-check'        => 'i-Full-Basket',
            'bi-arrow-left-right' => 'i-Repeat',
            'bi-wrench'           => 'i-Wrench',
            'bi-robot'            => 'i-Brain',
        ];

        return $map[$biIcon] ?? 'i-Gear';
    }

    public function getPlanSummary(): array
    {
        $plan = $this->resolvePlan();

        if (! $plan) {
            return [
                'has_plan' => false,
                'limits'   => [],
                'features' => [],
            ];
        }

        $limits = [];

        foreach (Plan::AVAILABLE_LIMITS as $key => $meta) {
            $max = $plan->getLimit($key);
            $unlimited = $max < 0;
            $current = 0;

            if (class_exists($meta['model'])) {
                try {
                    $current = $meta['model']::count();
                } catch (\Throwable $e) {
                    $current = 0;
                }
            }

            $percentage = (!$unlimited && $max > 0) ? min(100, round(($current / $max) * 100)) : 0;

            $limits[$key] = [
                'label'      => $meta['label'],
                'icon'       => $this->mapIcon($meta['icon']),
                'current'    => $current,
                'max'        => $unlimited ? null : $max,
                'unlimited'  => $unlimited,
                'percentage' => $percentage,
            ];
        }

        $features = [];

        foreach (Plan::AVAILABLE_FEATURES as $key => $meta) {
            $features[$key] = [
                'label'   => $meta['label'],
                'icon'    => $this->mapIcon($meta['icon']),
                'enabled' => $plan->hasFeature($key),
            ];
        }

        return [
            'has_plan'  => true,
            'plan_name' => $plan->name,
            'limits'    => $limits,
            'features'  => $features,
        ];
    }
}
