@extends('backend.settings.layout')
@section('settings_title', 'Sistem İçi ve E-Posta Bildirimleri')
@section('settings_content')

    <h5 class="text-primary mb-3"><i data-feather="bell" class="me-2"></i>E-Posta Bildirimleri (Admin)</h5>
    <div class="row gx-3 mb-4">
        <div class="col-md-6">
            <label class="small mb-1">Yeni İletişim Formu Geldiğinde Bildir</label>
            <select class="form-select" name="notify_new_contact_form">
                <option value="1" {{ ($settings['notify_new_contact_form'] ?? '') == '1' ? 'selected' : '' }}>Evet, E-posta gönder</option>
                <option value="0" {{ ($settings['notify_new_contact_form'] ?? '') == '0' ? 'selected' : '' }}>Hayır</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Bildirimlerin Gideceği E-Posta Adresi</label>
            <input class="form-control" type="email" name="notify_admin_email" value="{{ $settings['notify_admin_email'] ?? '' }}" placeholder="Örn: info@akademi.com">
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="cpu" class="me-2"></i>Sistem & Teknik Bildirimler</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">Yeni Yönetici / Kullanıcı Kaydı Bildirimi</label>
            <select class="form-select" name="notify_new_user">
                <option value="1" {{ ($settings['notify_new_user'] ?? '') == '1' ? 'selected' : '' }}>Evet</option>
                <option value="0" {{ ($settings['notify_new_user'] ?? '') == '0' ? 'selected' : '' }}>Hayır</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Kritik Sistem Hataları (Error Logs) Bildirimi</label>
            <select class="form-select" name="notify_system_errors">
                <option value="0" {{ ($settings['notify_system_errors'] ?? '') == '0' ? 'selected' : '' }}>Hayır (Sadece loglara yaz)</option>
                <option value="1" {{ ($settings['notify_system_errors'] ?? '') == '1' ? 'selected' : '' }}>Evet (Anında mail at)</option>
            </select>
        </div>
    </div>
@endsection