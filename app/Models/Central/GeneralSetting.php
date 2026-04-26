<?php

namespace App\Models\Central;

use App\Support\LandingPageTemplate;
use Illuminate\Database\Eloquent\Model;

class GeneralSetting extends Model
{
    protected $connection = 'central';

    protected $table = 'general_settings';

    protected $fillable = [
        'app_name',
        'currency_code',
        'currency_symbol',
        'company_name',
        'phone',
        'email',
        'address',
        'website',
        'logo_path',
        'favicon_path',
        'hosting_mode',
        'landing_template',
        'bank_details',
        'show_customizer_button',
        'show_site_name',
        'dashboard_footer_text',
    ];

    protected $casts = [
        'bank_details' => 'array',
        'show_customizer_button' => 'boolean',
        'show_site_name' => 'boolean',
    ];

    public function isSharedHosting(): bool
    {
        return $this->hosting_mode === 'shared';
    }

    public function isVps(): bool
    {
        return $this->hosting_mode !== 'shared';
    }

    /**
     * Get the single settings row (create with defaults if missing).
     */
    public static function instance(): self
    {
        $setting = static::first();

        if (! $setting) {
            $setting = static::create([
                'app_name'             => config('app.name', 'Stocky'),
                'landing_template'     => LandingPageTemplate::DEFAULT,
                'dashboard_footer_text' => '© 2026 Stocky Inc. — All rights reserved.',
            ]);
        }

        return $setting;
    }

    /**
     * Get the configured currency code (cached for the request).
     */
    public static function currencyCode(): string
    {
        return static::instance()->currency_code ?? 'USD';
    }

    public static function currencySymbol(): string
    {
        return static::instance()->currency_symbol ?? '$';
    }

    /**
     * Landing layout key stored in general_settings (always a valid template key).
     */
    public static function resolvedLandingTemplateKey(): string
    {
        return LandingPageTemplate::canonicalKey(static::instance()->landing_template);
    }

    public function getBankDetails(): array
    {
        return $this->bank_details ?? [];
    }

    public function hasBankDetails(): bool
    {
        $details = $this->bank_details;
        return ! empty($details['bank_name']) || ! empty($details['account_number']) || ! empty($details['iban']);
    }

    public function getLogoUrl(): ?string
    {
        if ($this->logo_path) {
            return asset($this->logo_path);
        }

        return null;
    }

    public function getFaviconUrl(): ?string
    {
        if ($this->favicon_path) {
            return asset($this->favicon_path);
        }

        return null;
    }
}
