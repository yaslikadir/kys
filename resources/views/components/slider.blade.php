@props(['slider'])
@if($slider && $slider->is_active)
@php($settings = array_replace(\App\Models\Slider::defaultSettings(), $slider->settings ?? []))
<div class="laravel-slider {{ $settings['fullWidth'] ? 'slider-full-width' : '' }}" data-slider data-delay="{{ (int) $settings['delay'] }}" data-speed="{{ (int) $settings['animationSpeed'] }}" data-autoplay="{{ filter_var($settings['autoPlay'], FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false' }}" data-hover-pause="{{ filter_var($settings['hoverPause'], FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false' }}" tabindex="{{ $settings['keyboard'] ? '0' : '-1' }}" aria-roledescription="carousel" aria-label="{{ $slider->name }}">
    <div class="slider-track" aria-live="{{ $settings['ariaLive'] ? 'polite' : 'off' }}">
    @foreach($slider->slides->where('is_active', true) as $slide)
        <article class="slider-slide {{ $loop->first ? 'is-active' : '' }}" data-slide aria-roledescription="slide" aria-label="{{ $loop->iteration }} / {{ $slider->slides->count() }}">
            @if($slide->link_url)<a href="{{ $slide->link_url }}">@endif
            <img src="{{ Storage::disk('public')->url($slide->image_path) }}" alt="{{ $slide->alt_text ?: $slide->title ?: $slider->name }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
            @if($slide->caption || $slide->title)<div class="slider-caption">@if($slide->title)<strong>{{ $slide->title }}</strong>@endif @if($slide->caption)<span>{{ $slide->caption }}</span>@endif</div>@endif
            @if($slide->link_url)</a>@endif
        </article>
    @endforeach
    </div>
    @if($settings['navigation'] && $slider->slides->count() > 1)
    <button type="button" class="slider-prev" data-prev aria-label="{{ $settings['prevText'] }}">‹</button><button type="button" class="slider-next" data-next aria-label="{{ $settings['nextText'] }}">›</button>
    <div class="slider-dots" role="tablist">@foreach($slider->slides as $slide)<button type="button" role="tab" data-dot="{{ $loop->index }}" aria-label="Slide {{ $loop->iteration }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}"></button>@endforeach</div>
    @endif
</div>
@endif
@once
@push('styles')<link rel="stylesheet" href="{{ asset('css/slider.css') }}">@endpush
@push('scripts')<script src="{{ asset('js/slider.js') }}" defer></script>@endpush
@endonce
