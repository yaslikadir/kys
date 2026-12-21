@extends('layouts.backend.admin')

@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xl px-4">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><i data-feather="settings"></i></div>
                        Site Ayarları
                    </h1>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-xl px-4 mt-4">
    <div class="row">
        <div class="col-xl-8">

            <!-- Başarı Mesajı -->
            @if(session('success'))
                <div class="alert alert-success alert-solid" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Ayarlar Formu Kartı -->
            <div class="card mb-4">
                <div class="card-header">Genel Ayarlar</div>
                <div class="card-body">
                    <form action="{{ route('settings.update') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="small mb-1" for="site_title">Site Başlığı</label>
                            <input class="form-control" id="site_title" name="site_title" type="text" placeholder="Sitenizin adını girin" value="{{ old('site_title', $setting->site_title ?? '') }}" />
                        </div>

                        <div class="mb-3">
                            <label class="small mb-1" for="site_description">Site Açıklaması (SEO)</label>
                            <input class="form-control" id="site_description" name="site_description" type="text" placeholder="Siteniz için kısa bir açıklama" value="{{ old('site_description', $setting->site_description ?? '') }}" />
                        </div>

                        <div class="row gx-3 mb-3">
                            <div class="col-md-6">
                                <label class="small mb-1" for="contact_email">İletişim E-Posta</label>
                                <input class="form-control" id="contact_email" name="contact_email" type="email" placeholder="ornek@akademi.com" value="{{ old('contact_email', $setting->contact_email ?? '') }}" />
                            </div>
                            <div class="col-md-6">
                                <label class="small mb-1" for="contact_phone">İletişim Telefonu</label>
                                <input class="form-control" id="contact_phone" name="contact_phone" type="text" placeholder="0555 555 55 55" value="{{ old('contact_phone', $setting->contact_phone ?? '') }}" />
                            </div>
                        </div>

                        <button class="btn btn-primary" type="submit">Ayarları Kaydet</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection