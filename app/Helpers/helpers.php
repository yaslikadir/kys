<?php

use App\Models\Setting;
use App\Models\Menu;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rules\Password;

if (!function_exists('supported_locales')) {
    function supported_locales(): array
    {
        return ['tr' => 'Türkçe', 'en' => 'English', 'de' => 'Deutsch'];
    }
}

if (!function_exists('active_locales')) {
    function active_locales(): array
    {
        $supported = supported_locales();
        $locales = [];
        foreach (explode(',', (string) setting('language_active', 'tr,en')) as $locale) {
            $locale = strtolower(trim($locale));
            if ($locale === 'us') $locale = 'en';
            if ($locale !== '' && isset($supported[$locale]) && !in_array($locale, $locales, true)) {
                $locales[] = $locale;
            }
        }
        $default = strtolower((string) setting('language_default', 'tr'));
        if (!isset($supported[$default])) $default = 'tr';
        if (!in_array($default, $locales, true)) array_unshift($locales, $default);
        return $locales ?: [$default];
    }
}

if (!function_exists('current_locale')) {
    function current_locale(): string
    {
        $locale = strtolower((string) (session('kyslab_locale') ?: request()->cookie('kyslab_locale') ?: setting('language_default', 'tr')));
        return in_array($locale, active_locales(), true) ? $locale : active_locales()[0];
    }
}

if (!function_exists('locale_flag_code')) {
    function locale_flag_code(string $locale): string
    {
        return $locale === 'en' ? 'gb' : $locale;
    }
}

if (!function_exists('setting')) {
    function setting($key, $default = null)
    {
        $settings = Cache::remember('global_settings', 86400, function () {
            return Setting::pluck('value', 'key')->toArray();
        });

        return $settings[$key] ?? $default;
    }
}

if (!function_exists('get_menu')) {
    /**
     * Belirtilen konuma (location) göre menüyü ve hiyerarşik alt elemanlarını getirir.
     * 
     * @param string $location (Örn: 'header', 'footer')
     * @return \App\Models\Menu|null
     */
    function get_menu($location)
    {
        // Önbellek (Cache) İPTAL EDİLDİ. 
        // Veritabanı nesnelerini (Model) file cache'te tutmak PHP_Incomplete_Class hatası verir.
        // Eager Loading (with) kullandığımız için bu sorgu sadece 1-2 ms sürer, performans kaybı yaşatmaz.
        return Menu::with('items.children')->where('location', $location)->first();
    }
}

if (!function_exists('security_password_rules')) {
    function security_password_rules(bool $required = true): array
    {
        $minimum = max(8, min(128, (int) setting('security_password_min_length', 8)));
        $password = Password::min($minimum);

        if ((string) setting('security_password_complexity', '1') === '1') {
            $password->mixedCase()->numbers();
        }

        if ((string) setting('security_password_symbols', '0') === '1') {
            $password->symbols();
        }

        return [$required ? 'required' : 'nullable', 'confirmed', $password];
    }
}
