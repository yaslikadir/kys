@extends('layouts.frontend.app')

@section('title', $page->meta_title ?: $page->title)
@section('meta_description', $page->meta_description)

@section('content')
    <!-- SAYFA ÜST BANNER (Page Header) -->
    <header class="page-header-banner position-relative d-flex align-items-center">
        <div class="page-header-overlay"></div>
        <div class="container position-relative" style="z-index: 2;">
            <h1 class="text-white fw-bold mb-0 page-title">{{ $page->title }}</h1>
        </div>
    </header>

    <!-- İLETİŞİM SAYFASI İÇERİĞİ -->
    <main class="container py-5 mt-3">
        <div class="row g-5">
            
            <!-- SOL SÜTUN: İletişim Bilgileri (Harita, Adres, Telefon) -->
            <div class="col-lg-5">
                <div class="contact-info-wrapper pe-lg-4">
                    <h3 class="mb-4 fw-bold" style="color: #263238;">Bize Ulaşın</h3>
                    <p class="text-muted mb-4">Akademi Çevre ile ilgili tüm soru, görüş ve geri bildirimleriniz için iletişim formunu doldurabilir veya aşağıdaki bilgilerden bize ulaşabilirsiniz.</p>
                    
                    <!-- Dinamik içerik varsa (sayfa oluşturucudan eklenenler) buraya basılır -->
                    @php $contactContent = $page->content ?? []; @endphp
                    @if(is_string($contactContent) && trim($contactContent) !== '')
                        <div class="page-dynamic-content mb-4">{!! $contactContent !!}</div>
                    @elseif(is_array($contactContent) && count($contactContent))
                        <div class="page-dynamic-content mb-4">
                            @include('frontend.pages.partials.content-blocks', ['blocks' => $contactContent])
                        </div>
                    @endif

                    <ul class="list-unstyled mt-5">
                        <li class="d-flex mb-4">
                            <div class="icon-box bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-map-marker-alt fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Merkez Ofis</h6>
                                <span class="text-muted">Orta Mahalle, Demokrasi Cd. No:92/1,<br> 34956 Tuzla/İstanbul</span>
                            </div>
                        </li>
                        <li class="d-flex mb-4">
                            <div class="icon-box bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-phone-alt fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Telefon</h6>
                                <span class="text-muted">0850 888 2845</span>
                            </div>
                        </li>
                        <li class="d-flex">
                            <div class="icon-box bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-envelope fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">E-Posta</h6>
                                <span class="text-muted">info@akademicevre.com</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- SAĞ SÜTUN: İletişim Formu -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <h4 class="mb-4 fw-bold">Mesaj Gönderin</h4>
                    <p class="text-muted mb-4">Bu formu bir sonraki adımda dinamik AJAX altyapısı ile kodlayacağız...</p>
                </div>
            </div>
            
        </div>
    </main>
@endsection

@push('styles')
<style>
    /* Banner CSS - Sol desen korunarak boyutlandırıldı */
    .page-header-banner { 
        min-height: 140px; 
        background: url('{{ asset('frontend/page_header.png') }}') left center / cover; 
        border-bottom: 3px solid #7DBA2B; 
    }
    .page-header-overlay { position:absolute; inset:0; background:rgba(0,0,0,.15); }
    .page-title { font-size:clamp(28px,4vw,36px); letter-spacing:1px; text-shadow:2px 2px 4px rgba(0,0,0,.5); }
    .icon-box i { color: #7DBA2B; }
</style>
@endpush