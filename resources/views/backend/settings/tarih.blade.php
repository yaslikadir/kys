@extends('backend.settings.layout')
@section('settings_title', 'Tarih & Saat Ayarları')
@section('settings_content')

    <h5 class="text-primary mb-3"><i data-feather="calendar" class="me-2"></i>Zaman Dilimi & Formatlar</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">Site Zaman Dilimi (Timezone)</label>
            <select class="form-select" name="timezone_site">
                <option value="Europe/Istanbul" {{ ($settings['timezone_site'] ?? '') == 'Europe/Istanbul' ? 'selected' : '' }}>Europe/Istanbul (GMT+3)</option>
                <option value="Europe/London" {{ ($settings['timezone_site'] ?? '') == 'Europe/London' ? 'selected' : '' }}>Europe/London</option>
                <option value="UTC" {{ ($settings['timezone_site'] ?? '') == 'UTC' ? 'selected' : '' }}>UTC</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Haftanın İlk Günü</label>
            <select class="form-select" name="date_first_day">
                <option value="1" {{ ($settings['date_first_day'] ?? '') == '1' ? 'selected' : '' }}>Pazartesi</option>
                <option value="0" {{ ($settings['date_first_day'] ?? '') == '0' ? 'selected' : '' }}>Pazar</option>
            </select>
        </div>
    </div>

    <div class="row gx-3 mb-4">
        <div class="col-md-4">
            <label class="small mb-1">Tarih Formatı</label>
            <select class="form-select" name="date_format">
                <option value="d.m.Y" {{ ($settings['date_format'] ?? '') == 'd.m.Y' ? 'selected' : '' }}>d.m.Y (31.12.2026)</option>
                <option value="d/m/Y" {{ ($settings['date_format'] ?? '') == 'd/m/Y' ? 'selected' : '' }}>d/m/Y (31/12/2026)</option>
                <option value="Y-m-d" {{ ($settings['date_format'] ?? '') == 'Y-m-d' ? 'selected' : '' }}>Y-m-d (2026-12-31)</option>
                <option value="d F Y" {{ ($settings['date_format'] ?? '') == 'd F Y' ? 'selected' : '' }}>d F Y (31 Aralık 2026)</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Saat Formatı</label>
            <select class="form-select" name="time_format">
                <option value="H:i" {{ ($settings['time_format'] ?? '') == 'H:i' ? 'selected' : '' }}>24 Saat (21:30)</option>
                <option value="h:i A" {{ ($settings['time_format'] ?? '') == 'h:i A' ? 'selected' : '' }}>12 Saat (09:30 PM)</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Göreceli Zaman (Örn: 3 saat önce)</label>
            <select class="form-select" name="time_relative">
                <option value="1" {{ ($settings['time_relative'] ?? '') == '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ ($settings['time_relative'] ?? '') == '0' ? 'selected' : '' }}>Pasif</option>
            </select>
        </div>
    </div>
@endsection