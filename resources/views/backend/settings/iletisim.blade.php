@extends('backend.settings.layout')
@section('settings_title', 'İletişim & Lokasyon Bilgileri')
@section('settings_content')

    <!-- Genel İletişim Alt Grubu -->
    <h5 class="text-primary mb-3"><i data-feather="mail" class="me-2"></i>E-Posta & Telefonlar</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-4">
            <label class="small mb-1">Genel E-Posta</label>
            <input class="form-control" type="email" name="contact_email_general" value="{{ $settings['contact_email_general'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Destek E-Postası</label>
            <input class="form-control" type="email" name="contact_email_support" value="{{ $settings['contact_email_support'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Satış E-Postası</label>
            <input class="form-control" type="email" name="contact_email_sales" value="{{ $settings['contact_email_sales'] ?? '' }}">
        </div>
    </div>
    <div class="row gx-3 mb-4">
        <div class="col-md-4">
            <label class="small mb-1">Ana Telefon</label>
            <input class="form-control" type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">WhatsApp Numarası</label>
            <input class="form-control" type="text" name="contact_whatsapp" value="{{ $settings['contact_whatsapp'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Faks</label>
            <input class="form-control" type="text" name="contact_fax" value="{{ $settings['contact_fax'] ?? '' }}">
        </div>
    </div>

    <!-- Adres ve Harita Alt Grubu -->
    <h5 class="text-primary mb-3"><i data-feather="map" class="me-2"></i>Açık Adres & Harita</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-4">
            <label class="small mb-1">Ülke</label>
            <input class="form-control" type="text" name="address_country" value="{{ $settings['address_country'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Şehir</label>
            <input class="form-control" type="text" name="address_city" value="{{ $settings['address_city'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Posta Kodu</label>
            <input class="form-control" type="text" name="address_zip" value="{{ $settings['address_zip'] ?? '' }}">
        </div>
    </div>
    <div class="mb-4">
        <label class="small mb-1">Tam Adres</label>
        <textarea class="form-control" name="address_full" rows="2">{{ $settings['address_full'] ?? '' }}</textarea>
    </div>
    <div class="row gx-3 mb-4">
        <div class="col-md-4">
            <label class="small mb-1">Enlem (Latitude)</label>
            <input class="form-control" type="text" name="map_lat" value="{{ $settings['map_lat'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Boylam (Longitude)</label>
            <input class="form-control" type="text" name="map_lng" value="{{ $settings['map_lng'] ?? '' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Google Maps URL</label>
            <input class="form-control" type="url" name="map_url" value="{{ $settings['map_url'] ?? '' }}">
        </div>
    </div>

    <!-- Çalışma Saatleri Alt Grubu -->
    <h5 class="text-primary mb-3"><i data-feather="clock" class="me-2"></i>Çalışma Saatleri</h5>
    <div class="mb-3">
        <label class="small mb-1">Çalışma Saatleri (Örn: Pzt-Cuma 09:00-18:00)</label>
        <textarea class="form-control" name="working_hours" rows="3">{{ $settings['working_hours'] ?? '' }}</textarea>
    </div>
@endsection