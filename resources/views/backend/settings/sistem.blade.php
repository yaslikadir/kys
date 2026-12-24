@extends('backend.settings.layout')
@section('settings_title', 'Sistem Durumu ve Bakım İşlemleri')
@section('settings_content')
    @php
        $status = fn (bool $ok) => $ok ? ['Hazır', 'success'] : ['Kontrol gerekli', 'warning'];
        [$databaseLabel, $databaseColor] = $systemInfo['database'] === 'Bağlı' ? ['Bağlı', 'success'] : ['Bağlantı yok', 'danger'];
        [$storageLabel, $storageColor] = $status($systemInfo['storage_writable']);
        [$cacheLabel, $cacheColor] = $status($systemInfo['cache_writable']);
        [$linkLabel, $linkColor] = $status($systemInfo['storage_link']);
    @endphp

    <div class="alert {{ $systemInfo['debug'] ? 'alert-warning' : 'alert-success' }} alert-solid mb-4">
        <strong>{{ $systemInfo['debug'] ? 'Geliştirme modu açık' : 'Canlı çalışma modu aktif' }}</strong>
        <div class="small mt-1">Canlı sitede hata ayrıntılarının ziyaretçilere gösterilmemesi için APP_DEBUG kapalı olmalıdır.</div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3"><div class="border rounded-3 p-3 h-100"><div class="small text-muted">PHP</div><strong class="d-block fs-5 mt-2">{{ $systemInfo['php'] }}</strong></div></div>
        <div class="col-6 col-xl-3"><div class="border rounded-3 p-3 h-100"><div class="small text-muted">Laravel</div><strong class="d-block fs-5 mt-2">{{ $systemInfo['laravel'] }}</strong></div></div>
        <div class="col-6 col-xl-3"><div class="border rounded-3 p-3 h-100"><div class="small text-muted">Veritabanı</div><strong class="d-block fs-5 mt-2 text-{{ $databaseColor }}">{{ $databaseLabel }}</strong></div></div>
        <div class="col-6 col-xl-3"><div class="border rounded-3 p-3 h-100"><div class="small text-muted">Boş disk alanı</div><strong class="d-block fs-5 mt-2">{{ $systemInfo['disk_free'] }}</strong></div></div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="activity" class="me-2"></i>Çalışma durumu</h5>
    <div class="table-responsive border rounded-3 mb-4">
        <table class="table align-middle mb-0">
            <tbody>
                <tr><td>Uygulama ortamı</td><td class="text-end"><span class="badge bg-light text-dark border">{{ $systemInfo['environment'] }}</span></td></tr>
                <tr><td>Cache sürücüsü</td><td class="text-end"><code>{{ $systemInfo['cache'] }}</code></td></tr>
                <tr><td>Bakım modu</td><td class="text-end">@if($systemInfo['maintenance'])<span class="badge bg-warning text-dark">Aktif</span>@else<span class="badge bg-success">Pasif</span>@endif</td></tr>
                <tr><td><i class="fas fa-folder me-2 text-muted"></i>Storage klasörü yazılabilir</td><td class="text-end"><span class="badge bg-{{ $storageColor }}">{{ $storageLabel }}</span></td></tr>
                <tr><td><i class="fas fa-folder-open me-2 text-muted"></i>Cache klasörü yazılabilir</td><td class="text-end"><span class="badge bg-{{ $cacheColor }}">{{ $cacheLabel }}</span></td></tr>
                <tr><td><i class="fas fa-link me-2 text-muted"></i>Public storage bağlantısı</td><td class="text-end"><span class="badge bg-{{ $linkColor }}">{{ $linkLabel }}</span></td></tr>
            </tbody>
        </table>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="tool" class="me-2"></i>Güvenli bakım işlemleri</h5>
    <div class="row g-3 mb-4">
        <div class="col-md-6"><div class="border rounded-3 p-3 h-100"><strong>Uygulama önbelleğini temizle</strong><p class="small text-muted mt-2 mb-3">Config, route, view ve uygulama cache dosyalarını temizler. Veritabanı kayıtlarına dokunmaz.</p><button type="submit" formaction="{{ route('settings.system.cache') }}" formmethod="POST" class="btn btn-outline-primary"><i class="fas fa-broom me-1"></i>Cache temizle</button></div></div>
        <div class="col-md-6"><div class="border rounded-3 p-3 h-100"><strong>Public storage bağlantısı</strong><p class="small text-muted mt-2 mb-3">Yüklenen medya dosyalarının public/storage üzerinden görünmesini sağlar. Mevcut bağlantı varsa değiştirmez.</p><button type="submit" formaction="{{ route('settings.system.storage-link') }}" formmethod="POST" class="btn btn-outline-secondary"><i class="fas fa-link me-1"></i>Bağlantıyı kontrol et</button></div></div>
    </div>

    <div class="alert alert-light border mb-0"><i data-feather="info" class="me-2"></i>Bu sayfadaki işlemler migration çalıştırmaz, tablo silmez ve veritabanını sıfırlamaz.</div>
@endsection
