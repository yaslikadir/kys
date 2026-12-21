@extends('backend.settings.layout')
@section('settings_title', '3. Parti Entegrasyonlar (API & SMS)')
@section('settings_content')

    <h5 class="text-primary mb-3"><i data-feather="message-square" class="me-2"></i>SMS Sağlayıcı Ayarları</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-4">
            <label class="small mb-1">SMS Sağlayıcı</label>
            <select class="form-select" name="api_sms_provider">
                <option value="none" {{ ($settings['api_sms_provider'] ?? '') == 'none' ? 'selected' : '' }}>Kullanma</option>
                <option value="netgsm" {{ ($settings['api_sms_provider'] ?? '') == 'netgsm' ? 'selected' : '' }}>NetGSM</option>
                <option value="iletisimmakinesi" {{ ($settings['api_sms_provider'] ?? '') == 'iletisimmakinesi' ? 'selected' : '' }}>İletişim Makinesi</option>
                <option value="twilio" {{ ($settings['api_sms_provider'] ?? '') == 'twilio' ? 'selected' : '' }}>Twilio</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="small mb-1">API Key / Kullanıcı Adı</label>
            <input class="form-control" type="text" name="api_sms_key" value="{{ $settings['api_sms_key'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">API Secret / Şifre</label>
            <input class="form-control" type="password" name="api_sms_secret" value="{{ $settings['api_sms_secret'] ?? '' }}">
        </div>
    </div>
    <div class="mb-4">
        <label class="small mb-1">Gönderici Başlığı (Alphanumeric Originator)</label>
        <input class="form-control" type="text" name="api_sms_title" value="{{ $settings['api_sms_title'] ?? '' }}" placeholder="Örn: AKADEMI">
    </div>

    <h5 class="text-primary mb-3"><i data-feather="credit-card" class="me-2"></i>Ödeme & Finans API (Opsiyonel)</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">Ödeme Altyapısı (Örn: Iyzico, PayTR)</label>
            <input class="form-control" type="text" name="api_payment_provider" value="{{ $settings['api_payment_provider'] ?? '' }}">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Test (Sandbox) Modu</label>
            <select class="form-select" name="api_payment_test_mode">
                <option value="1" {{ ($settings['api_payment_test_mode'] ?? '') == '1' ? 'selected' : '' }}>Aktif (Test Modu)</option>
                <option value="0" {{ ($settings['api_payment_test_mode'] ?? '') == '0' ? 'selected' : '' }}>Pasif (Canlı Mod)</option>
            </select>
        </div>
    </div>
@endsection