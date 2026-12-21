@extends('backend.settings.layout')
@section('settings_title', 'Kullanıcı & Yönetici Ayarları')
@section('settings_content')

    <h5 class="text-primary mb-3"><i data-feather="user-plus" class="me-2"></i>Kullanıcı Ekleme/Davet İşlemleri</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">Yeni Yönetici Eklendiğinde Varsayılan Rol</label>
            <select class="form-select" name="user_default_role">
                <option value="editor" {{ ($settings['user_default_role'] ?? '') == 'editor' ? 'selected' : '' }}>Editör (Kısıtlı Yetki)</option>
                <option value="admin" {{ ($settings['user_default_role'] ?? '') == 'admin' ? 'selected' : '' }}>Yönetici (Admin)</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Davetiye (Invite) Sistemi</label>
            <select class="form-select" name="user_invite_active">
                <option value="1" {{ ($settings['user_invite_active'] ?? '') == '1' ? 'selected' : '' }}>Aktif (Kullanıcılar sisteme e-posta davetiyle girsin)</option>
                <option value="0" {{ ($settings['user_invite_active'] ?? '') == '0' ? 'selected' : '' }}>Pasif (Doğrudan şifre belirleyerek kayıt edilsin)</option>
            </select>
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="lock" class="me-2"></i>İki Faktörlü Doğrulama (2FA)</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-12">
            <label class="small mb-1">Yöneticiler (Admin) İçin 2FA Zorunluluğu</label>
            <select class="form-select" name="user_require_2fa">
                <option value="0" {{ ($settings['user_require_2fa'] ?? '') == '0' ? 'selected' : '' }}>İsteğe Bağlı</option>
                <option value="1" {{ ($settings['user_require_2fa'] ?? '') == '1' ? 'selected' : '' }}>Zorunlu (Giriş yaptıktan sonra 2FA kurmaya zorla)</option>
            </select>
        </div>
    </div>
@endsection