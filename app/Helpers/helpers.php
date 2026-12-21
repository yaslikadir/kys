<?php

use App\Models\Setting;
use App\Models\Menu;
use Illuminate\Support\Facades\Cache;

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