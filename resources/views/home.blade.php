@extends('layouts.frontend.app')

@section('content')
<div data-elementor-type="wp-page" class="elementor elementor-16">

    <!-- Hakkımızda / Afiş Alanı -->
    <div class="elementor-element e-flex e-con-boxed e-con e-parent mt-5">
        <div class="e-con-inner">
            <div class="elementor-element e-con-full e-flex e-con e-child">
                <div class="elementor-widget-container">
                    <img width="1230" height="700" src="{{ asset('frontend/yilinda-770-x-433-piksel-1230-x-700-piksel.jpg') }}" class="attachment-full" alt="Yılında">
                </div>
            </div>
            <div class="elementor-element e-con-full e-flex e-con e-child">
                <div class="elementor-widget-container">
                    <img width="800" height="455" src="{{ asset('frontend/doa_-1024x583.png') }}" class="attachment-large" alt="Doa">
                </div>
            </div>
        </div>
    </div>

    <!-- Slogan Alanı -->
    <div class="elementor-element e-flex e-con-boxed e-con e-parent mt-5 mb-5 text-center">
        <div class="e-con-inner">
            <h4 class="elementor-heading-title text-muted">#işinucundagelecekvar</h4>
            <h2 class="elementor-heading-title" style="color: #066aab; font-weight: bold;">Atıkları ayrıştır, Sürdürülebilir bir dünya yarat!</h2>
        </div>
    </div>

    <!-- İkonlu Kutu ve Görseller -->
    <div class="elementor-element e-flex e-con-boxed e-con e-parent mt-5">
        <div class="e-con-inner" style="display:flex; gap:30px;">
            <div class="elementor-element e-con-full e-flex e-con e-child text-center">
                <i class="fas fa-seedling fa-3x" style="color:#27ae60; margin-bottom:15px;"></i>
                <h3>Sürdürülebilirlik</h3>
                <p>Kaynak Kullanımını azaltarak, Sürdürülebilir yaşamı mümkün kılacak projeler ve süreçler tasarlıyoruz.</p>
            </div>
            <div class="elementor-element e-con-full e-flex e-con e-child text-center">
                <img width="300" src="{{ asset('frontend/sifir_atik_logo-1-300x146.png') }}" alt="Sıfır Atık" style="margin-bottom:15px;">
                <p>Sıfır Atık 21. yüzyıl felsefesi ve tasarım ilkesidir. Toplumun kaynak akışına "bütün bir sistem" olarak yaklaşır.</p>
            </div>
            <div class="elementor-element e-con-full e-flex e-con e-child text-center">
                <img width="250" src="{{ asset('frontend/atik_mavi.png') }}" alt="Atık Mavi" style="margin-bottom:15px;">
                <p>Denizlerimizin ve kıyılarımızın kirlenmesini önlemeye, döngüsel ekonomiye destek olmaya söz veriyoruz.</p>
            </div>
        </div>
    </div>

    <!-- Markalar / Partnerler Carousel -->
    <div class="elementor-element e-flex e-con-boxed e-con e-parent mt-5 mb-5 pt-5 pb-5" style="background:#f9f9f9;">
        <div class="e-con-inner text-center">
            <h3 class="mb-4">Üyesi Olduğumuz Kurum ve Platformlar</h3>
            <div style="display: flex; justify-content: center; gap: 40px; flex-wrap: wrap; align-items: center;">
                <img src="{{ asset('frontend/tmm-1.png') }}" alt="TMM" style="max-height: 60px;">
                <img src="{{ asset('frontend/tobb.jpg') }}" alt="TOBB" style="max-height: 60px;">
                <img src="{{ asset('frontend/tudam-1.png') }}" alt="TUDAM" style="max-height: 60px;">
                <img src="{{ asset('frontend/un-global-1.png') }}" alt="UN Global" style="max-height: 60px;">
                <img src="{{ asset('frontend/final-1.png') }}" alt="Final" style="max-height: 60px;">
                <img src="{{ asset('frontend/3-tumakuder-min-1.png') }}" alt="Tumakuder" style="max-height: 60px;">
                <img src="{{ asset('frontend/4-akuder-min-1.png') }}" alt="Akuder" style="max-height: 60px;">
                <img src="{{ asset('frontend/GDK-1.png') }}" alt="GDK" style="max-height: 60px;">
                <img src="{{ asset('frontend/igedder-1-1.png') }}" alt="Igedder" style="max-height: 60px;">
                <img src="{{ asset('frontend/skd-turkiye-logo-1.png') }}" alt="SKD" style="max-height: 60px;">
                <img src="{{ asset('frontend/Silver-Member-of-ISWA-Logo-1.jpg') }}" alt="ISWA" style="max-height: 60px;">
            </div>
        </div>
    </div>

    <!-- Atık Kodu Sorgulama Formu -->
    <div class="elementor-element e-flex e-con-boxed e-con e-parent mt-5 mb-5">
        <div class="e-con-inner">
            <div class="atik-sorgu-container">
                <div class="atik-sorgu-baslik text-center">
                    <h2>Atık Kodu Sorgulama</h2>
                    <p>Atığınızın tanımını ve kodunu öğrenmek için aşağıdan arama yapabilirsiniz.</p>
                </div>
                <div class="atik-sorgu-wrapper mt-3">
                    <form action="{{ url('/atik-kodlari') }}" method="GET" class="atik-input-group" style="display:flex; border:1px solid #ddd; border-radius:50px; padding:5px; background:#fff;">
                        <i class="fas fa-search atik-icon" style="padding: 15px;"></i>
                        <input type="text" name="atik_kodu" id="atik-kodu-input" placeholder="Atık kodunu giriniz (Örn: 01 01 01)" style="flex:1; border:none; outline:none;" required>
                        <button type="submit" id="atik-ara-btn" style="background:#27ae60; color:#fff; border:none; padding:10px 30px; border-radius:40px; cursor:pointer;">ARA</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection