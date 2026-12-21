@extends('layouts.backend.admin')
@section('title', 'Yazılar')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800"><i class="fas fa-newspaper text-primary me-2"></i>Yazılar</h1>
        <div class="small text-muted">Haber ve blog içeriklerinizi buradan yönetin.</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('post-categories.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-folder-tree me-1"></i>Kategoriler</a>
        <a href="{{ route('posts.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Yeni Yazı</a>
    </div>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('posts.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5"><label for="post-search" class="form-label small fw-bold">Ara</label><input id="post-search" type="search" name="q" class="form-control" value="{{ request('q') }}" placeholder="Başlık veya özet"></div>
            <div class="col-md-3"><label class="form-label small fw-bold">Kategori</label><select class="form-select" name="category_id"><option value="">Tüm kategoriler</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string)request('category_id') === (string)$category->id)>{{ $category->name }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label small fw-bold">Durum</label><select class="form-select" name="status"><option value="">Tümü</option><option value="published" @selected(request('status')==='published')>Yayında</option><option value="draft" @selected(request('status')==='draft')>Taslak</option></select></div>
            <div class="col-md-2 d-flex gap-2"><button class="btn btn-dark flex-fill" type="submit"><i class="fas fa-search me-1"></i>Filtrele</button><a class="btn btn-light" href="{{ route('posts.index') }}" title="Temizle"><i class="fas fa-rotate-left"></i></a></div>
        </form>
    </div>
</div>
<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th class="ps-4">Yazı</th><th>Kategoriler</th><th>Durum</th><th>Yayın tarihi</th><th class="text-end pe-4">İşlemler</th></tr></thead>
            <tbody>
            @forelse($posts as $post)
                <tr>
                    <td class="ps-4" style="min-width:260px">
                        <div class="d-flex align-items-center gap-3">
                            @if($post->featured_image)<img src="{{ asset($post->featured_image) }}" alt="" style="width:58px;height:46px;object-fit:cover;border-radius:7px">@else<div class="bg-light rounded d-flex justify-content-center align-items-center text-muted" style="width:58px;height:46px"><i class="fas fa-image"></i></div>@endif
                            <div><strong>{{ $post->title }}</strong><div class="small text-muted">/yazilar/{{ $post->slug }}</div></div>
                        </div>
                    </td>
                    <td>@forelse($post->categories->take(3) as $category)<span class="badge bg-light text-dark border me-1">{{ $category->name }}</span>@empty<span class="small text-muted">Kategorisiz</span>@endforelse</td>
                    <td>@if($post->status==='published' && (!$post->published_at || $post->published_at->lte(now())))<span class="badge bg-success">Yayında</span>@elseif($post->status==='published')<span class="badge bg-info text-dark">Zamanlandı</span>@else<span class="badge bg-warning text-dark">Taslak</span>@endif</td>
                    <td class="small">{{ $post->published_at ? $post->published_at->format('d.m.Y H:i') : $post->created_at->format('d.m.Y H:i') }}</td>
                    <td class="text-end pe-4 text-nowrap">
                        @if($post->status==='published' && (!$post->published_at || $post->published_at->lte(now())))<a href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener" class="btn btn-sm btn-light" title="Ön yüzde görüntüle"><i class="fas fa-arrow-up-right-from-square text-secondary"></i></a>@endif
                        <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-light" title="Düzenle"><i class="fas fa-pen text-primary"></i></a>
                        <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline" onsubmit="return confirm('Bu yazıyı silmek istediğinizden emin misiniz?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light" title="Sil"><i class="fas fa-trash text-danger"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-5 text-muted"><i class="fas fa-newspaper fa-2x d-block mb-2"></i>Henüz yazı eklenmemiş.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($posts->hasPages())<div class="card-footer bg-white">{{ $posts->links('vendor.pagination.blog-bootstrap') }}</div>@endif
</div>
@endsection
