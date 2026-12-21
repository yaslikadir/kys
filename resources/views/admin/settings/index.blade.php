@extends('admin.layouts.app')

@section('title', 'Sistem Ayarları')

@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xl px-4">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><i data-feather="settings"></i></div>
                        Sistem ve Çekirdek Ayarları
                    </h1>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-xl px-4 mt-4">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- Sekmeler -->
        <nav class="nav nav-borders" id="settingsTabs" role="tablist">
            <button class="nav-link active ms-0" id="nav-general-tab" data-bs-toggle="tab" data-bs-target="#nav-general" type="button" role="tab">Genel Ayarlar</button>
            <button class="nav-link" id="nav-seo-tab" data-bs-toggle="tab" data-bs-target="#nav-seo" type="button" role="tab">SEO & İzleme</button>
            <button class="nav-link" id="nav-mail-tab" data-bs-toggle="tab" data-bs-target="#nav-mail" type="button" role="tab">SMTP & Mail</button>
            <button class="nav-link" id="nav-api-tab" data-bs-toggle="tab" data-bs-target="#nav-api" type="button" role="tab">API & Anahtarlar</button>
        </nav>
        <hr class="mt-0 mb-4" />
        
        @if(session('success'))
            <div class="alert alert-success alert-icon mb-4" role="alert">
                <div class="alert-icon-aside"><i data-feather="check"></i></div>
                <div class="alert-icon-content">{{ session('success') }}</div>
            </div>
        @endif

        <div class="tab-content" id="nav-tabContent">
            
            <!-- 1. GENEL AYARLAR SEKME İÇERİĞİ -->
            <div class="tab-pane fade show active" id="nav-general" role="tabpanel">
                
                <!-- Site Kimliği Kartı -->
                <div class="card mb-4">
                    <div class="card-header">Site Kimliği</div>
                    <div class="card-body">
                        <div class="row gx-3 mb-3">
                            <div class="col-md-6">
                                <label class="small mb-1">Site Başlığı</label>
                                <input class="form-control" name="site_name" type="text" value="{{ $general->site_name ?? '' }}" />
                            </div>
                            <div class="col-md-6">
                                <label class="small mb-1">Slogan</label>
                                <input class="form-control" name="site_tagline" type="text" value="{{ $general->site_tagline ?? '' }}" placeholder="Birkaç sözcükle bu sitenin ne ile ilgili olduğunu açıklayın." />
                            </div>
                        </div>
                        
                        <div class="row gx-3 mb-3">
                            <div class="col-md-6">
                                <label class="small mb-1">Site Adresi (URL)</label>
                                <input class="form-control" name="site_url" type="url" value="{{ $general->site_url ?? '' }}" />
                            </div>
                            <div class="col-md-6">
                                <label class="small mb-1">Yönetim E-posta Adresi</label>
                                <input class="form-control" name="admin_email" type="email" value="{{ $general->admin_email ?? '' }}" />
                                <div class="small text-muted mt-1">Yönetim işlemleri için bu adres kullanılıyor.</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="small mb-1">Site Simgesi (Favicon)</label>
                            @if(!empty($general->site_icon))
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $general->site_icon) }}" alt="Site Icon" style="max-height: 50px;" class="rounded border p-1">
                                </div>
                            @endif
                            <input class="form-control" name="site_icon" type="file" accept="image/png, image/jpeg, image/x-icon" />
                            <div class="small text-muted mt-1">Kare olmalı ve en az 512 x 512 piksel olmalıdır.</div>
                        </div>
                    </div>
                </div>

                <!-- Bölgesel Ayarlar Kartı -->
                <div class="card mb-4">
                    <div class="card-header">Bölgesel Ayarlar</div>
                    <div class="card-body">
                        <div class="row gx-3 mb-3">
                            <div class="col-md-6">
                                <label class="small mb-1">Site Dili</label>
                                <select class="form-select" name="default_lang">
                                    <option value="tr" {{ ($general->default_lang ?? '') == 'tr' ? 'selected' : '' }}>Türkçe</option>
                                    <option value="en" {{ ($general->default_lang ?? '') == 'en' ? 'selected' : '' }}>İngilizce</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="small mb-1">Saat Dilimi</label>
                                <select class="form-select" name="timezone">
                                    <option value="UTC+3" {{ ($general->timezone ?? '') == 'UTC+3' ? 'selected' : '' }}>İstanbul (UTC+3)</option>
                                    <option value="UTC+0" {{ ($general->timezone ?? '') == 'UTC+0' ? 'selected' : '' }}>Londra (UTC+0)</option>
                                </select>
                            </div>
                        </div>

                        <div class="row gx-3 mb-3">
                            <div class="col-md-6">
                                <label class="small mb-1">Tarih Biçimi</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="date_format" value="j F Y" id="df1" {{ ($general->date_format ?? '') == 'j F Y' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="df1">{{ date('j F Y') }} <span class="text-muted small">(j F Y)</span></label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="date_format" value="Y-m-d" id="df2" {{ ($general->date_format ?? '') == 'Y-m-d' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="df2">{{ date('Y-m-d') }} <span class="text-muted small">(Y-m-d)</span></label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="date_format" value="d/m/Y" id="df3" {{ ($general->date_format ?? '') == 'd/m/Y' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="df3">{{ date('d/m/Y') }} <span class="text-muted small">(d/m/Y)</span></label>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="small mb-1">Saat Biçimi</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="time_format" value="H:i" id="tf1" {{ ($general->time_format ?? '') == 'H:i' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="tf1">{{ date('H:i') }} <span class="text-muted small">(H:i)</span></label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="time_format" value="g:i a" id="tf2" {{ ($general->time_format ?? '') == 'g:i a' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="tf2">{{ date('g:i a') }} <span class="text-muted small">(g:i a)</span></label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="small mb-1">Hafta Başlangıcı</label>
                            <select class="form-select w-auto" name="week_starts_on">
                                <option value="1" {{ ($general->week_starts_on ?? '') == '1' ? 'selected' : '' }}>Pazartesi</option>
                                <option value="0" {{ ($general->week_starts_on ?? '') == '0' ? 'selected' : '' }}>Pazar</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Kalıcı Bağlantı Ayarları Kartı -->
                <div class="card mb-4">
                    <div class="card-header">Kalıcı Bağlantı Ayarları</div>
                    <div class="card-body">
                        <p class="small text-muted">Özel adres yapıları bağlantılarınızın estetiğini, kullanılabilirliğini ve ileriye dönük uyumluluğunu artırır.</p>
                        
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="permalink_structure" value="?p=123" id="pl1" {{ ($general->permalink_structure ?? '') == '?p=123' ? 'checked' : '' }}>
                            <label class="form-check-label" for="pl1">Düz <br><code class="small text-muted">{{ $general->site_url ?? '' }}/?p=123</code></label>
                        </div>
                        
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="permalink_structure" value="/%year%/%monthnum%/%postname%/" id="pl2" {{ ($general->permalink_structure ?? '') == '/%year%/%monthnum%/%postname%/' ? 'checked' : '' }}>
                            <label class="form-check-label" for="pl2">Ay ve ad <br><code class="small text-muted">{{ $general->site_url ?? '' }}/{{ date('Y/m') }}/ornek-yazi/</code></label>
                        </div>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="permalink_structure" value="/%postname%/" id="pl3" {{ ($general->permalink_structure ?? '') == '/%postname%/' ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="pl3">Yazı adı (Tavsiye Edilen) <br><code class="small text-muted">{{ $general->site_url ?? '' }}/ornek-yazi/</code></label>
                        </div>
                    </div>
                </div>

            </div>

            <!-- 2. SEO AYARLARI -->
            <div class="tab-pane fade" id="nav-seo" role="tabpanel">
                <div class="card mb-4">
                    <div class="card-header">Arama Motoru Optimizasyonu</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="small mb-1">Varsayılan Meta Başlığı (Title)</label>
                            <input class="form-control" name="meta_title" type="text" value="{{ $seo->meta_title ?? '' }}" />
                        </div>
                        <div class="mb-3">
                            <label class="small mb-1">Meta Açıklaması (Description)</label>
                            <textarea class="form-control" name="meta_description" rows="3">{{ $seo->meta_description ?? '' }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="small mb-1">Google Analytics (G-XXXXX)</label>
                            <input class="form-control" name="google_analytics" type="text" value="{{ $seo->google_analytics ?? '' }}" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. MAIL AYARLARI -->
            <div class="tab-pane fade" id="nav-mail" role="tabpanel">
                <div class="card mb-4">
                    <div class="card-header">SMTP Sunucu Yapılandırması</div>
                    <div class="card-body">
                        <div class="row gx-3 mb-3">
                            <div class="col-md-4">
                                <label class="small mb-1">Mailer</label>
                                <input class="form-control" name="mail_mailer" type="text" value="{{ $mail->mail_mailer ?? '' }}" />
                            </div>
                            <div class="col-md-5">
                                <label class="small mb-1">Mail Host</label>
                                <input class="form-control" name="mail_host" type="text" value="{{ $mail->mail_host ?? '' }}" />
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Port</label>
                                <input class="form-control" name="mail_port" type="number" value="{{ $mail->mail_port ?? '' }}" />
                            </div>
                        </div>
                        <div class="row gx-3 mb-3">
                            <div class="col-md-6">
                                <label class="small mb-1">Kullanıcı Adı</label>
                                <input class="form-control" name="mail_username" type="text" value="{{ $mail->mail_username ?? '' }}" />
                            </div>
                            <div class="col-md-6">
                                <label class="small mb-1">Şifre</label>
                                <input class="form-control" name="mail_password" type="password" value="{{ $mail->mail_password ?? '' }}" />
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="small mb-1">Gönderici Adresi (From Address)</label>
                            <input class="form-control" name="mail_from_address" type="email" value="{{ $mail->mail_from_address ?? '' }}" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. API AYARLARI -->
            <div class="tab-pane fade" id="nav-api" role="tabpanel">
                <div class="card mb-4">
                    <div class="card-header">Harici Servisler & API</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="small mb-1">Google Maps API Key</label>
                            <input class="form-control" name="google_maps_key" type="text" value="{{ $api->google_maps_key ?? '' }}" />
                        </div>
                        <div class="row gx-3 mb-3">
                            <div class="col-md-6">
                                <label class="small mb-1">reCAPTCHA Site Key</label>
                                <input class="form-control" name="recaptcha_site_key" type="text" value="{{ $api->recaptcha_site_key ?? '' }}" />
                            </div>
                            <div class="col-md-6">
                                <label class="small mb-1">reCAPTCHA Secret Key</label>
                                <input class="form-control" name="recaptcha_secret_key" type="password" value="{{ $api->recaptcha_secret_key ?? '' }}" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <button class="btn btn-primary mt-2 mb-5" type="submit">
            <i class="me-1" data-feather="save"></i> Tüm Ayarları Kaydet
        </button>
    </form>
</div>
@endsection