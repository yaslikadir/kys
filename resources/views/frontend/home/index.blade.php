@extends('frontend.layouts.app')

@section('content')
<div data-elementor-type="wp-page" data-elementor-id="16" class="elementor elementor-16" data-elementor-post-type="page">
    
   <!-- 1. YENİ PROFESYONEL SLIDER ALANI (MetaSlider) -->
    <div class="elementor-element elementor-element-1427ba5 e-con-full e-flex e-con e-parent e-lazyloaded" data-id="1427ba5" data-element_type="container" data-e-type="container">
        
        @php
            // Veritabanından 'anasayfa' slug değerine sahip slider'ı slaytlarıyla birlikte çekiyoruz
            $sliderData = \App\Models\Slider::with(['slides' => function($query) {
                $query->orderBy('sort_order', 'asc');
            }])->where('slug', 'akademi')->where('is_active', true)->first();
        @endphp

        @if($sliderData)
            <!-- Component'e veritabanından çektiğimiz veriyi manuel olarak paslıyoruz -->
            @include('components.slider', ['slider' => $sliderData])
        @else
            <!-- Geliştirme aşaması için uyarı (Canlıda kaldırılabilir) -->
            <div class="alert alert-warning text-center w-100 my-4" style="z-index: 99;">
                "anasayfa" slug değerine sahip aktif bir slider bulunamadı. Lütfen yönetim panelinden slug değerini kontrol edin.
            </div>
        @endif
        
    </div>

    <!-- 2. İKONLU SÜRDÜRÜLEBİLİRLİK ALANI -->
    <div class="elementor-element elementor-element-3fe22de e-flex e-con-boxed e-con e-parent" data-id="3fe22de" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
       <div class="e-con-inner">
            <!-- Sürdürülebilirlik İkon Box -->
            <!-- ... -->
       </div>
    </div>

    <!-- 3. ATIK SORGULAMA FORMU -->
    <div class="elementor-element elementor-element-68e3235 e-flex e-con-boxed e-con e-parent" data-id="68e3235" data-element_type="container" data-e-type="container">
        <div class="e-con-inner">
            <div class="elementor-element elementor-element-13a4611 elementor-widget elementor-widget-html" data-id="13a4611" data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
                <div class="elementor-widget-container">
                    <div class="atik-sorgu-baslik">
                        <h2>Atık Kodu Sorgulama</h2>
                        <p>Atığınızın tanımını ve kodunu öğrenmek için aşağıdan arama yapabilirsiniz.</p>
                    </div>
                </div>
            </div>
            
            <div class="elementor-element elementor-element-1affb8f elementor-widget elementor-widget-html" data-id="1affb8f" data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
                <div class="elementor-widget-container">
                    <div class="atik-sorgu-container">
                        <div class="atik-sorgu-wrapper">
                            <div class="atik-input-group">
                                <i class="fas fa-search atik-icon"></i>
                                <input type="text" id="atik-kodu-input" placeholder="Atık kodunu giriniz (Örn: 01 01 01)" aria-label="Atık Kodu Sorgula">
                                <button type="button" id="atik-ara-btn">ARA</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection