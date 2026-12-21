@extends('backend.settings.layout')
@section('settings_title', 'Önbellek (Cache) & Performans Ayarları')
@section('settings_content')

    <h5 class="text-primary mb-3"><i data-feather="zap" class="me-2"></i>Sistem Önbelleği</h5>
    <div class="row gx-3 mb-4">
        <div class="col-md-4">
            <label class="small mb-1">Cache Sürücüsü</label>
            <select class="form-select" name="cache_driver">
                <option value="file" {{ ($settings['cache_driver'] ?? '') == 'file' ? 'selected' : '' }}>File (Yerel Dosya - Standart)</option>
                <option value="redis" {{ ($settings['cache_driver'] ?? '') == 'redis' ? 'selected' : '' }}>Redis (Yüksek Performans)</option>
                <option value="memcached" {{ ($settings['cache_driver'] ?? '') == 'memcached' ? 'selected' : '' }}>Memcached</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Varsayılan Cache Ömrü (Dakika)</label>
            <input class="form-control" type="number" name="cache_lifetime" value="{{ $settings['cache_lifetime'] ?? '60' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Dinamik Sayfa Önbelleği (Page Cache)</label>
            <select class="form-select" name="cache_page_active">
                <option value="0" {{ ($settings['cache_page_active'] ?? '') == '0' ? 'selected' : '' }}>Pasif</option>
                <option value="1" {{ ($settings['cache_page_active'] ?? '') == '1' ? 'selected' : '' }}>Aktif</option>
            </select>
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="minimize" class="me-2"></i>Sıkıştırma (Minification)</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-4">
            <label class="small mb-1">HTML Sıkıştırma</label>
            <select class="form-select" name="perf_minify_html">
                <option value="0" {{ ($settings['perf_minify_html'] ?? '') == '0' ? 'selected' : '' }}>Pasif</option>
                <option value="1" {{ ($settings['perf_minify_html'] ?? '') == '1' ? 'selected' : '' }}>Aktif</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="small mb-1">CSS Sıkıştırma</label>
            <select class="form-select" name="perf_minify_css">
                <option value="0" {{ ($settings['perf_minify_css'] ?? '') == '0' ? 'selected' : '' }}>Pasif</option>
                <option value="1" {{ ($settings['perf_minify_css'] ?? '') == '1' ? 'selected' : '' }}>Aktif</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="small mb-1">JS Sıkıştırma</label>
            <select class="form-select" name="perf_minify_js">
                <option value="0" {{ ($settings['perf_minify_js'] ?? '') == '0' ? 'selected' : '' }}>Pasif</option>
                <option value="1" {{ ($settings['perf_minify_js'] ?? '') == '1' ? 'selected' : '' }}>Aktif</option>
            </select>
        </div>
    </div>
@endsection