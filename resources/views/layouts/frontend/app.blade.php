<!DOCTYPE html>
<html lang="{{ current_locale() }}" dir="{{ (string) setting('language_rtl', '0') === '1' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ setting('seo_default_title', 'Akademi Çevre Entegre Atık Yönetimi Endüstri A.Ş') }}</title>
    <meta name="description" content="{{ setting('seo_meta_description', 'Akademi Çevre atık yönetimi hizmetlerinde uzmanlaşmış bir kuruluştur.') }}">
    <link rel="icon" href="{{ setting('favicon', asset('frontend/akademicevre-logo-yeni.webp')) }}" sizes="32x32">
    @php
        $gaId = setting('tracking_ga_id');
        $gtmId = setting('tracking_gtm_id');
        $pixelId = setting('tracking_pixel_id');
        $gscCode = setting('tracking_gsc_code');
        $cookieBannerActive = (string) setting('cookie_banner_active', '1') === '1';
        $cookieBannerText = setting('cookie_banner_text', 'Sizlere daha iyi hizmet verebilmek için sitemizde çerezler kullanılmaktadır.');
        $validGa = is_string($gaId) && preg_match('/^G-[A-Z0-9]+$/i', $gaId);
        $validGtm = is_string($gtmId) && preg_match('/^GTM-[A-Z0-9]+$/i', $gtmId);
        $validPixel = is_string($pixelId) && preg_match('/^[0-9]+$/', $pixelId);
    @endphp
    @if($gscCode)<meta name="google-site-verification" content="{{ $gscCode }}">@endif
    @if(!$cookieBannerActive && $validGa && !$validGtm)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
        <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date);gtag('config','{{ $gaId }}');</script>
    @endif
    @if(!$cookieBannerActive && $validGtm)
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f)})(window,document,'script','dataLayer','{{ $gtmId }}');</script>
    @endif
    @if(!$cookieBannerActive && $validPixel)
        <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','{{ $pixelId }}');fbq('track','PageView');</script>
    @endif
    <link rel="stylesheet" href="{{ asset('frontend/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('frontend/d0d9e587f2dcd61ea8f62f891716cc79.css') }}">
    {!! setting('tracking_script_head') !!}
</head>
<body>
    @if(!$cookieBannerActive && $validGtm)<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>@endif
    @include('layouts.frontend.includes.header')
    <main id="content">
        @yield('content')
    </main>
    @include('layouts.frontend.includes.footer')
    <script src="{{ asset('frontend/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/bootstrap.bundle.min.js') }}"></script>
    {!! setting('tracking_script_body') !!}
    @if($cookieBannerActive)
        <div id="kyslab-cookie-banner" role="dialog" aria-label="Çerez tercihleri" style="display:none;position:fixed;left:20px;right:20px;bottom:20px;z-index:99999;background:#1d2a22;color:#fff;border-left:5px solid #79b83f;border-radius:10px;padding:18px 20px;box-shadow:0 12px 35px rgba(0,0,0,.25);font-family:Arial,sans-serif">
            <div style="display:flex;gap:18px;align-items:center;justify-content:space-between;flex-wrap:wrap">
                <div style="flex:1;min-width:240px;font-size:14px;line-height:1.55">{{ $cookieBannerText }} @if(setting('legal_cookie_url'))<a href="{{ setting('legal_cookie_url') }}" style="color:#b7d69b;text-decoration:underline">Çerez politikası</a>@endif</div>
                <div style="display:flex;gap:8px;white-space:nowrap">
                    <button type="button" id="kyslab-cookie-reject" style="border:1px solid #b7d69b;background:transparent;color:#fff;border-radius:6px;padding:8px 14px">Reddet</button>
                    <button type="button" id="kyslab-cookie-accept" style="border:0;background:#79b83f;color:#fff;border-radius:6px;padding:8px 14px;font-weight:700">Kabul Et</button>
                </div>
            </div>
        </div>
        <script>
        (function () {
            var key = 'kyslab_cookie_consent';
            var banner = document.getElementById('kyslab-cookie-banner');
            var config = @json(['ga' => $validGa && !$validGtm ? $gaId : null, 'gtm' => $validGtm ? $gtmId : null, 'pixel' => $validPixel ? $pixelId : null]);
            function addScript(src, callback) { var script = document.createElement('script'); script.async = true; script.src = src; if (callback) script.onload = callback; document.head.appendChild(script); }
            function loadTracking() {
                if (config.gtm) {
                    window.dataLayer = window.dataLayer || [];
                    window.dataLayer.push({'gtm.start': new Date().getTime(), event: 'gtm.js'});
                    addScript('https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(config.gtm));
                } else if (config.ga) {
                    window.dataLayer = window.dataLayer || [];
                    window.gtag = window.gtag || function(){ window.dataLayer.push(arguments); };
                    window.gtag('js', new Date()); window.gtag('config', config.ga);
                    addScript('https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(config.ga));
                }
                if (config.pixel) {
                    window.fbq = window.fbq || function(){ (window.fbq.queue = window.fbq.queue || []).push(arguments); };
                    window.fbq('init', config.pixel); window.fbq('track', 'PageView');
                    addScript('https://connect.facebook.net/en_US/fbevents.js');
                }
            }
            function closeBanner() { banner.style.display = 'none'; }
            if (localStorage.getItem(key) === 'accepted') loadTracking();
            else if (!localStorage.getItem(key)) banner.style.display = 'block';
            document.getElementById('kyslab-cookie-accept').addEventListener('click', function(){ localStorage.setItem(key, 'accepted'); closeBanner(); loadTracking(); });
            document.getElementById('kyslab-cookie-reject').addEventListener('click', function(){ localStorage.setItem(key, 'rejected'); closeBanner(); });
        }());
        </script>
    @endif
</body>
</html>
