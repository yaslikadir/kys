@extends('backend.settings.layout')
@section('settings_title', 'Sistem & Çekirdek Yapılandırması')
@section('settings_content')

    <div class="alert alert-info alert-solid mb-4">
        <strong>Sunucu Bilgisi:</strong> PHP Sürümü: <code>{{ phpversion() }}</code> | Laravel Sürümü: <code>{{ app()->version() }}</code>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="server" class="me-2"></i>Kuyruk & Arka Plan İşlemleri (Queue)</h5>
    <div class="row gx-3 mb-4">
        <div class="col-md-6">
            <label class="small mb-1">Kuyruk Sürücüsü (Queue Connection)</label>
            <select class="form-select" name="sys_queue_connection">
                <option value="sync" {{ ($settings['sys_queue_connection'] ?? '') == 'sync' ? 'selected' : '' }}>Sync (Anlık - Bekleterek)</option>
                <option value="database" {{ ($settings['sys_queue_connection'] ?? '') == 'database' ? 'selected' : '' }}>Database (Arka Planda - Önerilen)</option>
                <option value="redis" {{ ($settings['sys_queue_connection'] ?? '') == 'redis' ? 'selected' : '' }}>Redis (Yüksek Performanslı)</option>
            </select>
            <div class="small text-muted mt-1">E-posta gönderimi gibi uzun süren işlemleri arka plana atar.</div>
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Cron Job (Zamanlanmış Görevler) Anahtarı</label>
            <input class="form-control" type="text" name="sys_cron_key" value="{{ $settings['sys_cron_key'] ?? Str::random(16) }}">
            <div class="small text-muted mt-1">Dışarıdan cron tetiklemek için güvenlik anahtarı.</div>
        </div>
    </div>
@endsection