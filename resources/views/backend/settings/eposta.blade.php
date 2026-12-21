@extends('backend.settings.layout')
@section('settings_title', 'E-Posta (SMTP) Ayarları')
@section('settings_content')

    <h5 class="text-primary mb-3"><i data-feather="send" class="me-2"></i>Mail Sunucusu (SMTP) Bilgileri</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-4">
            <label class="small mb-1">Mail Sürücüsü (Driver)</label>
            <select class="form-select" name="mail_driver">
                <option value="smtp" {{ ($settings['mail_driver'] ?? '') == 'smtp' ? 'selected' : '' }}>SMTP</option>
                <option value="mailgun" {{ ($settings['mail_driver'] ?? '') == 'mailgun' ? 'selected' : '' }}>Mailgun</option>
                <option value="postmark" {{ ($settings['mail_driver'] ?? '') == 'postmark' ? 'selected' : '' }}>Postmark</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Mail Sunucusu (Host)</label>
            <input class="form-control" type="text" name="mail_host" value="{{ $settings['mail_host'] ?? 'smtp.akademi.com' }}" placeholder="Örn: smtp.gmail.com">
        </div>
        <div class="col-md-2">
            <label class="small mb-1">Port</label>
            <input class="form-control" type="text" name="mail_port" value="{{ $settings['mail_port'] ?? '587' }}">
        </div>
    </div>

    <div class="row gx-3 mb-4">
        <div class="col-md-4">
            <label class="small mb-1">Kullanıcı Adı (Username)</label>
            <input class="form-control" type="text" name="mail_username" value="{{ $settings['mail_username'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Şifre (Password)</label>
            <input class="form-control" type="password" name="mail_password" value="{{ $settings['mail_password'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Şifreleme Türü (Encryption)</label>
            <select class="form-select" name="mail_encryption">
                <option value="tls" {{ ($settings['mail_encryption'] ?? '') == 'tls' ? 'selected' : '' }}>TLS</option>
                <option value="ssl" {{ ($settings['mail_encryption'] ?? '') == 'ssl' ? 'selected' : '' }}>SSL</option>
                <option value="none" {{ ($settings['mail_encryption'] ?? '') == 'none' ? 'selected' : '' }}>Hiçbiri</option>
            </select>
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="user" class="me-2"></i>Gönderici Bilgileri</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">Gönderici Adı (From Name)</label>
            <input class="form-control" type="text" name="mail_from_name" value="{{ $settings['mail_from_name'] ?? 'Akademi İletişim' }}">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Gönderici E-Postası (From Email)</label>
            <input class="form-control" type="email" name="mail_from_address" value="{{ $settings['mail_from_address'] ?? 'noreply@akademi.com' }}">
        </div>
    </div>
@endsection