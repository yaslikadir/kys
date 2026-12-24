@extends('backend.settings.layout')
@section('settings_title', 'Bakım Modu Ayarları')
@section('settings_content')

    <div class="alert alert-warning alert-solid mb-4">
        <i data-feather="alert-triangle" class="me-1"></i>
        Siteyi bakım moduna aldığınızda normal ziyaretçiler belirlediğiniz mesajı görür. Yönetim paneli ve izinli IP adresleri erişmeye devam eder.
    </div>

    <div class="mb-4">
        <label class="small mb-1">Bakım Modu</label>
        <select class="form-select" name="maintenance_active">
            <option value="0" @selected(($settings['maintenance_active'] ?? '0') === '0')>Pasif (Site yayında)</option>
            <option value="1" @selected(($settings['maintenance_active'] ?? '0') === '1')>Aktif (Ziyaretçilere bakım ekranı göster)</option>
        </select>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="settings" class="me-2"></i>Bakım Ekranı İçeriği</h5>
    <div class="mb-3">
        <label class="small mb-1">Bakım Sayfası Başlığı</label>
        <input class="form-control" type="text" name="maintenance_title" value="{{ $settings['maintenance_title'] ?? 'Kısa Bir Süreliğine Bakımdayız' }}">
    </div>
    <div class="mb-4">
        <label class="small mb-1">Bakım Mesajı (Açıklama)</label>
        <textarea class="form-control" name="maintenance_message" rows="3">{{ $settings['maintenance_message'] ?? 'Altyapı yenileme çalışmalarımız nedeniyle sitemize geçici olarak erişilememektedir. Anlayışınız için teşekkür ederiz.' }}</textarea>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="clock" class="me-2"></i>Zamanlama ve Erişim</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">Tahmini Açılış Zamanı</label>
            <input class="form-control" type="datetime-local" name="maintenance_end_time" value="{{ $settings['maintenance_end_time'] ?? '' }}">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">İstisnai IP Adresleri (Virgülle Ayırın)</label>
            <input class="form-control" type="text" name="maintenance_allowed_ips" value="{{ $settings['maintenance_allowed_ips'] ?? '' }}" placeholder="192.168.1.1, 10.0.0.1">
            <div class="small text-muted mt-1">Bu IP'lere sahip kullanıcılar bakım modunu görmez.</div>
        </div>
    </div>
@endsection
