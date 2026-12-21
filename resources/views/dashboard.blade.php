@extends('layouts.backend.admin')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="activity"></i></div>
                            Akademi Yönetim Paneli
                        </h1>
                        <!-- Giriş yapan kullanıcının adını dinamik olarak ekledik -->
                        <div class="page-header-subtitle">{{ setting('company_name', 'Akademi Varsayılan Şirket') }} hoş geldiniz, {{ Auth::user()->name }}!  </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Ana Sayfa İçeriği -->
    <div class="container-xl px-4 mt-n10">
        <div class="row">
            <!-- Sol Taraf: Sistem Özeti Kartı -->
            <div class="col-lg-8 mb-4">
                <div class="card h-100">
                    <div class="card-header">Sistem Özeti</div>
                    <div class="card-body">
                        <p>Buradan sitenizin temel ayarlarını ve içeriklerini yönetebilirsiniz.</p>
                        <p class="mb-0 text-muted">Şu anki aşamada şablonumuzun parçalama işlemlerini başarıyla tamamladık ve backend klasör altyapısını kurduk. Bir sonraki adımda sistem ayarları için veritabanına veri girmeyi (CRUD) yapacağız.</p>
                    </div>
                </div>
            </div>
            
            <!-- Sağ Taraf: Temsili İstatistik Kartı -->
            <div class="col-lg-4 mb-4">
                <div class="card bg-primary text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">Sistemdeki Kullanıcı</div>
                                <div class="text-lg fw-bold">1</div>
                            </div>
                            <i class="feather-xl text-white-50" data-feather="users"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="#!">Kullanıcıları Yönet</a>
                        <div class="text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
@endsection