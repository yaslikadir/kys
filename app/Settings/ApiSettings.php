<?php
namespace App\Settings;
use Spatie\LaravelSettings\Settings;

class ApiSettings extends Settings
{
    public ?string $google_maps_key;
    public ?string $recaptcha_site_key;
    public ?string $recaptcha_secret_key;

    public static function group(): string
    {
        return 'api';
    }
}