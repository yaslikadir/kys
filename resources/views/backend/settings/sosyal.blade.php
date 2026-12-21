@extends('backend.settings.layout')
@section('settings_title', 'Sosyal Medya Hesapları & Bağlantılar')
@section('settings_content')

    <h5 class="text-primary mb-3"><i data-feather="thumbs-up" class="me-2"></i>Sosyal Medya Profilleri (URL)</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">LinkedIn URL</label>
            <input class="form-control" type="url" name="social_linkedin" value="{{ $settings['social_linkedin'] ?? '' }}" placeholder="https://linkedin.com/company/akademi">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Instagram URL</label>
            <input class="form-control" type="url" name="social_instagram" value="{{ $settings['social_instagram'] ?? '' }}" placeholder="https://instagram.com/akademi">
        </div>
    </div>
    
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">X (Twitter) URL</label>
            <input class="form-control" type="url" name="social_twitter" value="{{ $settings['social_twitter'] ?? '' }}">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Facebook URL</label>
            <input class="form-control" type="url" name="social_facebook" value="{{ $settings['social_facebook'] ?? '' }}">
        </div>
    </div>

    <div class="row gx-3 mb-4">
        <div class="col-md-6">
            <label class="small mb-1">YouTube Kanal URL</label>
            <input class="form-control" type="url" name="social_youtube" value="{{ $settings['social_youtube'] ?? '' }}">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Telegram / Diğer</label>
            <input class="form-control" type="url" name="social_telegram" value="{{ $settings['social_telegram'] ?? '' }}">
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="layout" class="me-2"></i>Görünüm Ayarları</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-4">
            <label class="small mb-1">Footer'da Göster</label>
            <select class="form-select" name="social_show_footer">
                <option value="1" {{ ($settings['social_show_footer'] ?? '') == '1' ? 'selected' : '' }}>Evet</option>
                <option value="0" {{ ($settings['social_show_footer'] ?? '') == '0' ? 'selected' : '' }}>Hayır</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Header'da Göster</label>
            <select class="form-select" name="social_show_header">
                <option value="0" {{ ($settings['social_show_header'] ?? '') == '0' ? 'selected' : '' }}>Hayır</option>
                <option value="1" {{ ($settings['social_show_header'] ?? '') == '1' ? 'selected' : '' }}>Evet</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="small mb-1">İletişim Sayfasında Göster</label>
            <select class="form-select" name="social_show_contact">
                <option value="1" {{ ($settings['social_show_contact'] ?? '') == '1' ? 'selected' : '' }}>Evet</option>
                <option value="0" {{ ($settings['social_show_contact'] ?? '') == '0' ? 'selected' : '' }}>Hayır</option>
            </select>
        </div>
    </div>
@endsection