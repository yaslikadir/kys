@extends('backend.settings.layout')
@section('settings_title', 'Dosya Yükleme & Medya Ayarları')
@section('settings_content')

    <h5 class="text-primary mb-3"><i data-feather="upload-cloud" class="me-2"></i>Yükleme Sınırları ve İzinler</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">Maksimum Dosya Boyutu (MB)</label>
            <input class="form-control" type="number" name="media_max_size" value="{{ $settings['media_max_size'] ?? '5' }}" placeholder="Örn: 5">
            <div class="small text-muted mt-1">Sunucu (php.ini) limiti: {{ ini_get('upload_max_filesize') }}</div>
        </div>
        <div class="col-md-6">
            <label class="small mb-1">İzin Verilen Dosya Uzantıları</label>
            <input class="form-control" type="text" name="media_allowed_types" value="{{ $settings['media_allowed_types'] ?? 'jpg,jpeg,png,gif,pdf,doc,docx' }}">
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="image" class="me-2"></i>Görsel Optimizasyonu</h5>
    <div class="row gx-3 mb-4">
        <div class="col-md-6">
            <label class="small mb-1">Yüklenen Görselleri Otomatik WebP'ye Çevir</label>
            <select class="form-select" name="media_convert_webp">
                <option value="1" {{ ($settings['media_convert_webp'] ?? '') == '1' ? 'selected' : '' }}>Evet (Performans için önerilir)</option>
                <option value="0" {{ ($settings['media_convert_webp'] ?? '') == '0' ? 'selected' : '' }}>Hayır (Orijinal haliyle bırak)</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Maksimum Görsel Genişliği (px)</label>
            <input class="form-control" type="number" name="media_max_width" value="{{ $settings['media_max_width'] ?? '1920' }}" placeholder="Örn: 1920">
            <div class="small text-muted mt-1">Daha büyük görseller bu boyuta küçültülür.</div>
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="hard-drive" class="me-2"></i>Depolama Sürücüsü (Storage)</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-12">
            <label class="small mb-1">Dosyaların Kaydedileceği Yer</label>
            <select class="form-select" name="media_storage_driver">
                <option value="local" {{ ($settings['media_storage_driver'] ?? '') == 'local' ? 'selected' : '' }}>Yerel Sunucu (Local / Public)</option>
                <option value="s3" {{ ($settings['media_storage_driver'] ?? '') == 's3' ? 'selected' : '' }}>Amazon S3 / DigitalOcean Spaces</option>
            </select>
        </div>
    </div>
@endsection