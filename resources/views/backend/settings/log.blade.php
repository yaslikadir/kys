@extends('backend.settings.layout')
@section('settings_title', 'Loglar ve Yönetici İşlemleri')
@section('settings_content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div><h5 class="mb-1 text-primary"><i data-feather="activity" class="me-2"></i>Kayıt merkezi</h5><div class="small text-muted">Yönetici hareketlerini ve Laravel teknik kayıtlarını buradan inceleyin.</div></div>
        <div class="small text-muted">Audit kayıtları: <strong>{{ count($auditEntries) }}</strong> · Teknik satır: <strong>{{ count($technicalEntries) }}</strong></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6"><div class="border rounded-3 p-3 h-100"><div class="d-flex justify-content-between align-items-center"><strong>Yönetici işlem kaydı</strong><span class="badge bg-{{ ($settings['log_audit_active'] ?? '1') === '1' ? 'success' : 'secondary' }}">{{ ($settings['log_audit_active'] ?? '1') === '1' ? 'Aktif' : 'Pasif' }}</span></div><p class="small text-muted mt-2 mb-0">POST, PATCH ve DELETE işlemlerinde kullanıcı, adres, IP ve sonuç kodu kaydedilir.</p></div></div>
        <div class="col-md-6"><div class="border rounded-3 p-3 h-100"><strong>Teknik uygulama kaydı</strong><p class="small text-muted mt-2 mb-0">Laravel hataları ve uyarıları <code>storage/logs/laravel.log</code> dosyasından okunur.</p></div></div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="users" class="me-2"></i>Audit ayarı</h5>
    <div class="mb-4"><label class="small mb-1">Yönetici işlemlerini kaydet</label><select class="form-select" name="log_audit_active"><option value="1" {{ ($settings['log_audit_active'] ?? '1') == '1' ? 'selected' : '' }}>Aktif</option><option value="0" {{ ($settings['log_audit_active'] ?? '') == '0' ? 'selected' : '' }}>Pasif</option></select><div class="small text-muted mt-1">Kapatılırsa yeni yönetici işlem kaydı yazılmaz; mevcut kayıtlar silinmez.</div></div>

    <div class="d-flex flex-wrap gap-2 mb-4"><button type="submit" formaction="{{ route('settings.log.audit-clear') }}" formmethod="POST" class="btn btn-outline-danger" onclick="return confirm('Yönetici işlem kayıtları kalıcı olarak temizlensin mi?')"><i class="fas fa-trash me-1"></i>Audit kayıtlarını temizle</button><button type="submit" formaction="{{ route('settings.log.technical-clear') }}" formmethod="POST" class="btn btn-outline-secondary" onclick="return confirm('Laravel teknik logu kalıcı olarak temizlensin mi?')"><i class="fas fa-eraser me-1"></i>Teknik logu temizle</button></div>

    <h5 class="text-primary mb-3"><i data-feather="user-check" class="me-2"></i>Son yönetici işlemleri</h5>
    <div class="table-responsive border rounded-3 mb-4"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th>Zaman</th><th>Kullanıcı</th><th>İşlem</th><th>Adres</th><th>Sonuç</th><th>IP</th></tr></thead><tbody>
    @forelse($auditEntries as $entry)
        @php $status = (int)($entry['status'] ?? 0); @endphp
        <tr><td class="small text-nowrap">{{ isset($entry['time']) ? \Carbon\Carbon::parse($entry['time'])->format('d.m.Y H:i:s') : '—' }}</td><td><strong>{{ $entry['user'] ?? '—' }}</strong><div class="small text-muted">{{ $entry['role'] ?? '' }}</div></td><td><span class="badge bg-dark">{{ $entry['method'] ?? '—' }}</span></td><td class="small"><code>{{ $entry['path'] ?? '—' }}</code></td><td><span class="badge bg-{{ $status >= 400 ? 'danger' : 'success' }}">{{ $status ?: '—' }}</span></td><td class="small">{{ $entry['ip'] ?? '—' }}</td></tr>
    @empty
        <tr><td colspan="6" class="text-center py-4 text-muted">Henüz yönetici işlem kaydı oluşmamış.</td></tr>
    @endforelse
    </tbody></table></div>

    <h5 class="text-primary mb-3"><i data-feather="file-text" class="me-2"></i>Son teknik log satırları</h5>
    <div class="border rounded-3 p-3" style="background:#1d2520;color:#d9ead3;max-height:360px;overflow:auto"><pre class="mb-0 small" style="white-space:pre-wrap;word-break:break-word;color:inherit">@forelse($technicalEntries as $line){{ $line }}
@empty
Henüz teknik log kaydı bulunmuyor.
@endforelse</pre></div>
@endsection
