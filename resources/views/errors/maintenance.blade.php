<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Kısa Bir Süreliğine Bakımdayız' }} | KysLab</title>
    <style>
        :root{--kys-green:#79b83f;--kys-ink:#18251e;--kys-paper:#f4f1e9;--kys-line:#d8d2c5}
        *{box-sizing:border-box}body{margin:0;min-height:100vh;background:var(--kys-paper);color:var(--kys-ink);font-family:Arial,sans-serif;display:grid;place-items:center;padding:24px}
        .maintenance{width:min(720px,100%);border:1px solid var(--kys-line);background:#fff;box-shadow:14px 14px 0 #dfe7d7;padding:clamp(28px,6vw,64px);position:relative;overflow:hidden}
        .maintenance:before{content:"";position:absolute;right:-50px;top:-50px;width:170px;height:170px;border:28px solid var(--kys-green);border-radius:50%;opacity:.18}
        .brand{font-size:12px;letter-spacing:.22em;font-weight:700;color:var(--kys-green);margin-bottom:48px}.eyebrow{font-size:13px;letter-spacing:.08em;text-transform:uppercase;color:#68736b}
        h1{font-size:clamp(32px,6vw,58px);line-height:1.02;max-width:590px;margin:12px 0 22px}.message{font-size:18px;line-height:1.7;color:#59645d;max-width:590px}.rule{width:72px;height:6px;background:var(--kys-green);margin-top:34px}
    </style>
</head>
<body>
    <main class="maintenance">
        <div class="brand">KYSLAB / SİSTEM NOTU</div>
        <div class="eyebrow">Planlı bakım çalışması</div>
        <h1>{{ $title ?? 'Kısa Bir Süreliğine Bakımdayız' }}</h1>
        <div class="message">{{ $message ?? 'Altyapı yenileme çalışmalarımız devam ediyor. Kısa süre içinde tekrar burada olacağız.' }}</div>
        @if(!empty($endTime))<p class="eyebrow" style="margin-top:30px">Tahmini dönüş: {{ $endTime }}</p>@endif
        <div class="rule"></div>
    </main>
</body>
</html>
