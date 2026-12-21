@extends('layouts.frontend.app')
@php
    $postDescription = $post->meta_description ?: ($post->excerpt ?: \Illuminate\Support\Str::limit(trim(strip_tags($post->content)), 160));
    $displayDate = $post->published_at ?: $post->created_at;
@endphp
@section('title', $post->meta_title ?: $post->title)
@section('meta_description', $postDescription)
@section('content')
@include('frontend.blog.partials.styles')
<div class="blog-page">
    <article class="blog-article">
        <nav class="blog-breadcrumb" aria-label="İçerik konumu"><a href="{{ route('blog.index') }}">Yazılar</a><span>/</span>@if($post->categories->isNotEmpty())<a href="{{ route('blog.category', $post->categories->first()->slug) }}">{{ $post->categories->first()->name }}</a><span>/</span>@endif<span>{{ $post->title }}</span></nav>
        <header class="blog-article-header">
            <div class="blog-meta"><time datetime="{{ $displayDate->toIso8601String() }}">{{ $displayDate->format('d.m.Y') }}</time><div class="blog-tags">@foreach($post->categories as $category)<a href="{{ route('blog.category', $category->slug) }}">{{ $category->name }}</a>@endforeach</div></div>
            <h1>{{ $post->title }}</h1>
            @if($post->excerpt)<p class="blog-article-excerpt">{{ $post->excerpt }}</p>@endif
        </header>
        @if($post->featured_image)<img class="blog-cover" src="{{ asset($post->featured_image) }}" alt="{{ $post->title }}" fetchpriority="high">@endif
        @include('frontend.blog.partials.content', ['post' => $post])
        <hr class="blog-share-line">
        <a class="blog-read-more" href="{{ route('blog.index') }}"><i class="fas fa-arrow-left"></i> Tüm yazılara dön</a>
    </article>
    @if($relatedPosts->isNotEmpty())<section class="blog-related"><h2>İlgili yazılar</h2><div class="blog-grid">
        @foreach($relatedPosts as $related)
            @php $relatedExcerpt = $related->excerpt ?: \Illuminate\Support\Str::limit(trim(strip_tags($related->content)), 140); @endphp
            <article class="blog-card"><a class="blog-card-image" href="{{ route('blog.show', $related->slug) }}">@if($related->featured_image)<img src="{{ asset($related->featured_image) }}" alt="{{ $related->title }}" loading="lazy">@else<div class="blog-card-placeholder"><i class="fas fa-leaf"></i></div>@endif</a><div class="blog-card-body"><div class="blog-meta"><time>{{ optional($related->published_at)->format('d.m.Y') ?: $related->created_at->format('d.m.Y') }}</time></div><h2><a href="{{ route('blog.show', $related->slug) }}">{{ $related->title }}</a></h2><p class="blog-card-excerpt">{{ $relatedExcerpt }}</p></div></article>
        @endforeach
    </div></section>@endif
</div>
@endsection
