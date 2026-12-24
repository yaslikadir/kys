@extends('backend.settings.layout')
@section('settings_title', 'Yasal Metinler & KVKK Ayarları')
@section('settings_content')

    <h5 class="text-primary mb-3"><i data-feather="file-text" class="me-2"></i>Yasal sayfa bağlantıları</h5>
    <div class="alert alert-info alert-solid mb-4">Sitenizin alt kısmında (footer) ve formlarda kullanılacak yasal sayfa linklerini buraya girin (Örn: /gizlilik-politikasi).</div>
    
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">Gizlilik Politikası URL</label>
            <input class="form-control" type="text" name="legal_privacy_url" value="{{ $settings['legal_privacy_url'] ?? '/gizlilik-politikasi' }}">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Kullanım Koşulları URL</label>
            <input class="form-control" type="text" name="legal_terms_url" value="{{ $settings['legal_terms_url'] ?? '/kullanim-kosullari' }}">
        </div>
    </div>
    <div class="row gx-3 mb-4">
        <div class="col-md-6">
            <label class="small mb-1">KVKK Aydınlatma Metni URL</label>
            <input class="form-control" type="text" name="legal_kvkk_url" value="{{ $settings['legal_kvkk_url'] ?? '/kvkk-aydinlatma-metni' }}">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Çerez Politikası URL</label>
            <input class="form-control" type="text" name="legal_cookie_url" value="{{ $settings['legal_cookie_url'] ?? '/cerez-politikasi' }}">
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="shield" class="me-2"></i>Çerez onay çubuğu</h5>
    <div class="alert alert-warning alert-solid mb-3">
        Çerez çubuğu aktif olduğunda ziyaretçinin tercihi tarayıcıda saklanır. Analiz ve pazarlama amaçlı izleme kodları, ziyaretçi kabul verene kadar çalıştırılmaz.
    </div>
    <div class="row gx-3 mb-3">
        <div class="col-md-4">
            <label class="small mb-1">Çerez onayı</label>
            <select class="form-select" name="cookie_banner_active">
                <option value="1" {{ ($settings['cookie_banner_active'] ?? '1') == '1' ? 'selected' : '' }}>Aktif (ziyaretçiye göster)</option>
                <option value="0" {{ ($settings['cookie_banner_active'] ?? '') == '0' ? 'selected' : '' }}>Pasif</option>
            </select>
        </div>
        <div class="col-md-8">
            <label class="small mb-1">Çerez açıklaması</label>
            <input class="form-control" type="text" name="cookie_banner_text" value="{{ $settings['cookie_banner_text'] ?? 'Sizlere daha iyi hizmet verebilmek için sitemizde çerezler kullanılmaktadır.' }}">
        </div>
    </div>
@endsection
