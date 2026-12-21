@extends('layouts.backend.admin')

@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xl px-4">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><i data-feather="settings"></i></div>
                        Sistem Ayarları
                    </h1>
                </div>
            </div>
        </div>
    </div>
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
            <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                @foreach($tabs as $key => $title)
                    <a class="nav-link {{ $tab == $key ? 'active bg-primary' : 'text-dark' }} mb-2 shadow-sm bg-white" 
                       href="{{ route('settings.index', $key) }}">
                        {{ $title }}
                    </a>
                @endforeach
            </div>
        </div>
        
        <!-- SAĞ TARAF: FORM İÇERİĞİ -->
        <div class="col-lg-9">
            <div class="card shadow-sm">
                <div class="card-header">@yield('settings_title')</div>
                <div class="card-body">
                    <form action="{{ route('settings.update', $tab) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @yield('settings_content')
                        <hr>
                        <button class="btn btn-primary" type="submit">Değişiklikleri Kaydet</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection