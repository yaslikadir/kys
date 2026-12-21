@extends('layouts.backend.admin')
@section('title', 'Form Yanıtları')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4"><div><h1 class="h3 mb-1 text-gray-800"><i class="fas fa-inbox text-primary me-2"></i>Form Yanıtları</h1><div class="small text-muted">Yeni kayıtları inceleyin, durum verin ve e-posta teslimini takip edin.</div></div><a href="{{ route('forms.index') }}" class="btn btn-outline-secondary btn-sm">Formları yönet</a></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
<div class="card border-0 shadow-sm mb-4"><div class="card-body"><form method="GET" action="{{ route('form-submissions.index') }}" class="row g-2 align-items-end">
<div class="col-md-5"><label class="form-label small fw-bold">Form</label><select name="form_id" class="form-select"><option value="">Tüm formlar</option>@foreach($forms as $form)<option value="{{ $form->id }}" @selected((string)request('form_id') === (string)$form->id)>{{ $form->name }} ({{ $form->submissions_count }})</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label small fw-bold">Durum</label><select name="status" class="form-select"><option value="">Tüm durumlar</option><option value="new" @selected(request('status')==='new')>Yeni</option><option value="in_progress" @selected(request('status')==='in_progress')>İnceleniyor</option><option value="closed" @selected(request('status')==='closed')>Kapatıldı</option></select></div>
<div class="col-md-2"><label class="form-label small fw-bold">Kayıt no</label><input type="search" name="q" class="form-control" value="{{ request('q') }}" placeholder="Örn. 125"></div>
<div class="col-md-2 d-flex gap-2"><button class="btn btn-dark flex-fill">Filtrele</button><a href="{{ route('form-submissions.index') }}" class="btn btn-light" title="Temizle"><i class="fas fa-rotate-left"></i></a></div>
</form></div></div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th class="ps-4">Kayıt</th><th>Form</th><th>Durum</th><th>Bildirim e-postası</th><th>Ek</th><th>Tarih</th><th class="text-end pe-4">İşlemler</th></tr></thead><tbody>
@forelse($submissions as $submission)
@php
    $emailField = collect($submission->form->fields ?? [])->firstWhere('type', 'email');
    $emailValue = $emailField ? data_get($submission->payload, $emailField['name']) : null;
    $statusLabels = ['new'=>['Yeni','primary'],'in_progress'=>['İnceleniyor','warning'],'closed'=>['Kapatıldı','secondary']];
    [$statusLabel,$statusColor] = $statusLabels[$submission->status] ?? ['Yeni','primary'];
    $mailLabels = ['sent'=>['Gönderildi','success'],'failed'=>['Başarısız','danger'],'not_configured'=>['Alıcı yok','warning'],'sending'=>['Gönderiliyor','info'],'pending'=>['Bekliyor','secondary']];
    [$mailLabel,$mailColor] = $mailLabels[$submission->notification_status] ?? [$submission->notification_status,'secondary'];
@endphp
<tr><td class="ps-4"><a href="{{ route('form-submissions.show',$submission) }}" class="fw-semibold text-decoration-none">#{{ $submission->id }}</a>@if($emailValue)<div class="small text-muted">{{ $emailValue }}</div>@endif</td><td>{{ $submission->form->name ?? 'Silinmiş form' }}</td><td><span class="badge bg-{{ $statusColor }} @if($statusColor==='warning') text-dark @endif">{{ $statusLabel }}</span></td><td><span class="badge bg-{{ $mailColor }} @if($mailColor==='warning') text-dark @endif">{{ $mailLabel }}</span>@if($submission->notification_sent_at)<div class="small text-muted">{{ $submission->notification_sent_at->format('d.m.Y H:i') }}</div>@endif</td><td>@if($submission->attachments)<span class="badge bg-light text-dark border">{{ count($submission->attachments) }} dosya</span>@else<span class="text-muted">—</span>@endif</td><td class="small">{{ $submission->created_at->format('d.m.Y H:i') }}</td><td class="text-end pe-4"><a href="{{ route('form-submissions.show',$submission) }}" class="btn btn-sm btn-outline-primary">Aç</a></td></tr>
@empty<tr><td colspan="7" class="text-center py-5 text-muted">Bu filtrelerde henüz form yanıtı yok.</td></tr>@endforelse
</tbody></table></div>@if($submissions->hasPages())<div class="card-footer bg-white">{{ $submissions->links('vendor.pagination.blog-bootstrap') }}</div>@endif</div>
@endsection
