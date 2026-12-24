<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Akademi Yönetim Paneli</title>
        <!-- CSS ve Favicon Yolları Güncellendi -->
        <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
        <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}" />
        <style>
            #layoutSidenav_content main { padding: 1.75rem 2.25rem 3rem; }
            #layoutSidenav_content main > .container,
            #layoutSidenav_content main > .container-fluid { padding-left: 0; padding-right: 0; }
            @media (max-width: 768px) {
                #layoutSidenav_content main { padding: 1.25rem 1rem 2rem; }
            }
        </style>
        <script data-search-pseudo-elements defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/js/all.min.js" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.0/feather.min.js" crossorigin="anonymous"></script>
    </head>
    <body class="nav-fixed">
        
        <!-- Üst Menü (Header) Dahil Ediliyor -->
        @include('layouts.backend.includes.header')

        <div id="layoutSidenav">
            
            <!-- Sol Menü (Sidebar) Dahil Ediliyor -->
            @include('layouts.backend.includes.sidebar')
            
            <div id="layoutSidenav_content">
                <main>
                    <!-- Değişen Sayfa İçerikleri Buraya Gelecek -->
                    @yield('content')
                </main>
                
                <!-- Alt Kısım (Footer) Dahil Ediliyor -->
                @include('layouts.backend.includes.footer')
                
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <!-- JS Yolu Güncellendi -->
        <script src="{{ asset('js/scripts.js') }}"></script>
    </body>
</html>
