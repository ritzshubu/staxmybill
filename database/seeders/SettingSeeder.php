<?php

namespace Database\Seeders;

use App\Models\Central\CentralLanguage;
use App\Models\Central\GeneralSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Pull central (Super Admin) defaults so each new tenant inherits
        // the platform-wide branding instead of hardcoded placeholders.
        // Fallbacks preserve the original behavior if central settings are
        // unavailable (e.g. during the initial install).
        $central = $this->centralSettings();

        $companyName = $central['company_name'] ?? 'Stocky';
        $footer      = $central['footer']       ?? 'Stocky - Ultimate Inventory With POS';
        $appName     = $central['app_name']     ?? 'Stocky | Ultimate Inventory With POS';
        $language    = $central['language']     ?? 'en';

        DB::table('settings')->insert(
            [
                'id' => 1,
                'email' => 'admin@example.com',
                'currency_id' => 1,
                'client_id' => 1,
                'sms_gateway' => 1,
                'point_to_amount_rate' => 1,
                'is_invoice_footer' => 0,
                'invoice_footer' => null,
                'warehouse_id' => null,
                'CompanyName' => $companyName,
                'CompanyPhone' => '6315996770',
                'CompanyAdress' => '3618 Abia Martin Drive',
                'footer' => $footer,
                'developed_by' => 'Stocky',
                'logo' => 'logo-default.png',
                'app_name' => $appName,
                'page_title_suffix' => 'Ultimate Inventory With POS',
                'favicon' => 'favicon.ico',
                'default_language' => $language,
                'quotation_with_stock' => 1,
                'show_language' => 1,
                'default_tax' => 0,
                'default_dashboard_date_range' => 'week',
            ]

        );
    }

    /**
     * Fetch the inheritable values from the central GeneralSetting row.
     * Always returns an array; missing keys simply fall back to defaults.
     */
    protected function centralSettings(): array
    {
        try {
            $setting = GeneralSetting::instance();
        } catch (\Throwable) {
            return [];
        }

        $values = [];

        if (! empty($setting->company_name)) {
            $values['company_name'] = $setting->company_name;
        }

        if (! empty($setting->dashboard_footer_text)) {
            $values['footer'] = $setting->dashboard_footer_text;
        }

        if (! empty($setting->app_name)) {
            $values['app_name'] = $setting->app_name;
        }

        try {
            $values['language'] = CentralLanguage::defaultLocale();
        } catch (\Throwable) {
            // Leave unset; caller falls back to 'en'.
        }

        return $values;
    }
}
