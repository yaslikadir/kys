<?php
namespace App\Settings;
use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    // Site Kimliği & URL
    public string $site_name;
    public ?string $site_tagline; // Slogan
    public ?string $site_icon; // Favicon/Logo yolu
    public ?string $site_url;
    public ?string $admin_email;

    // Bölgesel Ayarlar
    public string $default_lang;
    public ?string $timezone;
    public ?string $date_format;
    public ?string $time_format;
    public ?string $week_starts_on;

    // Kalıcı Bağlantılar
    public ?string $permalink_structure;

    // Sistem
    public bool $maintenance_mode;

    public static function group(): string
    {
        return 'general';
    }
}