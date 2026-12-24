<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Setting;
use App\Models\User;
use App\Models\ManagedForm;
use App\Models\FormSubmission;
use App\Mail\SmtpTestMail;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SettingController extends Controller
{
    // Tüm kurumsal ayar menülerimiz
    protected $tabs = [
        'genel'       => 'Genel Ayarlar',
        'firma'       => 'Site Kimliği',
        'iletisim'    => 'İletişim Bilgileri',
        'dil'         => 'Dil & Bölge',
        'tarih'       => 'Tarih & Saat',
        'eposta'      => 'E-posta',
        'seo'         => 'SEO',
        'sosyal'      => 'Sosyal Medya',
        'analytics'   => 'Analytics & İzleme',
        'guvenlik'    => 'Güvenlik',
        'kullanici'   => 'Kullanıcı & Yönetici',
        'bildirim'    => 'Bildirimler',
        'medya'       => 'Dosya & Medya',
        'cache'       => 'Cache & Performans',
        'kvkk'        => 'Yasal & KVKK',
        'bakim'       => 'Bakım Modu',
        'formlar'     => 'Formlar',
        'sistem'      => 'Sistem',
        'log'         => 'Loglar & Audit',
        'header_builder' => 'Header (Üst Kısım) Oluşturucu',
        'footer' => 'Footer (Alt Kısım) Ayarları',
    ];

    public function index($tab = 'genel')
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        if (!array_key_exists($tab, $this->tabs)) {
            abort(404);
        }

        $settings = Setting::where('group', $tab)->pluck('value', 'key')->toArray();
        $tabs = $this->tabs;
        $users = $tab === 'kullanici'
            ? User::query()->orderByDesc('is_active')->orderBy('name')->get()
            : collect();
        $managedForms = $tab === 'formlar'
            ? ManagedForm::withCount('submissions')->orderByDesc('created_at')->get()
            : collect();
        $recentSubmissions = $tab === 'formlar'
            ? FormSubmission::with('form')->latest()->limit(8)->get()
            : collect();
        $systemInfo = $tab === 'sistem' ? $this->systemInfo() : [];
        $auditEntries = $tab === 'log' ? $this->readAuditEntries() : [];
        $technicalEntries = $tab === 'log' ? $this->readTechnicalLog() : [];

        // View dosyasının var olup olmadığını kontrol edelim (henüz açmadıklarımız hata vermesin)
        if (!view()->exists("backend.settings.{$tab}")) {
            return view('backend.settings.yapim-asamasinda', compact('tab', 'tabs'));
        }

        return view("backend.settings.{$tab}", compact('settings', 'tab', 'tabs', 'users', 'managedForms', 'recentSubmissions', 'systemInfo', 'auditEntries', 'technicalEntries'));
    }

    public function clearAuditLog(): RedirectResponse
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
        $path = storage_path('logs/audit.log');
        if (is_file($path)) @file_put_contents($path, '');
        return back()->with('success', 'Yönetici işlem kayıtları temizlendi.');
    }

    public function clearTechnicalLog(): RedirectResponse
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
        $path = storage_path('logs/laravel.log');
        if (is_file($path)) @file_put_contents($path, '');
        return back()->with('success', 'Laravel teknik logu temizlendi.');
    }

    public function clearSystemCache(): RedirectResponse
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
        Artisan::call('optimize:clear');
        return back()->with('success', 'Uygulama önbelleği temizlendi.');
    }

    public function createStorageLink(): RedirectResponse
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
        $link = public_path('storage');
        if (is_link($link) || is_dir($link)) {
            return back()->with('success', 'Depolama bağlantısı zaten hazır.');
        }
        Artisan::call('storage:link');
        return back()->with('success', 'Depolama bağlantısı oluşturuldu.');
    }

    private function systemInfo(): array
    {
        $database = 'Bağlantı yok';
        try {
            DB::connection()->getPdo();
            $database = 'Bağlı';
        } catch (Throwable) {
            // Durum kartında anlaşılır bir sonuç göstermek için bağlantı hatasını yutuyoruz.
        }

        $freeBytes = @disk_free_space(base_path());
        return [
            'php' => PHP_VERSION,
            'laravel' => app()->version(),
            'environment' => (string) config('app.env'),
            'debug' => (bool) config('app.debug'),
            'database' => $database,
            'cache' => (string) config('cache.default'),
            'maintenance' => (string) setting('maintenance_active', '0') === '1',
            'disk_free' => $freeBytes === false ? 'Bilinmiyor' : number_format($freeBytes / 1024 / 1024 / 1024, 2, ',', '.').' GB',
            'storage_writable' => is_writable(storage_path()),
            'cache_writable' => is_writable(base_path('bootstrap/cache')),
            'storage_link' => is_link(public_path('storage')) || is_dir(public_path('storage')),
        ];
    }

    private function readAuditEntries(): array
    {
        $path = storage_path('logs/audit.log');
        if (!is_file($path)) return [];
        $lines = array_slice(@file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [], -100);
        $entries = [];
        foreach (array_reverse($lines) as $line) {
            $entry = json_decode($line, true);
            if (is_array($entry)) $entries[] = $entry;
        }
        return $entries;
    }

    private function readTechnicalLog(): array
    {
        $path = storage_path('logs/laravel.log');
        if (!is_file($path)) return [];
        $lines = array_slice(@file($path, FILE_IGNORE_NEW_LINES) ?: [], -120);
        $entries = [];
        foreach (array_reverse($lines) as $line) {
            $line = trim($line);
            if ($line !== '') $entries[] = $line;
        }
        return array_slice($entries, 0, 40);
    }

    public function update(Request $request, $tab)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        if (!array_key_exists($tab, $this->tabs)) {
            abort(404);
        }

        if ($tab === 'guvenlik') {
            $request->validate([
                'security_login_active' => ['required', 'boolean'],
                'security_max_attempts' => ['required', 'integer', 'min:1', 'max:100'],
                'security_lockout_time' => ['required', 'integer', 'min:1', 'max:1440'],
                'security_password_min_length' => ['required', 'integer', 'min:8', 'max:128'],
                'security_password_complexity' => ['required', 'boolean'],
                'security_password_symbols' => ['required', 'boolean'],
                'security_session_timeout' => ['required', 'integer', 'min:5', 'max:10080'],
                'security_concurrent_sessions' => ['required', 'boolean'],
            ]);
        }

        if ($tab === 'dil') {
            $request->validate([
                'language_default' => ['required', 'in:tr,en,de'],
                'language_active' => ['required', 'string', 'max:100', 'regex:/^[a-z]{2}(\s*,\s*[a-z]{2})*$/i'],
                'language_selector_active' => ['required', 'boolean'],
                'language_url_active' => ['required', 'boolean'],
                'language_rtl' => ['required', 'boolean'],
            ]);

            $active = collect(explode(',', strtolower((string) $request->input('language_active'))))
                ->map(fn ($locale) => trim($locale === 'us' ? 'en' : $locale))
                ->filter(fn ($locale) => in_array($locale, ['tr', 'en', 'de'], true))
                ->unique()
                ->values();

            if ($active->isEmpty() || !$active->contains($request->input('language_default'))) {
                return back()->withErrors(['language_active' => 'Varsayılan dil, aktif diller arasında bulunmalıdır.'])->withInput();
            }

            $request->merge(['language_active' => $active->implode(',')]);
        }

        if ($tab === 'bildirim') {
            $request->validate([
                'notify_new_contact_form' => ['required', 'boolean'],
                'notify_admin_email' => ['nullable', 'email', 'max:255'],
                'notify_new_user' => ['required', 'boolean'],
                'notify_system_errors' => ['required', 'boolean'],
                'smtp_host' => ['required', 'string', 'max:255'],
                'smtp_port' => ['required', 'integer', 'min:1', 'max:65535'],
                'smtp_encryption' => ['required', 'in:tls,ssl,none'],
                'smtp_username' => ['nullable', 'string', 'max:255'],
                'smtp_password' => ['nullable', 'string', 'max:1000'],
                'smtp_from_address' => ['required', 'email', 'max:255'],
                'smtp_from_name' => ['required', 'string', 'max:255'],
            ]);
        }

        if ($tab === 'analytics') {
            $request->validate([
                'tracking_ga_id' => ['nullable', 'regex:/^G-[A-Z0-9]+$/i', 'max:50'],
                'tracking_gtm_id' => ['nullable', 'regex:/^GTM-[A-Z0-9]+$/i', 'max:50'],
                'tracking_pixel_id' => ['nullable', 'regex:/^[0-9]+$/', 'max:30'],
                'tracking_gsc_code' => ['nullable', 'regex:/^[A-Za-z0-9_-]+$/', 'max:255'],
                'tracking_script_head' => ['nullable', 'string', 'max:50000'],
                'tracking_script_body' => ['nullable', 'string', 'max:50000'],
            ]);
        }

        if ($tab === 'kvkk') {
            $request->validate([
                'legal_privacy_url' => ['nullable', 'string', 'max:500'],
                'legal_terms_url' => ['nullable', 'string', 'max:500'],
                'legal_kvkk_url' => ['nullable', 'string', 'max:500'],
                'legal_cookie_url' => ['nullable', 'string', 'max:500'],
                'cookie_banner_active' => ['required', 'boolean'],
                'cookie_banner_text' => ['required', 'string', 'max:500'],
            ]);
        }

        if ($tab === 'formlar') {
            $request->validate([
                'form_save_database' => ['required', 'boolean'],
                'form_auto_reply' => ['required', 'boolean'],
                'captcha_provider' => ['required', 'in:math,none,recaptcha_v2,recaptcha_v3,turnstile'],
                'captcha_site_key' => ['nullable', 'string', 'max:255'],
                'captcha_secret_key' => ['nullable', 'string', 'max:1000'],
            ]);
        }

        $data = $request->except(['_token', 'smtp_test_recipient', 'smtp_password']);

        if ($tab === 'bildirim' && filled($request->input('smtp_password'))) {
            $data['smtp_password'] = Crypt::encryptString($request->string('smtp_password')->toString());
        }

        foreach ($data as $key => $value) {
            // Eğer gelen veri bir diziyse (örn: Header Sütunları), onu JSON string'e çevir. Değilse normal kaydet.
            $finalValue = is_array($value) ? json_encode($value) : $value;

            \App\Models\Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $finalValue, 'group' => $tab]
            );
        }

        // Cache temizliği
        \Illuminate\Support\Facades\Cache::forget('global_settings');

        return back()->with('success', $this->tabs[$tab] . ' başarıyla güncellendi!');
    }

    public function testMail(Request $request)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $data = $request->validate([
            'smtp_test_recipient' => ['required', 'email', 'max:255'],
        ]);

        try {
            $this->configureSmtpFromSettings();
            Mail::mailer('smtp')->to($data['smtp_test_recipient'])->send(new SmtpTestMail(auth()->user()));

            return back()->with('success', 'Test e-postası başarıyla gönderildi. Gelen kutusunu ve spam klasörünü kontrol edin.');
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors(['smtp_test_recipient' => 'Test e-postası gönderilemedi: '.$exception->getMessage()]);
        }
    }

    private function configureSmtpFromSettings(): void
    {
        $encryptedPassword = (string) setting('smtp_password', '');
        $password = '';

        if ($encryptedPassword !== '') {
            try {
                $password = Crypt::decryptString($encryptedPassword);
            } catch (Throwable) {
                $password = $encryptedPassword;
            }
        }

        $encryption = (string) setting('smtp_encryption', 'tls');
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => setting('smtp_host', '127.0.0.1'),
            'mail.mailers.smtp.port' => (int) setting('smtp_port', 587),
            'mail.mailers.smtp.scheme' => $encryption === 'ssl' ? 'smtps' : 'smtp',
            'mail.mailers.smtp.auto_tls' => $encryption !== 'none',
            'mail.mailers.smtp.require_tls' => $encryption !== 'none',
            'mail.mailers.smtp.username' => setting('smtp_username', null),
            'mail.mailers.smtp.password' => $password,
            'mail.from.address' => setting('smtp_from_address', config('mail.from.address')),
            'mail.from.name' => setting('smtp_from_name', config('mail.from.name')),
        ]);

        Mail::purge('smtp');
    }
}
