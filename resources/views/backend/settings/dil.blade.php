@extends('backend.settings.layout')
@section('settings_title', 'Dil & Bölge Ayarları')
@section('settings_content')

    <!-- Dil Alt Grubu -->
    <h5 class="text-primary mb-3"><i data-feather="globe" class="me-2"></i>Dil Tercihleri</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">Varsayılan Dil (Locale)</label>
            <select class="form-select" name="language_default">
                <option value="tr" {{ ($settings['language_default'] ?? '') == 'tr' ? 'selected' : '' }}>Türkçe (TR)</option>
                <option value="en" {{ ($settings['language_default'] ?? '') == 'en' ? 'selected' : '' }}>İngilizce (EN)</option>
                <option value="de" {{ ($settings['language_default'] ?? '') == 'de' ? 'selected' : '' }}>Almanca (DE)</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Aktif Diller (Virgülle ayırın)</label>
            <input class="form-control" type="text" name="language_active" value="{{ $settings['language_active'] ?? 'tr,en' }}" placeholder="Örn: tr,en,de">
        </div>
    </div>

    <div class="row gx-3 mb-4">
        <div class="col-md-4">
            <label class="small mb-1">Dil Değiştirici Göster</label>
            <select class="form-select" name="language_selector_active">
                <option value="1" {{ ($settings['language_selector_active'] ?? '') == '1' ? 'selected' : '' }}>Evet, Göster</option>
                <option value="0" {{ ($settings['language_selector_active'] ?? '') == '0' ? 'selected' : '' }}>Hayır, Gizle</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="small mb-1">URL'de Dil Kullan (örn: /en/hakkimizda)</label>
            <select class="form-select" name="language_url_active">
                <option value="1" {{ ($settings['language_url_active'] ?? '') == '1' ? 'selected' : '' }}>Evet</option>
                <option value="0" {{ ($settings['language_url_active'] ?? '') == '0' ? 'selected' : '' }}>Hayır</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="small mb-1">RTL (Sağdan Sola) Desteği</label>
            <select class="form-select" name="language_rtl">
                <option value="0" {{ ($settings['language_rtl'] ?? '') == '0' ? 'selected' : '' }}>Kapalı</option>
                <option value="1" {{ ($settings['language_rtl'] ?? '') == '1' ? 'selected' : '' }}>Açık</option>
            </select>
        </div>
    </div>
@endsection