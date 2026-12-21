@guest
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bakım Çalışması | KYSLAB</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 16px;
            padding: 48px 36px;
            max-width: 520px;
            width: 100%;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .badge {
            display: inline-block;
            background: rgba(56, 189, 248, 0.12);
            color: #38bdf8;
            border: 1px solid rgba(56, 189, 248, 0.3);
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 24px;
        }
        h1 { font-size: 28px; font-weight: 700; color: #f8fafc; margin-bottom: 14px; }
        p { font-size: 15px; line-height: 1.6; color: #94a3b8; margin-bottom: 28px; }
        .progress { height: 6px; background: #334155; border-radius: 999px; overflow: hidden; margin-bottom: 24px; }
        .progress-bar { height: 100%; width: 65%; background: linear-gradient(90deg, #0ea5e9, #38bdf8); border-radius: 999px; }
        .footer { font-size: 13px; color: #64748b; }
    </style>
</head>
<body>
    <div class="card">
        <div class="badge">KYSLAB</div>
        <h1>Bakım Çalışması</h1>
        <p>Sitemiz şu anda yenilenmekte ve güncellenmektedir. Kısa bir süre sonra yeni yüzümüzle yayında olacağız.</p>
        <div class="progress"><div class="progress-bar"></div></div>
        <div class="footer">&copy; {{ date('Y') }} kyslab.com.tr</div>
    </div>
</body>
</html>
@else
<!DOCTYPE html>
<html lang="{{ setting('default_language', 'tr') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ setting('seo_default_title', 'Akademi Çevre Entegre Atık Yönetimi Endüstri A.Ş') }}</title>
    <meta name="description" content="{{ setting('seo_meta_description', 'Akademi Çevre atık yönetimi hizmetlerinde uzmanlaşmış bir kuruluştur.') }}">
    <link rel="icon" href="{{ setting('favicon', asset('frontend/akademicevre-logo-yeni.webp')) }}" sizes="32x32">
    <link rel="stylesheet" href="{{ asset('frontend/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('frontend/d0d9e587f2dcd61ea8f62f891716cc79.css') }}">
    {!! setting('tracking_script_head') !!}
</head>
<body>
    @include('layouts.frontend.includes.header')
    <main id="content">
        @yield('content')
    </main>
    @include('layouts.frontend.includes.footer')
    <script src="{{ asset('frontend/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/bootstrap.bundle.min.js') }}"></script>
    {!! setting('tracking_script_body') !!}
</body>
</html>
@endguest
