@extends('admin.layouts.app')

@section('title', 'Yönetim Paneli - Ana Sayfa')

@section('content')
<header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
    <div class="container-xl px-4">
        <div class="page-header-content pt-4">
            <div class="row align-items-center justify-content-between">
                <div class="col-auto mt-4">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><i data-feather="activity"></i></div>
                        Dashboard
                    </h1>
                    <div class="page-header-subtitle">Yönetim paneline hoş geldiniz, {{ Auth::user()->name }}!</div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Ana İçerik -->
<div class="container-xl px-4 mt-n10">
    <div class="row">
        <div class="col-xl-4 mb-4">
            <!-- Örnek Bir Kart (İstatistik) -->
            <div class="card lift h-100">
                <div class="card-body d-flex justify-content-center flex-column">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="me-3">
                            <i class="feather-xl text-primary mb-3" data-feather="users"></i>
                            <h5>Toplam Kullanıcı</h5>
                            <div class="text-muted small">Sisteme kayıtlı aktif kullanıcılar</div>
                        </div>
                        <h2 class="text-primary">12</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection