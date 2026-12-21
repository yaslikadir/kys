@extends('backend.settings.layout')
@section('settings_title', 'Geliştirici (Developer) Modu')
@section('settings_content')

    <div class="alert alert-danger alert-solid mb-4">
        <i data-feather="alert-octagon" class="me-1"></i>
        <strong>DİKKAT:</strong> Bu sekmedeki ayarlar sistemin çekirdek davranışını değiştirir. Canlı (Production) ortamlarda Debug modunun daima kapalı olması gerekir.
    </div>

    <h5 class="text-primary mb-3"><i data-feather="terminal" class="me-2"></i>Ortam Değişkenleri</h5>
    <div class="row gx-3 mb-4">
        <div class="col-md-6">
            <label class="small mb-1">Uygulama Ortamı (APP_ENV)</label>
            <select class="form-select" name="dev_app_env">
                <option value="production" {{ ($settings['dev_app_env'] ?? '') == 'production' ? 'selected' : '' }}>Production (Canlı Sunucu)</option>
                <option value="local" {{ ($settings['dev_app_env'] ?? '') == 'local' ? 'selected' : '' }}>Local (Geliştirme Ortamı)</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Hata Gösterimi (APP_DEBUG)</label>
            <select class="form-select" name="dev_app_debug">
                <option value="false" {{ ($settings['dev_app_debug'] ?? '') == 'false' ? 'selected' : '' }}>Kapalı (Ziyaretçiye hata kodunu gösterme)</option>
                <option value="true" {{ ($settings['dev_app_debug'] ?? '') == 'true' ? 'selected' : '' }}>Açık (Hata detaylarını ekrana bas)</option>
            </select>
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="code" class="me-2"></i>Dışarıya Açık API (Headless CMS Modu)</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">Sistemi Dış API'lere Aç (REST API)</label>
            <select class="form-select" name="dev_api_active">
                <option value="0" {{ ($settings['dev_api_active'] ?? '') == '0' ? 'selected' : '' }}>Kapalı (Sadece kendi frontend'i çalışsın)</option>
                <option value="1" {{ ($settings['dev_api_active'] ?? '') == '1' ? 'selected' : '' }}>Açık (Dışarıdan JSON veri çekilebilir)</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Global API Access Token</label>
            <input class="form-control" type="text" name="dev_api_token" value="{{ $settings['dev_api_token'] ?? '' }}" placeholder="API istekleri için güvenlik token'ı">
        </div>
    </div>
@endsection