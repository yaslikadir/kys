@extends('backend.settings.layout')
@section('settings_title', 'Formlar ve Yanıt Yönetimi')
@section('settings_content')

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h5 class="mb-1" style="color:#477a2f"><i data-feather="inbox" class="me-2"></i>Form merkezi</h5>
            <div class="small text-muted">Dinamik formlar oluşturun, yayınlayın ve gelen yanıtları tek ekrandan takip edin.</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('form-submissions.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-inbox me-1"></i>Tüm yanıtlar</a>
            <a href="{{ route('forms.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Yeni form</a>
        </div>
    </div>

    @php
        $formCount = $managedForms->count();
        $activeFormCount = $managedForms->where('is_active', true)->count();
        $totalSubmissionCount = $managedForms->sum('submissions_count');
        $newSubmissionCount = $recentSubmissions->where('status', 'new')->count();
    @endphp
    <div class="row g-3 mb-4">
        @foreach([
            ['label'=>'Toplam form','value'=>$formCount,'icon'=>'fa-layer-group','color'=>'#477a2f'],
            ['label'=>'Yayındaki form','value'=>$activeFormCount,'icon'=>'fa-toggle-on','color'=>'#198754'],
            ['label'=>'Toplam yanıt','value'=>$totalSubmissionCount,'icon'=>'fa-inbox','color'=>'#0d6efd'],
            ['label'=>'Yeni yanıt','value'=>$newSubmissionCount,'icon'=>'fa-bell','color'=>'#d97706'],
        ] as $stat)
            <div class="col-6 col-xl-3"><div class="border rounded-3 p-3 h-100" style="background:#fbfaf7;border-color:#d9ded6!important"><div class="small text-muted">{{ $stat['label'] }}</div><div class="d-flex align-items-center justify-content-between mt-2"><strong class="fs-3" style="color:{{ $stat['color'] }}">{{ $stat['value'] }}</strong><i class="fas {{ $stat['icon'] }} fa-lg" style="color:{{ $stat['color'] }}"></i></div></div></div>
        @endforeach
    </div>

    <div class="card border mb-4" style="border-color:#d9ded6!important">
        <div class="card-header bg-white d-flex justify-content-between align-items-center"><strong>Formlarınız</strong><a href="{{ route('forms.index') }}" class="small text-decoration-none">Ayrıntılı yönetim ekranı →</a></div>
        <div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th>Form</th><th>Adres</th><th>Yanıt</th><th>Durum</th><th class="text-end">İşlem</th></tr></thead><tbody>
        @forelse($managedForms as $form)
            <tr><td><strong>{{ $form->name }}</strong><div class="small text-muted">{{ count($form->fields ?? []) }} alan</div></td><td><code>/{{ $form->slug }}</code></td><td><a href="{{ route('forms.submissions', $form) }}" class="text-decoration-none">{{ $form->submissions_count }} yanıt</a></td><td>@if($form->is_active)<span class="badge bg-success">Yayında</span>@else<span class="badge bg-secondary">Pasif</span>@endif</td><td class="text-end"><a href="{{ route('forms.edit', $form) }}" class="btn btn-sm btn-light"><i class="fas fa-pen text-primary"></i></a></td></tr>
        @empty
            <tr><td colspan="5" class="text-center py-4 text-muted">Henüz form oluşturulmamış. İlk formunuzu oluşturun.</td></tr>
        @endforelse
        </tbody></table></div>
    </div>

    <div class="card border mb-4" style="border-color:#d9ded6!important">
        <div class="card-header bg-white d-flex justify-content-between align-items-center"><strong>Son gelen yanıtlar</strong><a href="{{ route('form-submissions.index') }}" class="small text-decoration-none">Gelen kutusunu aç →</a></div>
        <div class="list-group list-group-flush">
        @forelse($recentSubmissions as $submission)
            <a href="{{ route('form-submissions.show', $submission) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"><span><strong>#{{ $submission->id }}</strong> · {{ $submission->form->name ?? 'Silinmiş form' }}<small class="d-block text-muted">{{ $submission->created_at->format('d.m.Y H:i') }}</small></span><span class="badge bg-{{ $submission->status === 'new' ? 'primary' : ($submission->status === 'closed' ? 'secondary' : 'warning') }}{{ $submission->status === 'in_progress' ? ' text-dark' : '' }}">{{ ['new'=>'Yeni','in_progress'=>'İnceleniyor','closed'=>'Kapatıldı'][$submission->status] ?? $submission->status }}</span></a>
        @empty
            <div class="p-4 text-center text-muted">Henüz form yanıtı gelmemiş.</div>
        @endforelse
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="sliders" class="me-2"></i>Genel form ayarları</h5>
    <div class="row gx-3 mb-4">
        <div class="col-md-6"><label class="small mb-1">Formdan Gelen Veriler</label><select class="form-select" name="form_save_database"><option value="1" {{ ($settings['form_save_database'] ?? '1') == '1' ? 'selected' : '' }}>Veritabanına kaydet ve e-posta gönder</option><option value="0" {{ ($settings['form_save_database'] ?? '') == '0' ? 'selected' : '' }}>Yalnızca e-posta gönder</option></select><div class="form-text">Yanıt takibi için veritabanına kayıt açık bırakılmalıdır.</div></div>
        <div class="col-md-6"><label class="small mb-1">Gönderene otomatik teşekkür e-postası</label><select class="form-select" name="form_auto_reply"><option value="1" {{ ($settings['form_auto_reply'] ?? '') == '1' ? 'selected' : '' }}>Aktif</option><option value="0" {{ ($settings['form_auto_reply'] ?? '') == '0' ? 'selected' : '' }}>Pasif</option></select></div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="shield" class="me-2"></i>Spam koruması</h5>
    <div class="row gx-3 mb-3"><div class="col-md-12 mb-3"><label class="small mb-1">CAPTCHA sağlayıcısı</label><select class="form-select" name="captcha_provider"><option value="math" {{ ($settings['captcha_provider'] ?? 'math') == 'math' ? 'selected' : '' }}>KysLab matematik doğrulaması (ücretsiz)</option><option value="none" {{ ($settings['captcha_provider'] ?? '') == 'none' ? 'selected' : '' }}>Kullanma (önerilmez)</option><option value="recaptcha_v2" {{ ($settings['captcha_provider'] ?? '') == 'recaptcha_v2' ? 'selected' : '' }}>Google reCAPTCHA v2</option><option value="recaptcha_v3" {{ ($settings['captcha_provider'] ?? '') == 'recaptcha_v3' ? 'selected' : '' }}>Google reCAPTCHA v3</option><option value="turnstile" {{ ($settings['captcha_provider'] ?? '') == 'turnstile' ? 'selected' : '' }}>Cloudflare Turnstile</option></select><div class="form-text">Matematik doğrulaması harici servis, anahtar veya ücret gerektirmez.</div></div></div>
    <div class="row gx-3 mb-4"><div class="col-md-6"><label class="small mb-1">Site Key</label><input class="form-control" type="text" name="captcha_site_key" value="{{ $settings['captcha_site_key'] ?? '' }}"></div><div class="col-md-6"><label class="small mb-1">Secret Key</label><input class="form-control" type="password" name="captcha_secret_key" value="{{ $settings['captcha_secret_key'] ?? '' }}"></div></div>
@endsection
