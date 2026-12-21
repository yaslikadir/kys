@extends('backend.settings.layout')
@section('settings_title', 'SEO ve Arama Motoru Ayarları')
@section('settings_content')

    <h5 class="text-primary mb-3"><i data-feather="search" class="me-2"></i>Genel SEO Meta Verileri</h5>
    <div class="mb-3">
        <label class="small mb-1">Varsayılan Site Title</label>
        <input class="form-control" type="text" name="seo_default_title" value="{{ $settings['seo_default_title'] ?? '' }}" placeholder="Örn: Akademi - Profesyonel Eğitim Platformu">
    </div>
    <div class="mb-3">
        <label class="small mb-1">Varsayılan Meta Description</label>
        <textarea class="form-control" name="seo_meta_description" rows="3" placeholder="Google aramalarında çıkacak açıklama metni">{{ $settings['seo_meta_description'] ?? '' }}</textarea>
    </div>
    <div class="mb-4">
        <label class="small mb-1">Meta Keywords (Virgülle Ayırın)</label>
        <input class="form-control" type="text" name="seo_meta_keywords" value="{{ $settings['seo_meta_keywords'] ?? '' }}" placeholder="akademi, eğitim, kurs">
    </div>

    <h5 class="text-primary mb-3"><i data-feather="eye" class="me-2"></i>Arama Motoru Görünürlüğü</h5>
    <div class="row gx-3 mb-4">
        <div class="col-md-6">
            <label class="small mb-1">Robots (Index/Follow)</label>
            <select class="form-select" name="seo_robots">
                <option value="index, follow" {{ ($settings['seo_robots'] ?? '') == 'index, follow' ? 'selected' : '' }}>Index, Follow (Önerilen)</option>
                <option value="noindex, follow" {{ ($settings['seo_robots'] ?? '') == 'noindex, follow' ? 'selected' : '' }}>NoIndex, Follow</option>
                <option value="noindex, nofollow" {{ ($settings['seo_robots'] ?? '') == 'noindex, nofollow' ? 'selected' : '' }}>NoIndex, NoFollow (Arama motorlarına kapat)</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Sitemap (Site Haritası) Otomatik Oluştur</label>
            <select class="form-select" name="seo_sitemap_active">
                <option value="1" {{ ($settings['seo_sitemap_active'] ?? '') == '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ ($settings['seo_sitemap_active'] ?? '') == '0' ? 'selected' : '' }}>Pasif</option>
            </select>
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="share-2" class="me-2"></i>Open Graph (Sosyal Medya Paylaşım Görünümü)</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">OG Site Name</label>
            <input class="form-control" type="text" name="seo_og_site_name" value="{{ $settings['seo_og_site_name'] ?? '' }}">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">OG Varsayılan Görsel (Image URL)</label>
            <input class="form-control" type="url" name="seo_og_image" value="{{ $settings['seo_og_image'] ?? '' }}" placeholder="https://akademi.com/images/og-image.jpg">
        </div>
    </div>
@endsection