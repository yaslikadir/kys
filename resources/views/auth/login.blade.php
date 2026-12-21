<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Giriş Yap - Akademi</title>
    <!-- Css Yolları Bizim Sisteme Göre Ayarlandı -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}" />
    <script data-search-pseudo-elements defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/js/all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.0/feather.min.js"></script>
</head>
<body class="bg-primary">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container-xl px-4">
                    <div class="row justify-content-center">
                        <div class="col-lg-5">
                            <!-- Giriş Kartı Başlangıcı -->
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header justify-content-center"><h3 class="fw-light my-4">Akademi'ye Giriş</h3></div>
                                <div class="card-body">

                                    <!-- Breeze: Oturum Durum Mesajları -->
                                    <x-auth-session-status class="mb-4 text-success" :status="session('status')" />

                                    <!-- Breeze: Giriş Formu (POST metodu ve route) -->
                                    <form method="POST" action="{{ route('login') }}">
                                        @csrf

                                        <!-- E-Posta Alanı -->
                                        <div class="mb-3">
                                            <label class="small mb-1" for="email">E-Posta Adresi</label>
                                            <input class="form-control @error('email') is-invalid @enderror" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="E-posta adresinizi giriniz" />
                                            <!-- Hata Mesajı -->
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Şifre Alanı -->
                                        <div class="mb-3">
                                            <label class="small mb-1" for="password">Şifre</label>
                                            <input class="form-control @error('password') is-invalid @enderror" id="password" type="password" name="password" required autocomplete="current-password" placeholder="Şifrenizi giriniz" />
                                            <!-- Hata Mesajı -->
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Beni Hatırla -->
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" id="remember_me" type="checkbox" name="remember" />
                                                <label class="form-check-label" for="remember_me">Beni Hatırla</label>
                                            </div>
                                        </div>

                                        <!-- Butonlar ve Şifremi Unuttum -->
                                        <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                            @if (Route::has('password.request'))
                                                <a class="small" href="{{ route('password.request') }}">Şifremi Unuttum</a>
                                            @endif
                                            <button class="btn btn-primary" type="submit">Giriş Yap</button>
                                        </div>
                                    </form>

                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
        <div id="layoutAuthentication_footer">
            <footer class="footer-admin mt-auto footer-dark">
                <div class="container-xl px-4">
                    <div class="row">
                        <div class="col-md-6 small">Telif Hakkı &copy; Akademi {{ date('Y') }}</div>
                        <div class="col-md-6 text-md-end small">
                            <a href="#!">Gizlilik Politikası</a>
                            &middot;
                            <a href="#!">Şartlar &amp; Koşullar</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
</body>
</html>