@extends('layouts.frontend.app')
@section('title', $category->meta_title ?: ($category->name.' | Yazılar'))
@section('meta_description', $category->meta_description ?: ($category->description ?: ('Akademi Çevre - '.$category->name.' kategorisindeki yazılar.')))
@section('content')
@include('frontend.blog.partials.styles')
<div class="blog-page">
    <div class="blog-hero"><p class="blog-eyebrow"><a href="{{ route('blog.index') }}" style="color:inherit;text-decoration:none">Yazılar</a> / Kategori</p><h1>{{ $category->name }}</h1>@if($category->description)<p>{{ $category->description }}</p>@else<p>Bu kategorideki haber ve blog yazıları.</p>@endif</div>
    @if($categories->isNotEmpty())<ul class="blog-category-nav"><li><a href="{{ route('blog.index') }}">Tüm yazılar</a></li>@foreach($categories as $item)<li><a class="{{ $item->id === $category->id ? 'is-active' : '' }}" href="{{ route('blog.category', $item->slug) }}">{{ $item->name }} <span>({{ $item->posts_count }})</span></a></li>@endforeach</ul>@endif
    @if($posts->count())<div class="blog-grid">
        @foreach($posts as $post)
            @php $cardExcerpt = $post->excerpt ?: \Illuminate\Support\Str::limit(trim(strip_tags($post->content)), 170); @endphp
            <article class="blog-card"><a class="blog-card-image" href="{{ route('blog.show', $post->slug) }}" aria-label="{{ $post->title }}">@if($post->featured_image)<img src="{{ asset($post->featured_image) }}" alt="{{ $post->title }}" loading="lazy">@else<div class="blog-card-placeholder"><i class="fas fa-leaf"></i></div>@endif</a>
                <div class="blog-card-body"><div class="blog-meta"><time datetime="{{ optional($post->published_at)->toIso8601String() }}">{{ optional($post->published_at)->format('d.m.Y') ?: $post->created_at->format('d.m.Y') }}</time><div class="blog-tags">@foreach($post->categories->take(2) as $item)<a href="{{ route('blog.category', $item->slug) }}">{{ $item->name }}</a>@endforeach</div></div><h2><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h2><p class="blog-card-excerpt">{{ $cardExcerpt }}</p><a class="blog-read-more" href="{{ route('blog.show', $post->slug) }}">Yazıyı oku <i class="fas fa-arrow-right"></i></a></div>
            </article>
        @endforeach
    </div><div class="blog-pagination">{{ $posts->links('vendor.pagination.blog-bootstrap') }}</div>
    @else<div class="blog-empty"><i class="far fa-newspaper fa-2x mb-3"></i><div class="fw-bold">Bu kategoride henüz yayınlanmış yazı yok.</div></div>@endif
</div>
@endsection
