<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>404 Sayfa Bulunamadı</title>
        
        <!-- SB Admin Pro CSS -->
        <link href="{{ asset('backend/css/styles.css') }}" rel="stylesheet" />
        <script data-search-pseudo-elements defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/js/all.min.js" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.0/feather.min.js" crossorigin="anonymous"></script>
    </head>
    <body class="bg-white">
        <div id="layoutError">
            <div id="layoutError_content">
                <main>
                    <div class="container-xl px-4">
                        <div class="row justify-content-center">
                            <div class="col-lg-6">
                                <div class="text-center mt-4">
                                    <!-- 404 Vektörel Görseli -->
                                    <img class="img-fluid p-4" src="{{ asset('backend/assets/img/illustrations/404-error.svg') }}" alt="404 Hata" />
                                    <p class="lead">Aradığınız sayfa bu sunucuda bulunamadı veya taşınmış olabilir.</p>
                                    
                                    <!-- Ana Sayfaya / Panele Dönüş Linki -->
                                    <a class="text-arrow-icon" href="{{ url('/') }}">
                                        <i class="ms-0 me-1" data-feather="arrow-left"></i>
                                        Ana Sayfaya Dön
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
            <div id="layoutError_footer">
                <footer class="footer-admin mt-auto footer-light">
                    <div class="container-xl px-4">
                        <div class="row">
                            <div class="col-md-6 small">Copyright &copy; akademicevre.com {{ date('Y') }}</div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="{{ asset('backend/js/scripts.js') }}"></script>
    </body>
</html>