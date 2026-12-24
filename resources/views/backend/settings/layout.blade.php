@extends('layouts.backend.admin')

@section('content')
<style>
    :root{--kys-green:#79b83f;--kys-green-dark:#477a2f;--kys-ink:#1d2a22;--kys-paper:#f3f1eb;--kys-line:#d9ded6}
    .kys-settings-page{background:var(--kys-paper);min-height:calc(100vh - 70px);padding-bottom:3rem}
    .kys-settings-header{border-bottom:1px solid var(--kys-line);background:#fbfaf7!important}
    .kys-settings-header .page-header-title{color:var(--kys-ink);letter-spacing:-.02em}
    .kys-settings-header .page-header-icon{color:var(--kys-green-dark)}
    .kys-settings-mark{font-size:.7rem;letter-spacing:.18em;color:var(--kys-green-dark);font-weight:700;margin-bottom:.35rem}
    .kys-settings-nav{position:sticky;top:88px}
    .kys-settings-nav .nav-link{position:relative;border:1px solid #e1e5df;border-left:4px solid transparent;border-radius:0 8px 8px 0!important;background:#fff!important;color:#314139!important;padding:.78rem 1rem;margin-bottom:.55rem!important;box-shadow:0 3px 10px rgba(40,55,45,.06)!important;transition:all .18s ease}
    .kys-settings-nav .nav-link:hover{border-left-color:#b7d69b;transform:translateX(3px);color:var(--kys-green-dark)!important}
    .kys-settings-nav .nav-link.active{background:var(--kys-green)!important;border-color:var(--kys-green)!important;border-left-color:var(--kys-green-dark)!important;color:#fff!important;font-weight:700;box-shadow:5px 5px 0 rgba(71,122,47,.16)!important;transform:translateX(5px)}
    .kys-settings-card{border:1px solid var(--kys-line)!important;border-radius:12px!important;overflow:hidden;box-shadow:0 10px 28px rgba(47,63,52,.08)!important}
    .kys-settings-card>.card-header{background:#fbfaf7;border-bottom:3px solid var(--kys-green);color:var(--kys-green-dark);font-weight:700;padding:1.05rem 1.35rem}
    .kys-settings-card>.card-body{background:#fff;padding:1.35rem}
    .kys-settings-card .btn-primary{background:var(--kys-green-dark);border-color:var(--kys-green-dark)}
    .kys-settings-card .btn-primary:hover{background:#355c25;border-color:#355c25}
</style>
<div class="kys-settings-page">
<header class="kys-settings-header page-header page-header-compact page-header-light mb-0">
    <div class="container-xl px-4"><div class="pt-3 pb-2"><div class="kys-settings-mark">KYSLAB / AYAR MERKEZİ</div><h1 class="page-header-title mb-2"><div class="page-header-icon"><i data-feather="settings"></i></div>Sistem Ayarları</h1></div></div>
</header>
<div class="container-xl px-4 mt-4">
    
    @if(session('success'))
        <div class="alert alert-success alert-solid mb-4" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <!-- İÇ SOL MENÜ -->
        <div class="col-lg-3 mb-4">
            <div class="nav flex-column nav-pills kys-settings-nav" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                @foreach($tabs as $key => $title)
                    <a class="nav-link {{ $tab == $key ? 'active' : '' }}"
                       href="{{ route('settings.index', $key) }}">
                        {{ $title }}
                    </a>
                @endforeach
            </div>
        </div>
        
        <!-- SAĞ TARAF: FORM İÇERİĞİ -->
        <div class="col-lg-9">
            <div class="card kys-settings-card">
                <div class="card-header">@yield('settings_title')</div>
                <div class="card-body">
                    @if($tab === 'kullanici')
                        @yield('settings_content')
                    @else
                        <form action="{{ route('settings.update', $tab) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @yield('settings_content')
                            <hr>
                            <button class="btn btn-primary" type="submit">Değişiklikleri Kaydet</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
