@extends('layouts.backend.admin')
@section('title', 'Formlar')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div><h1 class="h3 mb-1 text-gray-800"><i class="fas fa-list-check text-primary me-2"></i>Formlar</h1><div class="small text-muted">Formları oluşturun, alanlarını düzenleyin ve gelen yanıtları takip edin.</div></div>
    <a href="{{ route('forms.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Yeni Form</a>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
<div class="card shadow-sm border-0"><div class="table-responsive">
<table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th class="ps-4">Form</th><th>Adres</th><th>Bildirim alıcıları</th><th>Yanıtlar</th><th>Durum</th><th class="text-end pe-4">İşlemler</th></tr></thead><tbody>
@forelse($forms as $form)
@php $previewUrl = in_array($form->slug, ['iletisim','musteri-sikayeti-bildirim-formu','anket'], true) ? url('/'.$form->slug) : route('public.forms.show', $form->slug); @endphp
<tr>
    <td class="ps-4"><strong>{{ $form->name }}</strong><div class="small text-muted">{{ $form->fields ? count($form->fields) : 0 }} alan</div></td>
    <td><code>/{{ $form->slug }}</code></td>
    <td class="small">{{ implode(', ', $form->notification_emails ?? []) ?: 'Alıcı tanımlanmamış' }}</td>
    <td><a href="{{ route('forms.submissions', $form) }}" class="badge bg-primary text-decoration-none">{{ $form->submissions_count }} yanıtı görüntüle</a></td>
    <td>@if($form->is_active)<span class="badge bg-success">Yayında</span>@else<span class="badge bg-secondary">Pasif</span>@endif</td>
    <td class="text-end pe-4 text-nowrap"><a href="{{ $previewUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-light" title="Ön yüzde aç"><i class="fas fa-arrow-up-right-from-square"></i></a> <a href="{{ route('forms.edit', $form) }}" class="btn btn-sm btn-light" title="Düzenle"><i class="fas fa-pen text-primary"></i></a>
        <form action="{{ route('forms.destroy', $form) }}" method="POST" class="d-inline" onsubmit="return confirm('Formu silmek istiyor musunuz? Yanıtı bulunan formlar silinemez.')">@csrf @method('DELETE')<button class="btn btn-sm btn-light" title="Sil"><i class="fas fa-trash text-danger"></i></button></form>
    </td>
</tr>
@empty
<tr><td colspan="6" class="text-center py-5 text-muted">Henüz form yok. Yeni form oluşturarak başlayabilirsiniz.</td></tr>
@endforelse
</tbody></table></div>@if($forms->hasPages())<div class="card-footer bg-white">{{ $forms->links('vendor.pagination.blog-bootstrap') }}</div>@endif</div>
@endsection
