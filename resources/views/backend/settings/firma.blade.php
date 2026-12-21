@extends('backend.settings.layout')
@section('settings_title', 'Site Kimliği & Firma Bilgileri')
@section('settings_content')

    <!-- Firma Alt Grubu -->
    <h5 class="text-primary mb-3"><i data-feather="briefcase" class="me-2"></i>Kurumsal Firma Bilgileri</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-6">
            <label class="small mb-1">Firma Adı</label>
            <input class="form-control" type="text" name="company_name" value="{{ $settings['company_name'] ?? '' }}">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Ticari Unvan</label>
            <input class="form-control" type="text" name="company_title" value="{{ $settings['company_title'] ?? '' }}">
        </div>
    </div>
    <div class="row gx-3 mb-4">
        <div class="col-md-3">
            <label class="small mb-1">Kuruluş Yılı</label>
            <input class="form-control" type="number" name="foundation_year" value="{{ $settings['foundation_year'] ?? '' }}">
        </div>
        <div class="col-md-3">
            <label class="small mb-1">Vergi Dairesi</label>
            <input class="form-control" type="text" name="tax_office" value="{{ $settings['tax_office'] ?? '' }}">
        </div>
        <div class="col-md-3">
            <label class="small mb-1">Vergi Numarası</label>
            <input class="form-control" type="text" name="tax_number" value="{{ $settings['tax_number'] ?? '' }}">
        </div>
        <div class="col-md-3">
            <label class="small mb-1">MERSİS No</label>
            <input class="form-control" type="text" name="mersis_number" value="{{ $settings['mersis_number'] ?? '' }}">
        </div>
    </div>

    <!-- Marka & Logolar Alt Grubu (İleride dosya yükleme mantığıyla güncellenecek, şimdilik input) -->
    <h5 class="text-primary mb-3"><i data-feather="image" class="me-2"></i>Marka Materyalleri</h5>
    <div class="row gx-3 mb-4">
        <div class="col-md-6">
            <label class="small mb-1">Ana Logo Yolu / URL</label>
            <input class="form-control" type="text" name="logo_main" value="{{ $settings['logo_main'] ?? '' }}">
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Favicon Yolu / URL</label>
            <input class="form-control" type="text" name="favicon" value="{{ $settings['favicon'] ?? '' }}">
        </div>
    </div>

    <!-- Renkler Alt Grubu -->
    <h5 class="text-primary mb-3"><i data-feather="droplet" class="me-2"></i>Marka Renkleri</h5>
    <div class="row gx-3 mb-3">
        <div class="col-md-4">
            <label class="small mb-1">Ana Renk (Primary)</label>
            <input class="form-control form-control-color w-100" type="color" name="color_primary" value="{{ $settings['color_primary'] ?? '#0061f2' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">İkincil Renk (Secondary)</label>
            <input class="form-control form-control-color w-100" type="color" name="color_secondary" value="{{ $settings['color_secondary'] ?? '#6900c7' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Vurgu Rengi (Accent)</label>
            <input class="form-control form-control-color w-100" type="color" name="color_accent" value="{{ $settings['color_accent'] ?? '#f4a100' }}">
        </div>
    </div>
@endsection