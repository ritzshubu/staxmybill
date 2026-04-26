<?php

namespace App\Http\Controllers\Central\Super;

use App\Http\Controllers\Controller;
use App\Models\Central\CentralLanguage;
use App\Models\Central\GeneralSetting;
use App\Models\Central\LandingFooter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class GeneralSettingsController extends Controller
{
    public function index()
    {
        $setting = GeneralSetting::instance();
        $footer = LandingFooter::firstOrCreate([]);
        $backups = (new \App\Http\Controllers\Central\Super\BackupController())->listBackups();
        $languages = CentralLanguage::active();
        $defaultLocale = CentralLanguage::defaultLocale();

        $env = [
            'APP_ENV'   => config('app.env', 'production'),
            'APP_DEBUG' => config('app.debug') ? 'true' : 'false',
            'APP_URL'   => config('app.url', ''),
        ];

        return view('central.super.settings.general', [
            'setting'        => $setting,
            'footer'         => $footer,
            'backups'        => $backups,
            'languages'      => $languages,
            'defaultLocale'  => $defaultLocale,
            'env'            => $env,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name'      => ['required', 'string', 'max:255'],
            'currency_code'   => ['required', 'string', 'max:10', 'regex:/^[A-Z]{3}$/'],
            'currency_symbol' => ['required', 'string', 'max:5'],
            'company_name'    => ['nullable', 'string', 'max:255'],
            'phone'        => ['nullable', 'string', 'max:50'],
            'email'        => ['nullable', 'email', 'max:255'],
            'address'      => ['nullable', 'string', 'max:500'],
            'website'      => ['nullable', 'url', 'max:255'],
            'logo'         => ['nullable', 'image', 'mimes:png,jpg,jpeg,svg,webp', 'max:2048'],
            'favicon'      => ['nullable', 'file', 'mimes:png,ico,jpg,jpeg,svg', 'max:1024'],
            'hosting_mode'   => ['nullable', 'in:vps,shared'],
            'default_language' => ['nullable', 'string', 'max:10'],
            'dashboard_footer_text' => ['nullable', 'string', 'max:500'],
            'bank_details'                  => ['nullable', 'array'],
            'bank_details.bank_name'        => ['nullable', 'string', 'max:255'],
            'bank_details.account_holder'   => ['nullable', 'string', 'max:255'],
            'bank_details.account_number'   => ['nullable', 'string', 'max:255'],
            'bank_details.iban'             => ['nullable', 'string', 'max:255'],
            'bank_details.swift'            => ['nullable', 'string', 'max:50'],
            'bank_details.branch'           => ['nullable', 'string', 'max:255'],
            'bank_details.instructions'     => ['nullable', 'string', 'max:2000'],
            'app_env'   => ['nullable', 'in:local,staging,production'],
            'app_debug' => ['nullable', 'in:true,false,1,0'],
            'app_url'   => ['nullable', 'url', 'max:255'],
        ]);

        // Coerce checkbox value (unchecked checkboxes are not submitted)
        $validated['show_customizer_button'] = $request->boolean('show_customizer_button');
        $validated['show_site_name'] = $request->boolean('show_site_name');

        $envUpdates = [];
        if ($request->filled('app_env')) {
            $envUpdates['APP_ENV'] = $validated['app_env'];
        }
        if ($request->has('app_debug')) {
            $envUpdates['APP_DEBUG'] = in_array($validated['app_debug'] ?? null, ['true', '1', 1, true], true) ? 'true' : 'false';
        }
        if ($request->filled('app_url')) {
            $envUpdates['APP_URL'] = rtrim($validated['app_url'], '/');
        }
        unset($validated['app_env'], $validated['app_debug'], $validated['app_url']);

        if (!empty($envUpdates)) {
            $this->writeEnv($envUpdates);
            Artisan::call('config:clear');
        }

        $setting = GeneralSetting::instance();

        $uploadDir = upload_public_path('settings');
        if (! File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            if ($setting->logo_path && file_exists(public_path($setting->logo_path))) {
                @unlink(public_path($setting->logo_path));
            }
            $file = $request->file('logo');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $validated['logo_path'] = upload_path('settings') . '/' . $filename;
        }

        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            if ($setting->favicon_path && file_exists(public_path($setting->favicon_path))) {
                @unlink(public_path($setting->favicon_path));
            }
            $file = $request->file('favicon');
            $filename = 'favicon_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $validated['favicon_path'] = upload_path('settings') . '/' . $filename;
        }

        // Default language lives on the central_languages table (is_default flag),
        // not on general_settings — persist it there and strip it from the settings payload.
        $defaultLanguage = $validated['default_language'] ?? null;
        unset($validated['default_language']);

        if ($defaultLanguage) {
            $target = CentralLanguage::where('locale', $defaultLanguage)
                ->where('is_active', true)
                ->first();

            if ($target) {
                CentralLanguage::where('is_default', true)
                    ->where('id', '!=', $target->id)
                    ->update(['is_default' => false]);

                if (! $target->is_default) {
                    $target->update(['is_default' => true]);
                }
            }
        }

        // Remove file inputs from validated data
        unset($validated['logo'], $validated['favicon']);

        $setting->update($validated);

        // Mirror admin-login visibility and contact email into the landing footer
        // so the landing page / privacy policy stay in sync with general settings.
        LandingFooter::firstOrCreate([])->update([
            'show_admin_login' => $request->boolean('show_admin_login'),
            'contact_email'    => $validated['email'] ?? null,
        ]);

        return back()->with('success', 'General settings saved successfully.');
    }

    public function removeLogo()
    {
        $setting = GeneralSetting::instance();

        if ($setting->logo_path && file_exists(public_path($setting->logo_path))) {
            @unlink(public_path($setting->logo_path));
        }
        $setting->update(['logo_path' => null]);

        return back()->with('success', 'Logo removed.');
    }

    public function removeFavicon()
    {
        $setting = GeneralSetting::instance();

        if ($setting->favicon_path && file_exists(public_path($setting->favicon_path))) {
            @unlink(public_path($setting->favicon_path));
        }
        $setting->update(['favicon_path' => null]);

        return back()->with('success', 'Favicon removed.');
    }

    public function clearCache()
    {
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');
        Artisan::call('cache:clear');

        return back()->with('success', 'Central cache cleared successfully.');
    }

    private function writeEnv(array $data): void
    {
        $path = base_path('.env');
        if (! is_file($path) || ! is_writable($path)) {
            return;
        }

        $content = file_get_contents($path);

        foreach ($data as $key => $value) {
            $stringValue = (string) $value;
            $line = preg_match('/\s|#|"/', $stringValue)
                ? $key . '="' . addcslashes($stringValue, '"\\') . '"'
                : $key . '=' . $stringValue;

            $pattern = '/^' . preg_quote($key, '/') . '=.*$/m';
            if (preg_match($pattern, $content)) {
                $content = preg_replace($pattern, $line, $content);
            } else {
                $content = rtrim($content, "\r\n") . PHP_EOL . $line . PHP_EOL;
            }
        }

        file_put_contents($path, $content);
    }
}
