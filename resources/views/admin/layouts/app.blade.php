<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>@yield('title', 'Admin Paneli')</title>
        
        <link href="{{ asset('backend/css/styles.css') }}" rel="stylesheet" />
        <link rel="icon" type="image/x-icon" href="{{ asset('backend/assets/img/favicon.png') }}" />
        
        <script data-search-pseudo-elements defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/js/all.min.js" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.0/feather.min.js" crossorigin="anonymous"></script>
        
        @stack('css')
        @yield('styles')
    </head>
    <body class="nav-fixed">
        
        @include('admin.layouts.partials.navbar')
        
        <div id="layoutSidenav">
            
            @include('admin.layouts.partials.sidebar')
            
            <div id="layoutSidenav_content">
                <main>
                    @yield('content')
                </main>
                
                @include('admin.layouts.partials.footer')
                
            </div>
        </div>
        
        <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="{{ asset('backend/js/scripts.js') }}"></script>
        
        @stack('scripts')
        @yield('scripts')
    </body>
</html>