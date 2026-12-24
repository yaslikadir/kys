@extends('backend.settings.layout')
@section('settings_title', 'Analytics & İzleme (Tracking) Kodları')
@section('settings_content')

    <h5 class="text-primary mb-3"><i data-feather="pie-chart" class="me-2"></i>Ölçüm ve doğrulama kodları</h5>
    <div class="alert alert-info alert-solid mb-4">
        Kimlikleri kaydettiğinizde ilgili kodlar ziyaretçi sayfalarına otomatik eklenir. Google Tag Manager kullanıyorsanız GA4 kodunu ayrıca eklemeyin; çift ölçüm oluşmasını önlemek için GA4 kodu GTM varken doğrudan yüklenmez.
    </div>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">Google Analytics ID (G-XXXXX)</label>
            <input class="form-control" type="text" name="tracking_ga_id" value="{{ $settings['tracking_ga_id'] ?? '' }}" placeholder="Örn: G-123456789">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Google Tag Manager ID (GTM-XXXXX)</label>
            <input class="form-control" type="text" name="tracking_gtm_id" value="{{ $settings['tracking_gtm_id'] ?? '' }}">
        </div>
    </div>
    <div class="row gx-3 mb-4">
        <div class="col-md-6">
            <label class="small mb-1">Meta (Facebook) Pixel ID</label>
            <input class="form-control" type="text" name="tracking_pixel_id" value="{{ $settings['tracking_pixel_id'] ?? '' }}">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Google Search Console Doğrulama Kodu</label>
            <input class="form-control" type="text" name="tracking_gsc_code" value="{{ $settings['tracking_gsc_code'] ?? '' }}">
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="code" class="me-2"></i>Özel betikler</h5>
    <div class="alert alert-warning alert-solid mb-3">
        <i data-feather="alert-triangle" class="me-1"></i>
        Bu alanlara eklenecek kodlar doğrudan HTML içine render edilir. Microsoft Clarity, Hotjar veya özel JS kodlarınızı ( &lt;script&gt; etiketleriyle birlikte ) ekleyebilirsiniz.
    </div>
    
    <div class="mb-3">
        <label class="small mb-1">Head Bölümüne Eklenecek Kodlar ( &lt;head&gt;...&lt;/head&gt; arası )</label>
        <textarea class="form-control font-monospace" name="tracking_script_head" rows="4">{{ $settings['tracking_script_head'] ?? '' }}</textarea>
    </div>
    <div class="mb-3">
        <label class="small mb-1">Body Sonuna Eklenecek Kodlar ( &lt;/body&gt; etiketinden hemen önce )</label>
        <textarea class="form-control font-monospace" name="tracking_script_body" rows="4">{{ $settings['tracking_script_body'] ?? '' }}</textarea>
    </div>
@endsection
