@extends('backend.settings.layout')
@section('settings_title', 'İletişim ve Talep Formu Ayarları')
@section('settings_content')

    <h5 class="text-primary mb-3"><i data-feather="inbox" class="me-2"></i>Form Veri Yönetimi</h5>
    <div class="row gx-3 mb-4">
        <div class="col-md-6">
            <label class="small mb-1">Formdan Gelen Veriler</label>
            <select class="form-select" name="form_save_database">
                <option value="1" {{ ($settings['form_save_database'] ?? '') == '1' ? 'selected' : '' }}>Hem veritabanına kaydet hem e-posta at</option>
                <option value="0" {{ ($settings['form_save_database'] ?? '') == '0' ? 'selected' : '' }}>Sadece e-posta at (Veritabanına kaydetme)</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Gönderene Otomatik Teşekkür E-postası (Auto-reply)</label>
            <select class="form-select" name="form_auto_reply">
                <option value="1" {{ ($settings['form_auto_reply'] ?? '') == '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ ($settings['form_auto_reply'] ?? '') == '0' ? 'selected' : '' }}>Pasif</option>
            </select>
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="shield" class="me-2"></i>Spam Koruması (CAPTCHA)</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-12 mb-3">
            <label class="small mb-1">CAPTCHA Sağlayıcısı</label>
            <select class="form-select" name="captcha_provider">
                <option value="none" {{ ($settings['captcha_provider'] ?? '') == 'none' ? 'selected' : '' }}>Kullanma (Güvensiz)</option>
                <option value="recaptcha_v2" {{ ($settings['captcha_provider'] ?? '') == 'recaptcha_v2' ? 'selected' : '' }}>Google reCAPTCHA v2 (Ben robot değilim)</option>
                <option value="recaptcha_v3" {{ ($settings['captcha_provider'] ?? '') == 'recaptcha_v3' ? 'selected' : '' }}>Google reCAPTCHA v3 (Görünmez)</option>
                <option value="turnstile" {{ ($settings['captcha_provider'] ?? '') == 'turnstile' ? 'selected' : '' }}>Cloudflare Turnstile</option>
            </select>
        </div>
    </div>
    <div class="row gx-3 mb-4">
        <div class="col-md-6">
            <label class="small mb-1">Site Key (Public Key)</label>
            <input class="form-control" type="text" name="captcha_site_key" value="{{ $settings['captcha_site_key'] ?? '' }}">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Secret Key (Private Key)</label>
            <input class="form-control" type="password" name="captcha_secret_key" value="{{ $settings['captcha_secret_key'] ?? '' }}">
        </div>
    </div>
@endsection