<?php

namespace App\Settings;
use Spatie\LaravelSettings\Settings;

class SiteSettings extends Settings
{
    public string $site_name;
    public ?string $contact_email;
    public ?string $seo_title;
    public ?string $google_analytics_id;

    public static function group(): string
    {
        return 'site';
    }
}