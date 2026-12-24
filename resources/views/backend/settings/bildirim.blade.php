@extends('backend.settings.layout')
@section('settings_title', 'Sistem İçi ve E-Posta Bildirimleri')
@section('settings_content')

    <h5 class="text-primary mb-3"><i data-feather="bell" class="me-2"></i>E-posta Bildirimleri</h5>
    <div class="row gx-3 mb-4">
        <div class="col-md-6">
            <label class="small mb-1">Yeni iletişim formu geldiğinde bildir</label>
            <select class="form-select" name="notify_new_contact_form">
                <option value="1" {{ ($settings['notify_new_contact_form'] ?? '1') == '1' ? 'selected' : '' }}>Evet, e-posta gönder</option>
                <option value="0" {{ ($settings['notify_new_contact_form'] ?? '') == '0' ? 'selected' : '' }}>Hayır</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Bildirimlerin gönderileceği e-posta adresi</label>
            <input class="form-control" type="email" name="notify_admin_email" value="{{ $settings['notify_admin_email'] ?? '' }}" placeholder="Örn: info@akademi.com">
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="cpu" class="me-2"></i>Sistem ve teknik bildirimler</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">Yeni yönetici veya kullanıcı kaydını bildir</label>
            <select class="form-select" name="notify_new_user">
                <option value="1" {{ ($settings['notify_new_user'] ?? '') == '1' ? 'selected' : '' }}>Evet</option>
                <option value="0" {{ ($settings['notify_new_user'] ?? '') == '0' ? 'selected' : '' }}>Hayır</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Kritik sistem hatalarını bildir</label>
            <select class="form-select" name="notify_system_errors">
                <option value="0" {{ ($settings['notify_system_errors'] ?? '0') == '0' ? 'selected' : '' }}>Hayır (yalnızca kayıtlara yaz)</option>
                <option value="1" {{ ($settings['notify_system_errors'] ?? '0') == '1' ? 'selected' : '' }}>Evet (anında e-posta gönder)</option>
            </select>
        </div>
    </div>

    <hr class="my-4">
    <h5 class="text-primary mb-2"><i data-feather="send" class="me-2"></i>SMTP E-posta Ayarları</h5>
    <p class="text-muted small mb-3">
        Hosting sağlayıcınızın SMTP bilgilerini girin. IHS/Zimbra için önce 587 TLS, çalışmazsa 465 SSL seçeneğini deneyin.
        Şifre ekranda gösterilmez ve güvenli biçimde saklanır.
    </p>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">SMTP sunucusu</label>
            <input class="form-control" type="text" name="smtp_host" value="{{ $settings['smtp_host'] ?? '' }}" placeholder="mail.kyslab.com.tr">
        </div>
        <div class="col-md-3">
            <label class="small mb-1">Port</label>
            <input class="form-control" type="number" name="smtp_port" value="{{ $settings['smtp_port'] ?? '587' }}" min="1" max="65535">
        </div>
        <div class="col-md-3">
            <label class="small mb-1">Güvenlik</label>
            <select class="form-select" name="smtp_encryption">
                <option value="tls" {{ ($settings['smtp_encryption'] ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS (önerilen)</option>
                <option value="ssl" {{ ($settings['smtp_encryption'] ?? '') === 'ssl' ? 'selected' : '' }}>SSL</option>
                <option value="none" {{ ($settings['smtp_encryption'] ?? '') === 'none' ? 'selected' : '' }}>Şifreleme yok</option>
            </select>
        </div>
    </div>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">SMTP kullanıcı adı</label>
            <input class="form-control" type="text" name="smtp_username" value="{{ $settings['smtp_username'] ?? '' }}" placeholder="Genellikle tam e-posta adresi">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">SMTP şifresi</label>
            <input class="form-control" type="password" name="smtp_password" value="" autocomplete="new-password" placeholder="Değiştirmek için yeni şifre girin">
        </div>
    </div>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">Gönderen e-posta adresi</label>
            <input class="form-control" type="email" name="smtp_from_address" value="{{ $settings['smtp_from_address'] ?? '' }}" placeholder="iletisim@kyslab.com.tr">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Gönderen adı</label>
            <input class="form-control" type="text" name="smtp_from_name" value="{{ $settings['smtp_from_name'] ?? 'KysLab' }}" placeholder="KysLab">
        </div>
    </div>

    <div class="border rounded p-3 mb-3" style="background:#fbfaf7">
        <div class="row gx-3 align-items-end">
            <div class="col-md-8">
                <label class="small mb-1">Test e-postasının gönderileceği adres</label>
                <input class="form-control" type="email" name="smtp_test_recipient" value="{{ old('smtp_test_recipient', auth()->user()->email) }}" placeholder="test@ornek.com">
                @error('smtp_test_recipient')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <button class="btn btn-outline-success w-100" type="submit" formaction="{{ route('settings.mail.test') }}" formmethod="POST">
                    <i data-feather="mail" class="me-1"></i> Test e-postası gönder
                </button>
            </div>
        </div>
        <div class="small text-muted mt-2">Önce ayarları kaydedin, ardından test düğmesine basın.</div>
    </div>
@endsection
