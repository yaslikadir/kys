@extends('backend.settings.layout')
@section('settings_title', 'Genel Ayarlar')
@section('settings_content')

    <!-- Site Alt Grubu -->
    <h5 class="text-primary mb-3"><i data-feather="globe" class="me-2"></i>Site Bilgileri</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">Site Adı</label>
            <input class="form-control" type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Site Kısa Adı</label>
            <input class="form-control" type="text" name="site_short_name" value="{{ $settings['site_short_name'] ?? '' }}">
        </div>
    </div>
    <div class="mb-3">
        <label class="small mb-1">Site Sloganı</label>
        <input class="form-control" type="text" name="site_slogan" value="{{ $settings['site_slogan'] ?? '' }}">
    </div>
    <div class="mb-3">
        <label class="small mb-1">Site Açıklaması</label>
        <textarea class="form-control" name="site_description" rows="3">{{ $settings['site_description'] ?? '' }}</textarea>
    </div>
    <div class="row gx-3 mb-4">
        <div class="col-md-6">
            <label class="small mb-1">Site URL</label>
            <input class="form-control" type="url" name="site_url" value="{{ $settings['site_url'] ?? url('/') }}">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Admin Panel URL</label>
            <input class="form-control" type="text" name="admin_url" value="{{ $settings['admin_url'] ?? 'admin' }}">
        </div>
    </div>

    <!-- Varsayılanlar Alt Grubu -->
    <h5 class="text-primary mb-3"><i data-feather="map-pin" class="me-2"></i>Bölgesel Varsayılanlar</h5>
    <div class="row gx-3 mb-4">
        <div class="col-md-4">
            <label class="small mb-1">Varsayılan Dil</label>
            <input class="form-control" type="text" name="default_language" value="{{ $settings['default_language'] ?? 'tr' }}" placeholder="Örn: tr">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Varsayılan Ülke</label>
            <input class="form-control" type="text" name="default_country" value="{{ $settings['default_country'] ?? 'Türkiye' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Varsayılan Şehir</label>
            <input class="form-control" type="text" name="default_city" value="{{ $settings['default_city'] ?? 'İstanbul' }}">
        </div>
    </div>

    <!-- Site Durumu Alt Grubu -->
    <h5 class="text-primary mb-3"><i data-feather="power" class="me-2"></i>Site Durumu</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-4">
            <label class="small mb-1">Site Aktif/Pasif</label>
            <select class="form-select" name="site_status">
                <option value="1" {{ ($settings['site_status'] ?? '') == '1' ? 'selected' : '' }}>Aktif (Yayında)</option>
                <option value="0" {{ ($settings['site_status'] ?? '') == '0' ? 'selected' : '' }}>Bakım Modu / Pasif</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Varsayılan Ana Sayfa</label>
            <input class="form-control" type="text" name="default_home_page" value="{{ $settings['default_home_page'] ?? 'home' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">404 Sayfa Yönlendirmesi</label>
            <input class="form-control" type="text" name="page_404" value="{{ $settings['page_404'] ?? '404' }}">
        </div>
    </div>
@endsection