@php
    $safeHtml = function ($html): string {
        if (!is_string($html) || $html === '') return '';
        $html = preg_replace('/<\s*(script|style|object|embed|form|base|meta|link)[^>]*>.*?<\s*\/\s*\1\s*>/is', '', $html);
        $html = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace('/\s+(href|src)\s*=\s*("|\')\s*javascript:[^"\']*("|\')/i', '', $html);
        return strip_tags($html, '<p><br><strong><b><em><i><u><s><ul><ol><li><blockquote><h2><h3><h4><h5><a><span><div><iframe><img><table><thead><tbody><tr><th><td>');
    };
    $safeHtmlBlock = function ($html) use ($safeHtml): string {
        if (!is_string($html) || $html === '') return '';

        preg_match_all('/<style\b[^>]*>(.*?)<\/\s*style\s*>/is', $html, $styleMatches);
        $styles = [];
        foreach ($styleMatches[1] ?? [] as $css) {
            $css = trim($css);
            if ($css === '' || preg_match('/@import\b|expression\s*\(|javascript\s*:|vbscript\s*:|(?:^|[^-a-z])behavior\s*:|-moz-binding/i', $css)) continue;
            $styles[] = $css;
        }
        $html = preg_replace('/<style\b[^>]*>.*?<\/\s*style\s*>/is', '', $html);

        $imports = [];
        preg_match_all('/<link\b[^>]*>/i', $html, $linkMatches);
        foreach ($linkMatches[0] ?? [] as $tag) {
            if (!preg_match('~\brel\s*=\s*["\']?([^"\'>\s]+)~i', $tag, $relMatch) || strtolower($relMatch[1]) !== 'stylesheet') continue;
            if (!preg_match('~\bhref\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+))~i', $tag, $hrefMatch)) continue;
            $href = html_entity_decode($hrefMatch[1] ?: ($hrefMatch[2] ?? ($hrefMatch[3] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $parts = parse_url($href);
            $host = strtolower($parts['host'] ?? '');
            if (strtolower($parts['scheme'] ?? '') !== 'https' || !in_array($host, ['fonts.googleapis.com', 'cdnjs.cloudflare.com'], true) || preg_match('~["\'()\\\\<>\x00-\x20]~', $href)) continue;
            $imports[] = '@import url("'.$href.'");';
        }
        $html = preg_replace('/<link\b[^>]*>/i', '', $html);

        $css = implode("\n", array_merge($imports, $styles));
        return ($css !== '' ? '<style>'.$css.'</style>' : '').$safeHtml($html);
    };
    $safeUrl = function ($value): string {
        $url = trim((string) $value);
        if ($url === '' || preg_match('/[\x00-\x20]/', $url)) return '';
        if (str_starts_with($url, '//')) return '';
        if (str_starts_with($url, '/')) return $url;
        if (str_starts_with($url, '#')) return $url;
        if (preg_match('/^(https?:|mailto:|tel:)/i', $url)) return $url;
        if (!preg_match('/^[a-z][a-z0-9+.-]*:/i', $url)) return $url;
        return '';
    };
    $sliderEmbedUrl = function (string $type, string $url, bool $autoplay, bool $muted, bool $controls, bool $loop): string {
        $url = trim($url);
        if ($url === '' || preg_match('/[\x00-\x20]/', $url)) return '';
        $parts = parse_url($url);
        if (!is_array($parts) || !in_array(strtolower($parts['scheme'] ?? ''), ['http','https'], true)) return '';
        $host = strtolower($parts['host'] ?? '');
        $path = trim($parts['path'] ?? '', '/');
        $id = '';
        if ($type === 'youtube') {
            if (in_array($host, ['youtu.be','www.youtu.be'], true)) {
                $id = explode('/', $path)[0] ?? '';
            } elseif (in_array($host, ['youtube.com','www.youtube.com','m.youtube.com','youtube-nocookie.com','www.youtube-nocookie.com'], true)) {
                parse_str($parts['query'] ?? '', $query);
                if (($query['v'] ?? '') !== '') $id = (string)$query['v'];
                elseif (preg_match('~^(?:embed|shorts|live)/([^/]+)~', $path, $match)) $id = $match[1];
            }
            if (!preg_match('/^[A-Za-z0-9_-]{6,20}$/', $id)) return '';
            $params = ['autoplay'=>$autoplay ? 1 : 0, 'mute'=>$muted ? 1 : 0, 'controls'=>$controls ? 1 : 0, 'playsinline'=>1, 'rel'=>0];
            if ($loop) { $params['loop']=1; $params['playlist']=$id; }
            return 'https://www.youtube-nocookie.com/embed/'.$id.'?'.http_build_query($params, '', '&', PHP_QUERY_RFC3986);
        }
        if ($type === 'vimeo') {
            if (!in_array($host, ['vimeo.com','www.vimeo.com','player.vimeo.com'], true)) return '';
            if (preg_match('~(?:video/)?(\d+)(?:/|$)~', $path, $match)) $id = $match[1];
            if ($id === '') return '';
            $params = ['autoplay'=>$autoplay ? 1 : 0, 'muted'=>$muted ? 1 : 0, 'controls'=>$controls ? 1 : 0, 'playsinline'=>1];
            if ($loop) $params['loop']=1;
            return 'https://player.vimeo.com/video/'.$id.'?'.http_build_query($params, '', '&', PHP_QUERY_RFC3986);
        }
        return '';
    };
    $renderVideo = function ($value, $title = 'Video', $ratio = '16by9') use ($safeUrl, $sliderEmbedUrl): string {
        $url = trim((string)$value);
        if ($url === '') return '';
        if (preg_match('~^(?:www\\.)?(?:youtube\\.com|youtu\\.be|youtube-nocookie\\.com|vimeo\\.com)/~i', $url)) $url = 'https://' . $url;
        $url = $safeUrl($url);
        if ($url === '') return '';
        $ratioClass = $ratio === '4by3' ? 'ratio-4x3' : 'ratio-16x9';
        $embedUrl = $sliderEmbedUrl('youtube', $url, false, false, true, false);
        if ($embedUrl === '') $embedUrl = $sliderEmbedUrl('vimeo', $url, false, false, true, false);
        if ($embedUrl !== '') {
            return '<div class="ratio '.$ratioClass.' content-video mb-4"><iframe src="'.e($embedUrl).'" title="'.e($title ?: 'Video').'" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div>';
        }
        $path = (string)(parse_url($url, PHP_URL_PATH) ?? '');
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mimeTypes = ['mp4'=>'video/mp4','m4v'=>'video/mp4','webm'=>'video/webm','mov'=>'video/quicktime','ogv'=>'video/ogg'];
        if (!isset($mimeTypes[$extension])) return '';
        return '<div class="ratio '.$ratioClass.' content-video mb-4"><video class="content-video-player" controls playsinline preload="metadata" title="'.e($title ?: 'Video').'"><source src="'.e($url).'" type="'.$mimeTypes[$extension].'">Tarayıcınız video oynatmayı desteklemiyor.</video></div>';
    };

    $textFromValue = function ($value) use (&$textFromValue) {
        if (is_array($value)) return collect($value)->map(fn($item) => $textFromValue($item))->implode(' ');
        return is_scalar($value) ? (string) $value : '';
    };
    $renderNestedBlocks = function ($items) use (&$renderNestedBlocks, $safeHtml, $safeUrl, $renderVideo): string {
        if (!is_array($items)) return '';
        $output = '';
        foreach (array_values($items) as $nested) {
            if (!is_array($nested)) continue;
            $type = $nested['type'] ?? 'text';
            $data = $nested['data'] ?? [];
            $data = is_array($data) ? $data : ['text' => $data];
            if ($type === 'heading') {
                $level = in_array($data['level'] ?? 'h3', ['h2','h3','h4','h5'], true) ? ($data['level'] ?? 'h3') : 'h3';
                $output .= '<'.$level.' class="mb-3">'.e($data['text'] ?? '').'</'.$level.'>';
            } elseif ($type === 'text') {
                $output .= '<div class="content-text mb-3">'.$safeHtml($data['text'] ?? '').'</div>';
            } elseif ($type === 'image' && !empty($data['url'])) {
                $imageUrl = $safeUrl($data['url']);
                if ($imageUrl === '') continue;
                $img = '<img src="'.e($imageUrl).'" alt="'.e($data['alt'] ?? '').'" class="img-fluid rounded mb-3" loading="lazy">';
                $nestedLink = $safeUrl($data['link'] ?? '');
                $output .= $nestedLink !== '' ? '<a href="'.e($nestedLink).'"'.(($data['target'] ?? '') === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : '').'>'.$img.'</a>' : $img;
            } elseif ($type === 'image_box' && !empty($data['url'])) {
                $imageUrl = $safeUrl($data['url']);
                if ($imageUrl === '') continue;
                $position = in_array($data['position'] ?? 'top', ['top','left','right'], true) ? ($data['position'] ?? 'top') : 'top';
                $boxLink = $safeUrl($data['link'] ?? '');
                $target = ($data['target'] ?? '') === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : '';
                $image = '<img src="'.e($imageUrl).'" alt="'.e($data['alt'] ?? ($data['title'] ?? '')).'" class="image-box-image" loading="lazy">';
                if ($boxLink !== '') $image = '<a href="'.e($boxLink).'"'.$target.'>'.$image.'</a>';
                $body = '<div class="image-box-body">'.(!empty($data['title']) ? '<h4 class="image-box-title">'.e($data['title']).'</h4>' : '').(!empty($data['subtitle']) ? '<div class="image-box-subtitle">'.$safeHtml($data['subtitle']).'</div>' : '').(!empty($data['link_text']) && $boxLink !== '' ? '<a class="image-box-link" href="'.e($boxLink).'"'.$target.'>'.e($data['link_text']).'</a>' : '').'</div>';
                $output .= '<div class="image-box image-box-'.$position.' mb-3">'.($position === 'right' ? $body.$image : $image.$body).'</div>';
            } elseif ($type === 'button') {
                $output .= '<a href="'.e($safeUrl($data['url'] ?? '#') ?: '#').'" class="btn btn-primary mb-3">'.e($data['text'] ?? 'Daha Fazla Bilgi').'</a>';
            } elseif ($type === 'video' && !empty($data['url'])) {
                $output .= $renderVideo($data['url'], $data['title'] ?? 'Video', $data['ratio'] ?? '16by9');
            }
        }
        return $output;
    };
@endphp

@foreach($blocks as $block)
    @php
        if (!is_array($block)) continue;
        $type = $block['type'] ?? 'text';
        $data = $block['data'] ?? [];
        $data = is_array($data) ? $data : ['text' => $data];
    @endphp
    @switch($type)
        @case('heading')
            @php
                $level = in_array($data['level'] ?? 'h2', ['h2','h3','h4','h5'], true) ? ($data['level'] ?? 'h2') : 'h2';
                $align = in_array($data['align'] ?? 'left', ['left','center','right'], true) ? ($data['align'] ?? 'left') : 'left';
                $color = preg_match('/^#[0-9a-fA-F]{3,8}$/', $data['color'] ?? '') ? $data['color'] : null;
            @endphp
            <{{ $level }} class="content-heading text-{{ $align }} mb-4" @if($color) style="color:{{ $color }}" @endif>{{ $data['text'] ?? '' }}</{{ $level }}>
            @break
        @case('text')
            <div class="content-text mb-4">{!! $safeHtml($data['text'] ?? '') !!}</div>
            @break
        @case('image')
            @php
                $imageUrl = $safeUrl($data['url'] ?? '');
                $imageLink = $safeUrl($data['link'] ?? '');
                $width = in_array((string)($data['width'] ?? '100'), ['100','75','50','auto'], true) ? (string)$data['width'] : '100';
                $imageBackgroundMode = ($data['background_mode'] ?? 'transparent') === 'custom' ? 'custom' : 'transparent';
                $imageBackgroundColor = preg_match('/^#[0-9a-fA-F]{6}$/', $data['background_color'] ?? '') ? $data['background_color'] : '#f8f9fa';
                $imageCardPadding = min(max((int)($data['card_padding'] ?? 16), 0), 64);
            @endphp
            @if($imageUrl)
                <figure class="content-image mb-4" @if($imageBackgroundMode === 'custom') style="background-color:{{ $imageBackgroundColor }};padding:{{ $imageCardPadding }}px;border-radius:12px" @endif>
                    @if($imageLink)<a href="{{ $imageLink }}" @if(($data['target'] ?? '') === '_blank') target="_blank" rel="noopener noreferrer" @endif>@endif
                    <img src="{{ $imageUrl }}" alt="{{ $data['alt'] ?? '' }}" loading="lazy" style="{{ $width === 'auto' ? 'width:auto;max-width:100%;' : 'width:'.$width.'%;' }}">
                    @if($imageLink)</a>@endif
                </figure>
            @endif
            @break
        @case('button')
            @php $style = in_array($data['style'] ?? 'primary', ['primary','success','dark','outline'], true) ? ($data['style'] ?? 'primary') : 'primary'; $class = $style === 'outline' ? 'btn-outline-primary' : 'btn-'.$style; @endphp
            <div class="content-button mb-4"><a href="{{ $safeUrl($data['url'] ?? '#') ?: '#' }}" class="btn {{ $class }} px-4 py-2">{{ $data['text'] ?? 'Daha Fazla Bilgi' }}</a></div>
            @break
        @case('two_column')
        @case('three_column')
        @case('four_column')
            @php $columnCount = $type === 'two_column' ? 2 : ($type === 'three_column' ? 3 : 4); $columns = $data['columns'] ?? []; @endphp
            <div class="row g-4 content-columns mb-4">
                @if(is_array($columns) && count($columns))
                    @foreach(array_values($columns) as $column)
                        @php
                            $columnWidth = min(max((float)($column['width'] ?? (100 / $columnCount)), 1), 100);
                            $columnBackground = preg_match('/^#[0-9a-fA-F]{6}$/', $column['background_color'] ?? '') ? $column['background_color'] : '#f8f9fa';
                        @endphp
                        <div class="column-flex" style="flex:0 0 {{ $columnWidth }}%;max-width:{{ $columnWidth }}%"><div class="column-content" style="background-color:{{ $columnBackground }}">{!! $renderNestedBlocks($column['blocks'] ?? []) !!}</div></div>
                    @endforeach
                @else
                    @php $legacyNames = $type === 'two_column' ? ['left','right'] : ($type === 'three_column' ? ['one','two','three'] : []); @endphp
                    @foreach($legacyNames as $legacyName)
                        <div class="col-md-{{ 12 / $columnCount }}"><div class="column-content">{!! nl2br(e($data[$legacyName] ?? '')) !!}</div></div>
                    @endforeach
                @endif
            </div>
            @break
        @case('hero')
            @php $heroBackground = $safeUrl($data['background'] ?? ''); @endphp
            <section class="content-hero mb-5" @if($heroBackground) style="background-image:linear-gradient(rgba(0,0,0,.45),rgba(0,0,0,.45)),url('{{ e($heroBackground) }}')" @endif><div class="content-hero-inner">@if(!empty($data['title']))<h2>{{ $data['title'] }}</h2>@endif @if(!empty($data['text']))<div class="hero-description">{!! $safeHtml($data['text']) !!}</div>@endif</div></section>
            @break
        @case('features')
            <section class="content-features mb-5">@if(!empty($data['title']))<h3 class="mb-3">{{ $data['title'] }}</h3>@endif @if(!empty($data['items']))<ul class="feature-list">@foreach(preg_split('/\r\n|\r|\n/', $data['items']) as $item)@if(trim($item))<li><i class="fas fa-check-circle text-success me-2"></i>{{ trim($item) }}</li>@endif @endforeach</ul>@endif</section>
            @break
        @case('video')
            {!! $renderVideo($data['url'] ?? '', $data['title'] ?? 'Video', $data['ratio'] ?? '16by9') !!}
            @break
        @case('quote')
            <blockquote class="content-quote mb-4"><div>{!! $safeHtml($data['text'] ?? '') !!}</div>@if(!empty($data['author']))<footer>— {{ $data['author'] }}</footer>@endif</blockquote>
            @break
        @case('divider')
            @php $style = in_array($data['style'] ?? 'solid', ['solid','dashed','dotted'], true) ? ($data['style'] ?? 'solid') : 'solid'; $color = preg_match('/^#[0-9a-fA-F]{3,8}$/', $data['color'] ?? '') ? $data['color'] : '#dddddd'; @endphp
            <hr class="content-divider mb-4" style="border-top-style:{{ $style }};border-color:{{ $color }}">
            @break
        @case('spacer')
            @php $height = min(max((int)($data['height'] ?? 40), 1), 500); @endphp<div aria-hidden="true" style="height:{{ $height }}px"></div>
            @break
        @case('html')
            @php $html = is_string($block['data'] ?? null) ? $block['data'] : ($data['html'] ?? ($data['text'] ?? '')); @endphp<div class="content-html mb-4">{!! $safeHtmlBlock($html) !!}</div>
            @break
        @case('image_five')
            @php
                $imageItems = is_array($data['items'] ?? null) ? array_values($data['items']) : [];
                $imageItemsLayout = ($data['items_layout'] ?? 'grid') === 'row' ? 'row' : 'grid';
                $backgrounds = ['light'=>['#f8f9fa','#212529'],'white'=>['#ffffff','#212529'],'blue'=>['#eaf2ff','#12345a'],'purple'=>['#f1e8ff','#34204c'],'green'=>['#e7f8ee','#173d28'],'sunset'=>['linear-gradient(135deg,#fff1e6,#ffe0ec)','#43243b'],'ocean'=>['linear-gradient(135deg,#dff6ff,#e4e8ff)','#163b55']];
                $backgroundKey = $data['card_background'] ?? 'light';
                $backgroundColor = $backgroundKey === 'custom' && preg_match('/^#[0-9a-fA-F]{6}$/', $data['background_color'] ?? '') ? $data['background_color'] : (($backgrounds[$backgroundKey] ?? $backgrounds['light'])[0]);
                $foregroundColor = $backgroundKey === 'custom' ? '#212529' : (($backgrounds[$backgroundKey] ?? $backgrounds['light'])[1]);
            @endphp
            <section class="image-five-section mb-5">
                @if(!empty($data['title']))<h3 class="h4 mb-3">{{ $data['title'] }}</h3>@endif
                <div class="image-five-grid{{ $imageItemsLayout === 'row' ? ' is-horizontal' : '' }}" @if($imageItemsLayout === 'row') role="region" aria-label="Görsel kartları, yatay kaydırılabilir" tabindex="0" @endif>
                    @foreach($imageItems as $item)
                        @if(is_array($item) && $safeUrl($item['image'] ?? ''))
                            @php $imageSrc = $safeUrl($item['image'] ?? ''); $link = $safeUrl($item['link'] ?? ''); $target = ($item['target'] ?? '') === '_blank' ? '_blank' : '_self'; @endphp
                            <div class="image-five-card" style="background:{{ $backgroundColor }};color:{{ $foregroundColor }}">
                                @if($link)<a href="{{ $link }}" @if($target === '_blank') target="_blank" rel="noopener noreferrer" @endif class="image-five-card-link">@endif
                                <img src="{{ $imageSrc }}" alt="{{ $item['alt'] ?? '' }}" loading="lazy">
                                @if(!empty($item['caption']))<div class="image-five-caption">{{ $item['caption'] }}</div>@endif
                                @if($link)</a>@endif
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
            @break
        @case('icon_list')
            @php
                $iconItems = is_array($data['items'] ?? null) ? array_values($data['items']) : [];
                $iconLayout = in_array($data['layout'] ?? 'grid', ['grid','inline','list'], true) ? ($data['layout'] ?? 'grid') : 'grid';
                $iconColor = preg_match('/^#[0-9a-fA-F]{3,8}$/', $data['icon_color'] ?? '') ? $data['icon_color'] : '#0d6efd';
            @endphp
            <section class="icon-list-section icon-list-{{ $iconLayout }} mb-5">
                @if(!empty($data['title']))<h3 class="h4 mb-3">{{ $data['title'] }}</h3>@endif
                <ul class="icon-list-items">
                    @foreach($iconItems as $item)
                        @if(is_array($item) && (!empty($item['label']) || !empty($item['link'])))
                            @php $icon = preg_replace('/[^a-zA-Z0-9_ -]/', '', (string)($item['icon'] ?? 'fas fa-star')); $link = $safeUrl($item['link'] ?? ''); @endphp
                            <li class="icon-list-item">
                                @if($link)<a href="{{ $link }}" @if(($item['target'] ?? '') === '_blank') target="_blank" rel="noopener noreferrer" @endif>@endif
                                <i class="{{ $icon ?: 'fas fa-star' }}" style="color:{{ $iconColor }}" aria-hidden="true"></i><span>{{ $item['label'] ?? '' }}</span>
                                @if($link)</a>@endif
                            </li>
                        @endif
                    @endforeach
                </ul>
            </section>
            @break
        @case('logo_carousel')
            @php
                $logos = is_array($data['items'] ?? null) ? array_values($data['items']) : [];
                $logos = array_values(array_filter($logos, fn($item) => is_array($item) && $safeUrl($item['image'] ?? '') !== ''));
                $logoSpeed = min(max((int)($data['speed'] ?? 24), 8), 120);
                $logoDesktop = min(max((int)($data['items_desktop'] ?? 5), 2), 8);
                $logoTablet = min(max((int)($data['items_tablet'] ?? 3), 2), 6);
                $logoMobile = min(max((int)($data['items_mobile'] ?? 2), 1), 4);
                $logoGap = min(max((int)($data['gap'] ?? 32), 0), 80);
                $logoHeight = min(max((int)($data['logo_height'] ?? 72), 32), 180);
                $logoBg = preg_match('/^#[0-9a-fA-F]{3,8}$/', $data['background_color'] ?? '') ? $data['background_color'] : 'transparent';
                $logoAutoplay = ($data['autoplay'] ?? 'yes') === 'yes';
            @endphp
            @if(count($logos))
                <section class="logo-carousel mb-5" data-logo-carousel data-autoplay="{{ $logoAutoplay ? '1' : '0' }}" data-speed="{{ $logoSpeed }}" data-desktop="{{ $logoDesktop }}" data-tablet="{{ $logoTablet }}" data-mobile="{{ $logoMobile }}" data-gap="{{ $logoGap }}" data-logo-height="{{ $logoHeight }}" style="background-color:{{ $logoBg }}">
                    @if(!empty($data['title']))<h3 class="h4 mb-3">{{ $data['title'] }}</h3>@endif
                    <div class="logo-carousel-viewport" role="region" aria-label="{{ $data['title'] ?? 'Logo carousel' }}">
                        <div class="logo-carousel-track">
                            @foreach($logos as $logo)
                                @php $link = $safeUrl($logo['link'] ?? ''); @endphp
                                <div class="logo-carousel-slide"><div class="logo-carousel-logo">@if($link)<a href="{{ $link }}" @if(($logo['target'] ?? '') === '_blank') target="_blank" rel="noopener noreferrer" @endif>@endif<img src="{{ $safeUrl($logo['image'] ?? '') }}" alt="{{ $logo['alt'] ?? ($logo['name'] ?? '') }}" loading="lazy">@if($link)</a>@endif</div></div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif
            @break
        @case('slider')
            @php
                $sliderItems = is_array($data['slides'] ?? null) ? array_values($data['slides']) : [];
                $sliderItems = array_values(array_filter($sliderItems, function ($slide) use ($safeUrl, $sliderEmbedUrl) {
                    if (!is_array($slide)) return false;
                    $type = $slide['type'] ?? 'image';
                    if (!in_array($type, ['image','local_video','youtube','vimeo'], true)) return false;
                    $source = trim((string)($slide['source'] ?? ''));
                    if ($source === '') return false;
                    if ($type === 'youtube' || $type === 'vimeo') return $sliderEmbedUrl($type, $source, false, true, true, false) !== '';
                    return $safeUrl($source) !== '';
                }));
                $sliderTitle = trim((string)($data['title'] ?? ''));
                $sliderStartAt = min(max((int)($data['start_at'] ?? 1), 1), max(1, count($sliderItems))) - 1;
                $sliderMode = ($data['mode'] ?? 'slider') === 'carousel' ? 'carousel' : 'slider';
                $sliderAnimation = in_array($data['animation'] ?? 'slide', ['slide','fade'], true) ? ($data['animation'] ?? 'slide') : 'slide';
                $sliderDirection = ($data['direction'] ?? 'horizontal') === 'vertical' ? 'vertical' : 'horizontal';
                $sliderFit = in_array($data['image_fit'] ?? 'cover', ['cover','contain','fill'], true) ? ($data['image_fit'] ?? 'cover') : 'cover';
                $sliderWidthMode = ($data['width_mode'] ?? 'full') === 'boxed' ? 'boxed' : 'full';
                $sliderMaxWidth = min(max((int)($data['max_width'] ?? 1200), 320), 2400);
                $sliderHeightDesktop = min(max((int)($data['height_desktop'] ?? 500), 120), 1200);
                $sliderHeightTablet = min(max((int)($data['height_tablet'] ?? 360), 120), 900);
                $sliderHeightMobile = min(max((int)($data['height_mobile'] ?? 250), 120), 700);
                $sliderSpeed = min(max((int)($data['animation_speed'] ?? 600), 100), 3000);
                $sliderInterval = min(max((int)($data['interval'] ?? 7000), 1000), 60000);
                $sliderPerDesktop = min(max((int)($data['per_view_desktop'] ?? 3), 1), 6);
                $sliderPerTablet = min(max((int)($data['per_view_tablet'] ?? 2), 1), 4);
                $sliderPerMobile = min(max((int)($data['per_view_mobile'] ?? 1), 1), 2);
                $sliderGap = min(max((int)($data['item_gap'] ?? 12), 0), 60);
                $sliderBg = preg_match('/^#[0-9a-fA-F]{6}$/', $data['background_color'] ?? '') ? $data['background_color'] : '#111827';
                $sliderAutoplay = ($data['autoplay'] ?? 'yes') === 'yes';
                $sliderLoop = ($data['loop'] ?? 'yes') === 'yes';
                $sliderPauseHover = ($data['pause_on_hover'] ?? 'yes') === 'yes';
                $sliderPauseAction = ($data['pause_on_action'] ?? 'yes') === 'yes';
                $sliderPausePlay = ($data['pause_play'] ?? 'no') === 'yes';
                $sliderArrows = ($data['arrows'] ?? 'yes') === 'yes';
                $sliderDots = ($data['dots'] ?? 'yes') === 'yes';
                $sliderThumbnails = ($data['thumbnails'] ?? 'no') === 'yes';
                $sliderShowCaptions = ($data['show_captions'] ?? 'yes') === 'yes';
                $sliderCaptionPosition = ($data['caption_position'] ?? 'overlay') === 'below' ? 'below' : 'overlay';
                $sliderTouch = ($data['touch'] ?? 'yes') === 'yes';
                $sliderKeyboard = ($data['keyboard'] ?? 'yes') === 'yes';
                $sliderLazy = ($data['lazy_load'] ?? 'yes') === 'yes';
                $sliderObjectPosition = ['center'=>'center','top'=>'center top','bottom'=>'center bottom','left'=>'left center','right'=>'right center'];
            @endphp
            @if(count($sliderItems))
                <section class="meta-slider mb-5 {{ $sliderMode === 'carousel' ? 'is-carousel' : 'is-slider' }} {{ $sliderMode === 'slider' && $sliderAnimation === 'fade' ? 'is-fade' : 'is-slide' }} {{ $sliderMode === 'slider' && $sliderDirection === 'vertical' ? 'is-vertical' : '' }}" data-meta-slider data-mode="{{ $sliderMode }}" data-start-at="{{ $sliderStartAt }}" data-width-mode="{{ $sliderWidthMode }}" data-caption-position="{{ $sliderCaptionPosition }}" data-animation="{{ $sliderAnimation }}" data-direction="{{ $sliderDirection }}" data-autoplay="{{ $sliderAutoplay ? '1' : '0' }}" data-interval="{{ $sliderInterval }}" data-speed="{{ $sliderSpeed }}" data-loop="{{ $sliderLoop ? '1' : '0' }}" data-pause-hover="{{ $sliderPauseHover ? '1' : '0' }}" data-pause-action="{{ $sliderPauseAction ? '1' : '0' }}" data-pause-play="{{ $sliderPausePlay ? '1' : '0' }}" data-arrows="{{ $sliderArrows ? '1' : '0' }}" data-dots="{{ $sliderDots ? '1' : '0' }}" data-thumbnails="{{ $sliderThumbnails ? '1' : '0' }}" data-touch="{{ $sliderTouch ? '1' : '0' }}" data-keyboard="{{ $sliderKeyboard ? '1' : '0' }}" data-per-desktop="{{ $sliderPerDesktop }}" data-per-tablet="{{ $sliderPerTablet }}" data-per-mobile="{{ $sliderPerMobile }}" data-gap="{{ $sliderGap }}" data-show-captions="{{ $sliderShowCaptions ? '1' : '0' }}" data-lazy="{{ $sliderLazy ? '1' : '0' }}" style="--ms-height-desktop:{{ $sliderHeightDesktop }}px;--ms-height-tablet:{{ $sliderHeightTablet }}px;--ms-height-mobile:{{ $sliderHeightMobile }}px;--ms-max-width:{{ $sliderMaxWidth }}px;--ms-item-gap:{{ $sliderGap }}px;--ms-speed:{{ $sliderSpeed }}ms;--ms-bg:{{ $sliderBg }};--ms-fit:{{ $sliderFit }}" aria-label="{{ $sliderTitle ?: 'Görsel ve video slider' }}">
                    @if($sliderTitle)<h2 class="meta-slider-title">{{ $sliderTitle }}</h2>@endif
                    <div class="meta-slider-viewport" tabindex="0" role="region" aria-roledescription="carousel" aria-label="{{ $sliderTitle ?: 'Görsel ve video slider' }}">
                        <div class="meta-slider-track">
                            @foreach($sliderItems as $slideIndex => $slide)
                                @php
                                    $slideType = $slide['type'] ?? 'image';
                                    $slideSource = trim((string)($slide['source'] ?? ''));
                                    $slideUrl = in_array($slideType, ['youtube','vimeo'], true) ? '' : $safeUrl($slideSource);
                                    $slideAlt = trim((string)($slide['alt'] ?? ''));
                                    $slidePoster = $safeUrl($slide['poster'] ?? '');
                                    $slideFallback = $safeUrl($slide['fallback_source'] ?? '');
                                    $slideLink = $safeUrl($slide['link'] ?? '');
                                    $slideTarget = ($slide['target'] ?? '') === '_blank' ? '_blank' : '_self';
                                    $slidePosition = $sliderObjectPosition[$slide['position'] ?? 'center'] ?? 'center';
                                    $videoControls = ($slide['video_controls'] ?? 'yes') === 'yes';
                                    $videoAutoplay = ($slide['video_autoplay'] ?? 'no') === 'yes';
                                    $videoMuted = ($slide['video_muted'] ?? 'yes') === 'yes';
                                    $videoLoop = ($slide['video_loop'] ?? 'no') === 'yes';
                                    $videoCaptions = $safeUrl($slide['captions_url'] ?? '');
                                    $videoEmbed = in_array($slideType, ['youtube','vimeo'], true) ? $sliderEmbedUrl($slideType, $slideSource, $videoAutoplay, $videoMuted, $videoControls, $videoLoop) : '';
                                    $videoPath = (string)(parse_url($slideUrl, PHP_URL_PATH) ?: $slideUrl);
                                    $videoExtension = strtolower(pathinfo($videoPath, PATHINFO_EXTENSION));
                                    $videoMime = ['webm'=>'video/webm','mov'=>'video/quicktime','ogv'=>'video/ogg'][$videoExtension] ?? 'video/mp4';
                                    $fallbackPath = (string)(parse_url($slideFallback, PHP_URL_PATH) ?: $slideFallback);
                                    $fallbackExtension = strtolower(pathinfo($fallbackPath, PATHINFO_EXTENSION));
                                    $fallbackMime = ['webm'=>'video/webm','mov'=>'video/quicktime','ogv'=>'video/ogg'][$fallbackExtension] ?? 'video/mp4';
                                @endphp
                                <article class="meta-slider-slide {{ $slideIndex === 0 ? 'is-active' : '' }}" data-meta-slide data-slide-index="{{ $slideIndex }}" data-video-autoplay="{{ $videoAutoplay ? '1' : '0' }}" data-video-muted="{{ $videoMuted ? '1' : '0' }}" data-embed-url="{{ $videoEmbed }}" aria-hidden="{{ $slideIndex === 0 ? 'false' : 'true' }}" aria-roledescription="slide" aria-label="{{ $slideIndex + 1 }} / {{ count($sliderItems) }}">
                                    <div class="meta-slider-media">
                                        @if($slideType === 'image')
                                            @if($slideLink)<a class="meta-slider-image-link" href="{{ $slideLink }}" @if($slideTarget === '_blank') target="_blank" rel="noopener noreferrer" @endif>@endif
                                            <img class="meta-slider-image" src="{{ $slideUrl }}" alt="{{ $slideAlt }}" loading="{{ $sliderLazy && $slideIndex > 0 ? 'lazy' : 'eager' }}" style="object-position:{{ $slidePosition }}">
                                            @if($slideLink)</a>@endif
                                        @elseif($slideType === 'local_video')
                                            <video class="meta-slider-video" playsinline preload="none" @if($videoControls) controls @endif @if($videoLoop) loop @endif @if($videoMuted) muted @endif @if($slidePoster) poster="{{ $slidePoster }}" @endif aria-label="{{ $slideAlt ?: 'Video slaytı' }}">
                                                @if($slideUrl)<source src="{{ $slideUrl }}" type="{{ $videoMime }}">@endif
                                                @if($slideFallback)<source src="{{ $slideFallback }}" type="{{ $fallbackMime }}">@endif
                                                @if($videoCaptions)<track kind="captions" src="{{ $videoCaptions }}" srclang="tr" label="Türkçe">@endif
                                            </video>
                                        @else
                                            <div class="meta-slider-embed" data-embed-container aria-label="{{ $slideAlt ?: 'Video slaytı' }}"></div>
                                        @endif
                                        @if($sliderShowCaptions && $sliderCaptionPosition === 'overlay' && !empty($slide['caption']))<div class="meta-slider-caption meta-slider-caption-overlay">{{ $slide['caption'] }}</div>@endif
                                    </div>
                                    @if($slideLink && $slideType !== 'image')<a class="meta-slider-slide-link" href="{{ $slideLink }}" @if($slideTarget === '_blank') target="_blank" rel="noopener noreferrer" @endif aria-label="{{ $slideAlt ?: 'Slayt ayrıntıları' }}">Ayrıntılar <span aria-hidden="true">↗</span></a>@endif
                                    @if($sliderShowCaptions && $sliderCaptionPosition === 'below' && !empty($slide['caption']))<div class="meta-slider-caption meta-slider-caption-below">{{ $slide['caption'] }}</div>@endif
                                </article>
                            @endforeach
                        </div>
                        @if($sliderArrows && count($sliderItems) > 1)
                            <button type="button" class="meta-slider-arrow meta-slider-prev" data-slider-prev aria-label="Önceki slayt"><span aria-hidden="true">‹</span></button>
                            <button type="button" class="meta-slider-arrow meta-slider-next" data-slider-next aria-label="Sonraki slayt"><span aria-hidden="true">›</span></button>
                        @endif
                    </div>
                    @if($sliderPausePlay && $sliderAutoplay)<button type="button" class="meta-slider-play" data-slider-play aria-pressed="false">Duraklat</button>@endif
                    @if($sliderDots && count($sliderItems) > 1)<div class="meta-slider-dots" data-slider-dots role="tablist" aria-label="Slayt seçimi"></div>@endif
                    @if($sliderThumbnails && count($sliderItems) > 1)
                        <div class="meta-slider-thumbnails" data-slider-thumbnails aria-label="Küçük görsel navigasyonu">
                            @foreach($sliderItems as $slideIndex => $thumbSlide)
                                @php $thumbType = $thumbSlide['type'] ?? 'image'; $thumbSrc = $thumbType === 'image' ? $safeUrl($thumbSlide['source'] ?? '') : $safeUrl($thumbSlide['poster'] ?? ''); @endphp
                                <button type="button" class="meta-slider-thumb {{ $slideIndex === 0 ? 'is-active' : '' }}" data-slider-thumb="{{ $slideIndex }}" aria-label="{{ $slideIndex + 1 }}. slayta git" aria-current="{{ $slideIndex === 0 ? 'true' : 'false' }}">
                                    @if($thumbSrc)<img src="{{ $thumbSrc }}" alt="" loading="lazy">@else<span aria-hidden="true"><i class="fas fa-play"></i></span>@endif
                                </button>
                            @endforeach
                        </div>
                    @endif
                </section>
            @endif
            @break
        @default
            <div class="content-text mb-4">{!! nl2br(e($textFromValue($data))) !!}</div>
    @endswitch
@endforeach

<style>
.page-content{font-size:16px;line-height:1.8;color:#4a4a4a}.page-content img{max-width:100%;height:auto;border-radius:8px}.content-heading{line-height:1.25;color:#263238}.content-text{white-space:normal}.content-columns .column-content{height:100%;padding:1.25rem;background:#f8f9fa;border-radius:.5rem}.content-columns .column-flex{min-width:0}.content-hero{min-height:280px;display:flex;align-items:center;padding:3rem;color:#fff;border-radius:12px;background-color:#3f4b57;background-size:cover;background-position:center}.content-hero h2{color:#fff;font-size:clamp(28px,4vw,44px)}.content-hero .hero-description{max-width:700px;font-size:1.1rem;margin-bottom:0}.feature-list{list-style:none;padding:0;margin:0}.feature-list li{padding:.55rem 0}.content-video{border-radius:10px;overflow:hidden}.image-box{display:flex;gap:1rem;align-items:center;padding:1rem;border:1px solid #e6eaf0;border-radius:10px;background:#fff}.image-box-image{width:34%;max-height:180px;object-fit:cover;border-radius:8px}.image-box-body{flex:1}.image-box-title{margin:0 0 .35rem;font-size:1.1rem;color:#263238}.image-box-subtitle{color:#68727d;line-height:1.6}.content-quote{padding:1.5rem 2rem;border-left:5px solid #7DBA2B;background:#f8f9fa;font-size:1.15rem;font-style:italic}.content-quote footer{margin-top:.75rem;font-size:.9rem;font-style:normal;color:#777}.content-divider{border:0;border-top-width:2px;opacity:1}.content-html iframe{max-width:100%}
.image-five-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:1rem}.image-five-grid.is-horizontal{display:flex;flex-wrap:nowrap;overflow-x:auto;gap:1rem;padding-bottom:.5rem;scroll-snap-type:x proximity;-webkit-overflow-scrolling:touch}.image-five-grid.is-horizontal .image-five-card{flex:1 0 180px;min-width:180px;scroll-snap-align:start}.image-five-card{overflow:hidden;border-radius:.75rem;box-shadow:0 4px 16px rgba(16,24,40,.08)}.image-five-card-link{display:block;color:inherit;text-decoration:none}.image-five-card img{display:block;width:100%;height:180px;object-fit:cover;border-radius:0}.image-five-caption{padding:.85rem 1rem;font-weight:600;line-height:1.35}.icon-list-items{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:.65rem}.icon-list-item{display:flex;align-items:center;gap:.65rem;padding:.75rem 1rem;border:1px solid #e6eaf0;border-radius:.65rem;background:#fff;min-width:0}.icon-list-item a{display:flex;align-items:center;gap:.65rem;color:inherit;text-decoration:none}.icon-list-item i{font-size:1.1em}.icon-list-list .icon-list-items{flex-direction:column;align-items:stretch}.icon-list-list .icon-list-item{width:100%}.icon-list-inline .icon-list-items{align-items:center}.logo-carousel{padding:1.25rem;border-radius:.75rem;overflow:hidden}.logo-carousel-viewport{width:100%;overflow:hidden}.logo-carousel-track{display:flex;align-items:center;gap:var(--logo-gap,32px);width:max-content;padding-right:var(--logo-gap,32px);will-change:transform}.logo-carousel-track.is-running{animation:logo-carousel-scroll var(--logo-duration,24s) linear infinite}.logo-carousel:hover .logo-carousel-track.is-running,.logo-carousel:focus-within .logo-carousel-track.is-running{animation-play-state:paused}.logo-carousel-slide{flex:0 0 auto}.logo-carousel-logo{height:var(--logo-height,72px);display:flex;align-items:center;justify-content:center;padding:.4rem .8rem}.logo-carousel-logo a{display:flex;align-items:center;justify-content:center;width:100%;height:100%}.logo-carousel-logo img{display:block;max-width:100%;max-height:100%;width:auto;height:auto;object-fit:contain;border-radius:0}.logo-carousel[data-autoplay="0"] .logo-carousel-viewport,.logo-carousel.is-static .logo-carousel-viewport{overflow:visible}.logo-carousel[data-autoplay="0"] .logo-carousel-track{width:100%;flex-wrap:wrap;justify-content:center;padding-right:0}.logo-carousel[data-autoplay="0"] .logo-carousel-slide{flex:0 0 160px}.logo-carousel.is-static .logo-carousel-track{width:100%;flex-wrap:wrap;justify-content:center;padding-right:0}.logo-carousel.is-static .logo-carousel-slide{flex-basis:var(--static-slide-width,160px)!important}
@keyframes logo-carousel-scroll{from{transform:translateX(0)}to{transform:translateX(-50%)}}
@media(max-width:991px){.image-five-grid:not(.is-horizontal){grid-template-columns:repeat(3,minmax(0,1fr))}}@media(max-width:767px){.content-hero{padding:2rem 1.25rem;min-height:220px}.content-columns .column-content{padding:1rem}.content-columns .column-flex{flex:0 0 100%!important;max-width:100%!important}.image-box{display:block;text-align:center}.image-box-image{width:100%;max-width:100%;margin-bottom:.9rem}.image-five-grid:not(.is-horizontal){grid-template-columns:repeat(2,minmax(0,1fr))}.image-five-grid.is-horizontal .image-five-card{flex-basis:155px;min-width:155px}.image-five-card img{height:145px}.logo-carousel{padding:1rem .5rem}}
@media(max-width:420px){.image-five-grid{gap:.65rem}.image-five-card img{height:120px}.image-five-caption{padding:.65rem;font-size:.9rem}}
@media(prefers-reduced-motion:reduce){.logo-carousel-track.is-running{animation:none!important}.logo-carousel-viewport{overflow:visible}.logo-carousel-track{width:100%;flex-wrap:wrap;justify-content:center;padding-right:0}}

.meta-slider{position:relative;width:100%;max-width:100%;margin-inline:auto;color:#fff;background:var(--ms-bg,#111827);border-radius:.5rem;overflow:hidden}.meta-slider[data-width-mode="boxed"]{max-width:var(--ms-max-width,1200px)}.meta-slider-title{position:absolute;z-index:5;top:1rem;left:1rem;margin:0;padding:.4rem .75rem;border-radius:.3rem;background:rgba(0,0,0,.45);color:#fff;font-size:clamp(1rem,2vw,1.5rem)}.meta-slider-viewport{position:relative;width:100%;height:var(--ms-height-desktop,500px);overflow:hidden;background:var(--ms-bg,#111827);outline-offset:3px}.meta-slider-track{position:relative;display:flex;width:100%;height:100%;gap:0;will-change:transform;transition:transform var(--ms-speed,600ms) ease}.meta-slider.is-carousel .meta-slider-track{width:max-content;gap:var(--ms-item-gap,12px)}.meta-slider.is-vertical .meta-slider-track{flex-direction:column}.meta-slider-slide{position:relative;flex:0 0 100%;height:100%;min-width:0;overflow:hidden;background:var(--ms-bg,#111827)}.meta-slider.is-carousel .meta-slider-slide{height:100%}.meta-slider-media{position:relative;width:100%;height:100%;overflow:hidden}.meta-slider-image,.meta-slider-video,.meta-slider-embed iframe{display:block;width:100%;height:100%;border:0;object-fit:var(--ms-fit,cover);object-position:center;background:#111}.meta-slider-image-link{display:block;width:100%;height:100%}.meta-slider-embed{width:100%;height:100%;background:#111}.meta-slider-embed iframe{aspect-ratio:16/9}.meta-slider-slide-link{position:absolute;z-index:4;right:.75rem;bottom:.75rem;padding:.4rem .65rem;border-radius:.25rem;background:rgba(0,0,0,.7);color:#fff;text-decoration:none}.meta-slider-slide-link:hover,.meta-slider-slide-link:focus-visible{background:#000;color:#fff}.meta-slider-caption{z-index:3;padding:.85rem 1.2rem;line-height:1.45;font-size:clamp(.9rem,1.5vw,1.15rem)}.meta-slider-caption-overlay{position:absolute;right:0;bottom:0;left:0;color:#fff;background:linear-gradient(transparent,rgba(0,0,0,.8));padding-top:2.5rem}.meta-slider[data-caption-position="below"] .meta-slider-viewport{height:auto;min-height:var(--ms-height-desktop,500px);overflow:visible}.meta-slider[data-caption-position="below"] .meta-slider-slide{height:auto;min-height:var(--ms-height-desktop,500px);display:flex;flex-direction:column}.meta-slider[data-caption-position="below"] .meta-slider-media{height:var(--ms-height-desktop,500px);flex:0 0 var(--ms-height-desktop,500px)}.meta-slider-caption-below{background:rgba(0,0,0,.78);color:#fff;min-height:3rem}.meta-slider-play{display:block;margin:.5rem auto;padding:.35rem .8rem;border:1px solid rgba(255,255,255,.5);border-radius:.25rem;background:rgba(0,0,0,.65);color:#fff;cursor:pointer}.meta-slider-arrow{position:absolute;z-index:4;top:50%;transform:translateY(-50%);width:42px;height:52px;border:0;border-radius:.25rem;background:rgba(0,0,0,.52);color:#fff;font-size:2.2rem;line-height:1;display:grid;place-items:center;cursor:pointer;transition:background .2s}.meta-slider-arrow:hover,.meta-slider-arrow:focus-visible{background:rgba(0,0,0,.82)}.meta-slider-prev{left:.75rem}.meta-slider-next{right:.75rem}.meta-slider-dots{display:flex;justify-content:center;align-items:center;gap:.5rem;padding:.8rem .5rem;background:var(--ms-bg,#111827)}.meta-slider-dot{width:11px;height:11px;padding:0;border:1px solid rgba(255,255,255,.85);border-radius:50%;background:transparent;cursor:pointer}.meta-slider-dot.is-active{background:#fff;transform:scale(1.15)}.meta-slider-thumbnails{display:flex;justify-content:center;gap:.5rem;overflow-x:auto;padding:.65rem;background:var(--ms-bg,#111827)}.meta-slider-thumb{flex:0 0 74px;width:74px;height:48px;padding:0;overflow:hidden;border:2px solid transparent;border-radius:.25rem;background:#222;color:#fff;cursor:pointer}.meta-slider-thumb.is-active{border-color:#fff}.meta-slider-thumb img{width:100%;height:100%;object-fit:cover}.meta-slider-thumb span{display:grid;width:100%;height:100%;place-items:center}.meta-slider.is-fade .meta-slider-track{display:block;width:100%}.meta-slider.is-fade .meta-slider-slide{position:absolute;inset:0;width:100%;height:100%;opacity:0;visibility:hidden;transition:opacity var(--ms-speed,600ms) ease;flex:none}.meta-slider.is-fade .meta-slider-slide.is-active{position:relative;opacity:1;visibility:visible}.meta-slider.is-fade[data-caption-position="below"] .meta-slider-slide.is-active{position:relative}.meta-slider.is-vertical:not(.is-carousel) .meta-slider-track{flex-direction:column}.meta-slider.is-vertical:not(.is-carousel) .meta-slider-slide{flex:0 0 100%}.meta-slider [hidden]{display:none!important}
@media(max-width:991px){.meta-slider-viewport{height:var(--ms-height-tablet,360px)}.meta-slider[data-caption-position="below"] .meta-slider-viewport,.meta-slider[data-caption-position="below"] .meta-slider-slide{min-height:var(--ms-height-tablet,360px)}.meta-slider[data-caption-position="below"] .meta-slider-media{height:var(--ms-height-tablet,360px);flex-basis:var(--ms-height-tablet,360px)}}@media(max-width:575px){.meta-slider-viewport{height:var(--ms-height-mobile,250px)}.meta-slider-title{top:.5rem;left:.5rem}.meta-slider-arrow{width:34px;height:44px;font-size:1.8rem}.meta-slider-prev{left:.35rem}.meta-slider-next{right:.35rem}.meta-slider[data-caption-position="below"] .meta-slider-viewport,.meta-slider[data-caption-position="below"] .meta-slider-slide{min-height:var(--ms-height-mobile,250px)}.meta-slider[data-caption-position="below"] .meta-slider-media{height:var(--ms-height-mobile,250px);flex-basis:var(--ms-height-mobile,250px)}}@media(prefers-reduced-motion:reduce){.meta-slider-track,.meta-slider.is-fade .meta-slider-slide{transition:none!important;scroll-behavior:auto!important}}

</style>
<script>
(function(){
    function initLogoCarousels(){
        document.querySelectorAll('[data-logo-carousel]').forEach(function(carousel){
            const viewport=carousel.querySelector('.logo-carousel-viewport');
            const track=carousel.querySelector('.logo-carousel-track');
            if(!viewport||!track||track.dataset.initialized==='1')return;
            track.dataset.initialized='1';
            const originalSlides=Array.from(track.children);
            if(!originalSlides.length)return;
            const gap=Math.max(0,parseInt(carousel.dataset.gap||'32',10)||0);
            const logoHeight=Math.max(32,parseInt(carousel.dataset.logoHeight||'72',10)||72);
            const speed=Math.min(120,Math.max(8,parseInt(carousel.dataset.speed||'24',10)||24));
            carousel.style.setProperty('--logo-gap',gap+'px');
            carousel.style.setProperty('--logo-height',logoHeight+'px');
            carousel.style.setProperty('--logo-duration',speed+'s');
            const reducedMotion=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const shouldAnimate=carousel.dataset.autoplay==='1'&&originalSlides.length>1&&!reducedMotion;
            function visibleCount(){
                if(window.innerWidth<=575)return Math.max(1,parseInt(carousel.dataset.mobile||'2',10)||2);
                if(window.innerWidth<=991)return Math.max(2,parseInt(carousel.dataset.tablet||'3',10)||3);
                return Math.max(2,parseInt(carousel.dataset.desktop||'5',10)||5);
            }
            function sizeSlides(){
                const count=visibleCount();
                const width=Math.max(70,(viewport.clientWidth-gap*(count-1))/count);
                Array.from(track.children).forEach(function(slide){slide.style.flex='0 0 '+width+'px';});
                carousel.style.setProperty('--static-slide-width',width+'px');
            }
            if(shouldAnimate){
                originalSlides.forEach(function(slide){
                    const clone=slide.cloneNode(true);
                    clone.setAttribute('aria-hidden','true');
                    clone.querySelectorAll('a').forEach(function(link){link.setAttribute('tabindex','-1');});
                    track.appendChild(clone);
                });
                track.classList.add('is-running');
            }else{
                carousel.classList.add('is-static');
            }
            sizeSlides();
            let resizeTimer;
            window.addEventListener('resize',function(){clearTimeout(resizeTimer);resizeTimer=setTimeout(sizeSlides,120);},{passive:true});
        });
    }
    if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',initLogoCarousels,{once:true});else initLogoCarousels();
})();
</script>

<script>
(function(){
    function initMetaSliders(){
        document.querySelectorAll('[data-meta-slider]').forEach(function(root){
            if(root.dataset.initialized==='1')return;
            const viewport=root.querySelector('.meta-slider-viewport');
            const track=root.querySelector('.meta-slider-track');
            const slides=Array.from(root.querySelectorAll('[data-meta-slide]'));
            if(!viewport||!track||!slides.length)return;
            root.dataset.initialized='1';
            const carousel=root.dataset.mode==='carousel';
            const fade=!carousel&&root.dataset.animation==='fade';
            const dots=root.querySelector('[data-slider-dots]');
            const thumbs=root.querySelector('[data-slider-thumbnails]');
            const interval=Math.max(1000,Math.min(60000,parseInt(root.dataset.interval||'7000',10)||7000));
            const speed=Math.max(100,Math.min(3000,parseInt(root.dataset.speed||'600',10)||600));
            const gap=Math.max(0,Math.min(60,parseInt(root.dataset.gap||'12',10)||0));
            const loop=root.dataset.loop==='1';
            let index=Math.max(0,parseInt(root.dataset.startAt||'0',10)||0), perView=1, timer=null, hovered=false, userPaused=false, pointerStart=null;
            root.style.setProperty('--ms-speed',speed+'ms');
            root.style.setProperty('--ms-item-gap',gap+'px');
            function visibleCount(){
                if(window.innerWidth<=575)return Math.max(1,parseInt(root.dataset.perMobile||'1',10)||1);
                if(window.innerWidth<=991)return Math.max(1,parseInt(root.dataset.perTablet||'2',10)||2);
                return Math.max(1,parseInt(root.dataset.perDesktop||'3',10)||3);
            }
            function maxIndex(){return carousel?Math.max(0,slides.length-perView):slides.length-1;}
            function makeEmbed(slide){
                const host=slide.querySelector('[data-embed-container]');
                const src=slide.dataset.embedUrl||'';
                if(!host||!src)return;
                if(host.querySelector('iframe'))return;
                const frame=document.createElement('iframe');
                frame.src=src;frame.loading='lazy';frame.title=slide.querySelector('[aria-label]')?.getAttribute('aria-label')||'Video';
                frame.allow='autoplay; encrypted-media; picture-in-picture';frame.allowFullscreen=true;frame.referrerPolicy='strict-origin-when-cross-origin';
                host.appendChild(frame);
            }
            function stopInactiveMedia(){
                slides.forEach(function(slide,i){
                    if(i===index){
                        const video=slide.querySelector('video.meta-slider-video');
                        if(video){
                            video.preload='metadata';if(video.readyState===0)video.load();
                            if(slide.dataset.videoAutoplay==='1'&&video.paused){if(slide.dataset.videoMuted==='1')video.muted=true;const playPromise=video.play();if(playPromise&&playPromise.catch)playPromise.catch(function(){schedule();});}
                        }
                        if(slide.dataset.embedUrl)makeEmbed(slide);
                    }else{
                        const video=slide.querySelector('video.meta-slider-video');
                        if(video){video.pause();try{video.currentTime=0;}catch(e){}}
                        const frame=slide.querySelector('[data-embed-container] iframe');
                        if(frame){frame.src='about:blank';frame.remove();}
                    }
                });
            }
            function clearTimer(){if(timer){clearTimeout(timer);timer=null;}}
            function activeVideoPlaying(){const video=slides[index]?.querySelector('video.meta-slider-video');return !!(video&&!video.paused&&!video.ended);}
            function updatePlayButton(){
                const button=root.querySelector('[data-slider-play]');
                if(!button)return;
                button.textContent=userPaused?'Oynat':'Duraklat';
                button.setAttribute('aria-pressed',userPaused?'true':'false');
                button.setAttribute('aria-label',userPaused?'Slider otomatik oynatmasını başlat':'Slider otomatik oynatmasını duraklat');
            }
            function schedule(){
                clearTimer();
                if(root.dataset.autoplay!=='1'||slides.length<2||hovered||userPaused||activeVideoPlaying())return;
                timer=setTimeout(function(){go(index+1,false);},interval);
            }
            function renderDots(){
                if(!dots)return;
                dots.replaceChildren();
                const count=carousel?maxIndex()+1:slides.length;
                for(let i=0;i<count;i++){
                    const button=document.createElement('button');button.type='button';button.className='meta-slider-dot'+(i===index?' is-active':'');button.dataset.sliderDot=String(i);button.setAttribute('role','tab');button.setAttribute('aria-label','Slayt '+(i+1));button.setAttribute('aria-selected',i===index?'true':'false');dots.appendChild(button);
                }
            }
            function layout(){
                if(carousel){
                    perView=Math.min(visibleCount(),slides.length);
                    const width=viewport.clientWidth||root.clientWidth||1;
                    const slideWidth=Math.max(1,(width-gap*(perView-1))/perView);
                    slides.forEach(function(slide){slide.style.flex='0 0 '+slideWidth+'px';});
                    track.style.width='max-content';track.style.gap=gap+'px';
                }else{
                    perView=1;track.style.width='100%';track.style.gap='0';
                    slides.forEach(function(slide){slide.style.flex='0 0 100%';});
                }
                index=Math.max(0,Math.min(index,maxIndex()));
                render();
            }
            function render(){
                const activeEnd=carousel?Math.min(slides.length,index+perView):index+1;
                slides.forEach(function(slide,i){
                    const visible=carousel?i>=index&&i<activeEnd:i===index;
                    slide.classList.toggle('is-active',i===index);slide.setAttribute('aria-hidden',visible?'false':'true');
                    slide.querySelectorAll('a,button,video,iframe').forEach(function(el){if(!visible)el.setAttribute('tabindex','-1');else el.removeAttribute('tabindex');});
                });
                if(fade){track.style.transform='none';}
                else if(carousel){const first=slides[0];const itemWidth=first?first.getBoundingClientRect().width:0;track.style.transform='translate3d('+(-index*(itemWidth+gap))+'px,0,0)';}
                else if(root.dataset.direction==='vertical'){track.style.transform='translate3d(0,'+(-index*100)+'%,0)';}
                else{track.style.transform='translate3d('+(-index*100)+'%,0,0)';}
                if(dots){dots.querySelectorAll('.meta-slider-dot').forEach(function(dot){const active=parseInt(dot.dataset.sliderDot,10)===index;dot.classList.toggle('is-active',active);dot.setAttribute('aria-selected',active?'true':'false');});}
                if(thumbs){thumbs.querySelectorAll('[data-slider-thumb]').forEach(function(button){const active=parseInt(button.dataset.sliderThumb,10)===index;button.classList.toggle('is-active',active);button.setAttribute('aria-current',active?'true':'false');});}
                stopInactiveMedia();schedule();
            }
            function go(next,byUser){
                if(slides.length<2)return;
                if(byUser&&root.dataset.pauseAction==='1'&&root.dataset.pausePlay==='1'){userPaused=true;updatePlayButton();}
                const max=maxIndex();
                if(next>max)next=loop?0:max;
                if(next<0)next=loop?max:0;
                if(next===index){schedule();return;}
                index=next;render();
            }
            root.addEventListener('click',function(event){
                const playButton=event.target.closest('[data-slider-play]');
                if(playButton){
                    event.preventDefault();userPaused=!userPaused;updatePlayButton();
                    const video=slides[index]?.querySelector('video.meta-slider-video');
                    if(userPaused){clearTimer();if(video&&!video.paused)video.pause();}
                    else if(video&&slides[index].dataset.videoAutoplay==='1'){if(slides[index].dataset.videoMuted==='1')video.muted=true;video.play().catch(function(){});}
                    schedule();return;
                }
                if(event.target.closest('[data-slider-prev]')){event.preventDefault();go(index-1,true);}
                else if(event.target.closest('[data-slider-next]')){event.preventDefault();go(index+1,true);}
                else if(event.target.closest('[data-slider-dot]')){event.preventDefault();go(parseInt(event.target.closest('[data-slider-dot]').dataset.sliderDot,10),true);}
                else if(event.target.closest('[data-slider-thumb]')){event.preventDefault();go(parseInt(event.target.closest('[data-slider-thumb]').dataset.sliderThumb,10),true);}
            });
            if(root.dataset.pauseHover==='1'){
                root.addEventListener('mouseenter',function(){hovered=true;clearTimer();});
                root.addEventListener('mouseleave',function(){hovered=false;schedule();});
                root.addEventListener('focusin',function(){hovered=true;clearTimer();});
                root.addEventListener('focusout',function(event){if(!root.contains(event.relatedTarget)){hovered=false;schedule();}});
            }
            if(root.dataset.touch==='1'){
                viewport.addEventListener('pointerdown',function(event){if(event.target.closest('video,iframe,button,a'))return;pointerStart={x:event.clientX,y:event.clientY};},{passive:true});
                viewport.addEventListener('pointerup',function(event){if(!pointerStart)return;const dx=event.clientX-pointerStart.x,dy=event.clientY-pointerStart.y;pointerStart=null;if(Math.abs(dx)>45&&Math.abs(dx)>Math.abs(dy))go(index+(dx<0?1:-1),true);else if(Math.abs(dy)>45&&Math.abs(dy)>Math.abs(dx)&&root.dataset.direction==='vertical')go(index+(dy<0?1:-1),true);},{passive:true});
                viewport.addEventListener('pointercancel',function(){pointerStart=null;},{passive:true});
            }
            if(root.dataset.keyboard==='1')viewport.addEventListener('keydown',function(event){
                if(event.target.closest('video,iframe,button,a,input,select,textarea'))return;
                const forward=root.dataset.direction==='vertical'?'ArrowDown':'ArrowRight';const backward=root.dataset.direction==='vertical'?'ArrowUp':'ArrowLeft';
                if(event.key===forward){event.preventDefault();go(index+1,true);}else if(event.key===backward){event.preventDefault();go(index-1,true);}
            });
            slides.forEach(function(slide){
                const video=slide.querySelector('video.meta-slider-video');if(!video)return;
                video.addEventListener('play',function(){if(slide===slides[index])clearTimer();});
                video.addEventListener('ended',function(){if(slide!==slides[index])return;if(root.dataset.autoplay==='1'&&!video.loop)go(index+1,false);else schedule();});
                video.addEventListener('pause',function(){if(slide===slides[index])schedule();});
            });
            let resizeTimer;window.addEventListener('resize',function(){clearTimeout(resizeTimer);resizeTimer=setTimeout(layout,100);},{passive:true});
            updatePlayButton();
            layout();
        });
    }
    if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',initMetaSliders,{once:true});else initMetaSliders();
})();
</script>
