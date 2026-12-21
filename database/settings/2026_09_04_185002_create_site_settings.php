<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
{
    $this->migrator->add('site.site_name', 'Laravel CMS');
    $this->migrator->add('site.contact_email', 'info@site.com');
    $this->migrator->add('site.seo_title', null);
    $this->migrator->add('site.google_analytics_id', null);
}
};
