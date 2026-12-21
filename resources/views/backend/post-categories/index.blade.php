@extends('layouts.backend.admin')
@section('title', 'Yazı Kategorileri')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div><h1 class="h3 mb-1 text-gray-800"><i class="fas fa-folder-tree text-warning me-2"></i>Yazı Kategorileri</h1><div class="small text-muted">Kategori arşivleri yayınlanan yazılardan otomatik oluşur.</div></div>
    <div class="d-flex gap-2"><a href="{{ route('posts.index') }}" class="btn btn-light btn-sm"><i class="fas fa-arrow-left me-1"></i>Yazılar</a><a href="{{ route('post-categories.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Yeni Kategori</a></div>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card shadow-sm border-0 mb-4"><div class="card-body"><form method="GET" action="{{ route('post-categories.index') }}" class="d-flex gap-2"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Kategori ara"><button class="btn btn-dark" type="submit"><i class="fas fa-search me-1"></i>Ara</button><a class="btn btn-light" href="{{ route('post-categories.index') }}">Temizle</a></form></div></div>
<div class="card shadow-sm border-0"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th class="ps-4">Kategori</th><th>Slug</th><th>Yazı sayısı</th><th class="text-end pe-4">İşlemler</th></tr></thead><tbody>
@forelse($categories as $category)
<tr><td class="ps-4"><strong>{{ $category->name }}</strong>@if($category->description)<div class="small text-muted">{{ \Illuminate\Support\Str::limit($category->description, 110) }}</div>@endif</td><td><span class="small">/yazilar/kategori/{{ $category->slug }}</span></td><td><span class="badge bg-light text-dark border">{{ $category->posts_count }}</span></td><td class="text-end pe-4"><a href="{{ route('blog.category', $category->slug) }}" class="btn btn-sm btn-light" target="_blank" rel="noopener" title="Ön yüzde görüntüle"><i class="fas fa-arrow-up-right-from-square"></i></a> <a href="{{ route('post-categories.edit', $category) }}" class="btn btn-sm btn-light" title="Düzenle"><i class="fas fa-pen text-primary"></i></a> <form class="d-inline" method="POST" action="{{ route('post-categories.destroy', $category) }}" onsubmit="return confirm('Kategori silinecek. Bu kategoriye bağlı yazılar korunacak. Devam edilsin mi?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light" title="Sil"><i class="fas fa-trash text-danger"></i></button></form></td></tr>
@empty<tr><td colspan="4" class="text-center py-5 text-muted">Henüz kategori oluşturulmamış.</td></tr>@endforelse
</tbody></table></div>@if($categories->hasPages())<div class="card-footer bg-white">{{ $categories->links('vendor.pagination.blog-bootstrap') }}</div>@endif</div>
@endsection
