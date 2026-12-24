@extends('backend.settings.layout')
@section('settings_title', 'Sistem Güvenliği & Oturum Politikaları')
@section('settings_content')

    <h5 class="text-primary mb-3"><i data-feather="shield" class="me-2"></i>Giriş (Login) Kısıtlamaları</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-4">
            <label class="small mb-1">Yönetici Girişi (Admin Login)</label>
            <select class="form-select" name="security_login_active">
                <option value="1" {{ ($settings['security_login_active'] ?? '') == '1' ? 'selected' : '' }}>Aktif (Girişe Açık)</option>
                <option value="0" {{ ($settings['security_login_active'] ?? '') == '0' ? 'selected' : '' }}>Pasif (Girişe Kapalı)</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Max Hatalı Deneme (Rate Limit)</label>
            <input class="form-control" type="number" name="security_max_attempts" value="{{ $settings['security_max_attempts'] ?? '5' }}" placeholder="Örn: 5">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Kilitlenme Süresi (Dakika)</label>
            <input class="form-control" type="number" name="security_lockout_time" value="{{ $settings['security_lockout_time'] ?? '15' }}">
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="key" class="me-2"></i>Şifre Politikası</h5>
    <div class="row gx-3 mb-4">
        <div class="col-md-4">
            <label class="small mb-1">Minimum Şifre Uzunluğu</label>
            <input class="form-control" type="number" name="security_password_min_length" value="{{ $settings['security_password_min_length'] ?? '8' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Büyük Harf ve Rakam Zorunlu mu?</label>
            <select class="form-select" name="security_password_complexity">
                <option value="1" {{ ($settings['security_password_complexity'] ?? '') == '1' ? 'selected' : '' }}>Evet (Güçlü)</option>
                <option value="0" {{ ($settings['security_password_complexity'] ?? '') == '0' ? 'selected' : '' }}>Hayır (Esnek)</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Özel Karakter Zorunlu mu?</label>
            <select class="form-select" name="security_password_symbols">
                <option value="0" {{ ($settings['security_password_symbols'] ?? '') == '0' ? 'selected' : '' }}>Hayır</option>
                <option value="1" {{ ($settings['security_password_symbols'] ?? '') == '1' ? 'selected' : '' }}>Evet</option>
            </select>
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="users" class="me-2"></i>Oturum (Session) Yönetimi</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">Oturum Zaman Aşımı (Idle Timeout - Dakika)</label>
            <input class="form-control" type="number" name="security_session_timeout" value="{{ $settings['security_session_timeout'] ?? '120' }}">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Aynı Anda Çoklu Cihaz Girişi (Concurrent)</label>
            <div class="form-text">Bu seçenek session takip altyapısı tamamlandığında eski oturumları kapatır.</div>
            <select class="form-select" name="security_concurrent_sessions">
                <option value="1" {{ ($settings['security_concurrent_sessions'] ?? '') == '1' ? 'selected' : '' }}>İzin Ver (Aynı hesapla farklı yerlerden girilebilir)</option>
                <option value="0" {{ ($settings['security_concurrent_sessions'] ?? '') == '0' ? 'selected' : '' }}>Engelle (Eski oturumu kapat)</option>
            </select>
        </div>
    </div>
@endsection
