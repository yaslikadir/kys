@extends('backend.settings.layout')
@section('settings_title', 'Sistem Logları & Denetim (Audit)')
@section('settings_content')

    <h5 class="text-primary mb-3"><i data-feather="activity" class="me-2"></i>Hata ve İşlem Loglama (Logging)</h5>
    <div class="row gx-3 mb-4">
        <div class="col-md-6">
            <label class="small mb-1">Log Kanalı (Log Channel)</label>
            <select class="form-select" name="log_channel">
                <option value="daily" {{ ($settings['log_channel'] ?? '') == 'daily' ? 'selected' : '' }}>Daily (Günlük Dosyalar - Önerilen)</option>
                <option value="single" {{ ($settings['log_channel'] ?? '') == 'single' ? 'selected' : '' }}>Single (Tek Dosya)</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Log Kayıt Seviyesi (Log Level)</label>
            <select class="form-select" name="log_level">
                <option value="error" {{ ($settings['log_level'] ?? '') == 'error' ? 'selected' : '' }}>Error (Sadece Hatalar)</option>
                <option value="warning" {{ ($settings['log_level'] ?? '') == 'warning' ? 'selected' : '' }}>Warning (Uyarılar ve Hatalar)</option>
                <option value="debug" {{ ($settings['log_level'] ?? '') == 'debug' ? 'selected' : '' }}>Debug (Her şeyi kaydet)</option>
            </select>
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="users" class="me-2"></i>Kullanıcı Denetim İzi (Audit Trail)</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-12">
            <label class="small mb-1">Yönetici İşlemlerini Veritabanına Kaydet (Kim, ne zaman, neyi değiştirdi?)</label>
            <select class="form-select" name="log_audit_active">
                <option value="1" {{ ($settings['log_audit_active'] ?? '') == '1' ? 'selected' : '' }}>Aktif Et</option>
                <option value="0" {{ ($settings['log_audit_active'] ?? '') == '0' ? 'selected' : '' }}>Pasif</option>
            </select>
        </div>
    </div>
@endsection