<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Settings\GeneralSettings;
use App\Settings\SeoSettings;
use App\Settings\MailSettings;
use App\Settings\ApiSettings;

class SettingController extends Controller
{
    public function index(GeneralSettings $general, SeoSettings $seo, MailSettings $mail, ApiSettings $api)
    {
        return view('admin.settings.index', compact('general', 'seo', 'mail', 'api'));
    }

    public function update(Request $request, GeneralSettings $general, SeoSettings $seo, MailSettings $mail, ApiSettings $api)
    {
        // 1. Genel Ayarları Kaydet
        $general->site_name = $request->site_name;
        $general->site_tagline = $request->site_tagline;
        $general->site_url = $request->site_url;
        $general->admin_email = $request->admin_email;
        $general->default_lang = $request->default_lang;
        $general->timezone = $request->timezone;
        $general->date_format = $request->date_format;
        $general->time_format = $request->time_format;
        $general->week_starts_on = $request->week_starts_on;
        $general->permalink_structure = $request->permalink_structure;
        $general->maintenance_mode = $request->has('maintenance_mode');

        // Site Simgesi (Favicon) Yükleme İşlemi
        if ($request->hasFile('site_icon')) {
            $path = $request->file('site_icon')->store('settings', 'public');
            $general->site_icon = $path;
        }

        $general->save();

        // 2. SEO Ayarlarını Kaydet
        $seo->meta_title = $request->meta_title;
        $seo->meta_description = $request->meta_description;
        $seo->google_analytics = $request->google_analytics;
        $seo->save();

        // 3. Mail Ayarlarını Kaydet
        $mail->mail_mailer = $request->mail_mailer;
        $mail->mail_host = $request->mail_host;
        $mail->mail_port = (int) $request->mail_port;
        $mail->mail_username = $request->mail_username;
        $mail->mail_password = $request->mail_password;
        $mail->mail_from_address = $request->mail_from_address;
        $mail->save();

        // 4. API Ayarlarını Kaydet
        $api->google_maps_key = $request->google_maps_key;
        $api->recaptcha_site_key = $request->recaptcha_site_key;
        $api->recaptcha_secret_key = $request->recaptcha_secret_key;
        $api->save();

        return back()->with('success', 'Tüm sistem ayarları başarıyla güncellendi!');
    }
}