@extends('layouts.frontend.app')
@section('title', 'Yazılar')
@section('meta_description', 'Akademi Çevre haberleri, duyuruları ve sürdürülebilirlik alanındaki blog yazıları.')
@section('content')
@include('frontend.blog.partials.styles')
<div class="blog-page">
    <div class="blog-hero"><p class="blog-eyebrow">Akademi Çevre · Haberler ve Blog</p><h1>Yazılar</h1><p>Akademi Çevre’den haberleri, proje gelişmelerini ve sürdürülebilirlik alanındaki içerikleri takip edin.</p></div>
    @if($categories->isNotEmpty())<ul class="blog-category-nav"><li><a class="is-active" href="{{ route('blog.index') }}">Tüm yazılar</a></li>@foreach($categories as $category)<li><a href="{{ route('blog.category', $category->slug) }}">{{ $category->name }} <span>({{ $category->posts_count }})</span></a></li>@endforeach</ul>@endif
    @if($posts->count())<div class="blog-grid">
        @foreach($posts as $post)
            @php $cardExcerpt = $post->excerpt ?: \Illuminate\Support\Str::limit(trim(strip_tags($post->content)), 170); @endphp
            <article class="blog-card">
                <a class="blog-card-image" href="{{ route('blog.show', $post->slug) }}" aria-label="{{ $post->title }}">
                    @if($post->featured_image)<img src="{{ asset($post->featured_image) }}" alt="{{ $post->title }}" loading="lazy">@else<div class="blog-card-placeholder"><i class="fas fa-leaf"></i></div>@endif
                </a>
                <div class="blog-card-body">
                    <div class="blog-meta"><time datetime="{{ optional($post->published_at)->toIso8601String() }}">{{ optional($post->published_at)->format('d.m.Y') ?: $post->created_at->format('d.m.Y') }}</time><div class="blog-tags">@foreach($post->categories->take(2) as $category)<a href="{{ route('blog.category', $category->slug) }}">{{ $category->name }}</a>@endforeach</div></div>
                    <h2><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h2>
                    <p class="blog-card-excerpt">{{ $cardExcerpt }}</p>
                    <a class="blog-read-more" href="{{ route('blog.show', $post->slug) }}">Yazıyı oku <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>
        @endforeach
    </div><div class="blog-pagination">{{ $posts->links('vendor.pagination.blog-bootstrap') }}</div>
    @else<div class="blog-empty"><i class="far fa-newspaper fa-2x mb-3"></i><div class="fw-bold">Henüz yayınlanmış yazı yok.</div><div>Yeni içerikler yayınlandığında burada görünecek.</div></div>@endif
</div>
@endsection
