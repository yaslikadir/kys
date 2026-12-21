<?php
use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        // Genel Ayarlar - Site Kimliği
        $this->migrator->add('general.site_name', 'Akademi Çevre');
        $this->migrator->add('general.site_tagline', 'Birkaç sözcükle bu sitenin ne ile ilgili olduğunu açıklayın.');
        $this->migrator->add('general.site_icon', '');
        $this->migrator->add('general.site_url', 'https://akademicevre.com');
        $this->migrator->add('general.admin_email', 'evahostinger@gmail.com');

        // Genel Ayarlar - Bölgesel
        $this->migrator->add('general.default_lang', 'tr');
        $this->migrator->add('general.timezone', 'UTC+3');
        $this->migrator->add('general.date_format', 'j F Y');
        $this->migrator->add('general.time_format', 'H:i');
        $this->migrator->add('general.week_starts_on', '1'); // 1 = Pazartesi

        // Genel Ayarlar - Kalıcı Bağlantı
        $this->migrator->add('general.permalink_structure', '/%postname%/');

        // Sistem
        $this->migrator->add('general.maintenance_mode', false);

        // SEO Ayarları
        $this->migrator->add('seo.meta_title', 'Harika Web Sitesi');
        $this->migrator->add('seo.meta_description', '');
        $this->migrator->add('seo.google_analytics', '');

        // Mail Ayarları
        $this->migrator->add('mail.mail_mailer', 'smtp');
        $this->migrator->add('mail.mail_host', 'sandbox.smtp.mailtrap.io');
        $this->migrator->add('mail.mail_port', 2525);
        $this->migrator->add('mail.mail_username', '');
        $this->migrator->add('mail.mail_password', '');
        $this->migrator->add('mail.mail_from_address', 'info@siteniz.com');

        // API Ayarları
        $this->migrator->add('api.google_maps_key', '');
        $this->migrator->add('api.recaptcha_site_key', '');
        $this->migrator->add('api.recaptcha_secret_key', '');
    }
};