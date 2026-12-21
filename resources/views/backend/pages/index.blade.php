@extends('layouts.backend.admin')
@section('title', 'Tüm Sayfalar')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Sayfalar</h1>
    <a href="{{ route('pages.create') }}" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Yeni Sayfa Ekle
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3">Başlık</th>
                        <th>Şablon</th>
                        <th>SEO Başlık</th>
                        <th>Durum</th>
                        <th>Tarih</th>
                        <th class="text-end px-4">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pages as $page)
                    <tr>
                        <td class="px-4 py-3">
                            <strong class="text-primary">{{ $page->title }}</strong>
                            <div class="small text-muted mt-1">/{{ $page->slug }}</div>
                        </td>
                        <td>
                            @if($page->template == 'contact')
                                <span class="badge bg-info text-dark"><i class="fas fa-envelope"></i> İletişim</span>
                            @else
                                <span class="badge bg-secondary">Standart Sayfa</span>
                            @endif
                        </td>
                        <td>
                            <div class="small text-dark">{{ $page->meta_title ?? '%title% %sep% %sitename%' }}</div>
                            <div class="small text-muted" style="max-width: 250px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                {{ $page->meta_description ?? '%excerpt%' }}
                            </div>
                        </td>
                        <td>
                            @if($page->status == 'published')
                                <span class="badge bg-success">Yayınlanmış</span>
                            @else
                                <span class="badge bg-warning text-dark">Taslak</span>
                            @endif
                        </td>
                        <td>
                            <div class="small">{{ $page->created_at->format('d.m.Y, H:i') }}</div>
                        </td>
                        <td class="text-end px-4">
                            <!-- Ön Yüzde Görüntüle -->
                            <a href="{{ url($page->slug) }}" target="_blank" class="btn btn-sm btn-light" title="Görüntüle">
                                <i class="fas fa-external-link-alt text-secondary"></i>
                            </a>
                            
                            <!-- Düzenle -->
                            <a href="{{ route('pages.edit', $page->id) }}" class="btn btn-sm btn-light" title="Düzenle">
                                <i class="fas fa-edit text-primary"></i>
                            </a>
                            
                            <!-- Sil -->
                            <form action="{{ route('pages.destroy', $page->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bu sayfayı silmek istediğinize emin misiniz?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-light" title="Sil">
                                    <i class="fas fa-trash text-danger"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Henüz hiç sayfa oluşturulmamış.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection