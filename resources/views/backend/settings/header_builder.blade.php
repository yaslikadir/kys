@extends('backend.settings.layout')
@section('settings_title', 'Gelişmiş Header (Üst Bilgi) Özelleştirici')
@section('settings_content')

    <!-- CANLI ÖNİZLEME EKRANI -->
    <div class="card mb-4 border-0 shadow-sm" style="overflow: hidden;">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span><i data-feather="eye" class="me-2"></i> Canlı Önizleme Simülasyonu</span>
            <span class="badge bg-success">Canlı</span>
        </div>
        <div class="card-body p-0" style="background: #f8f9fa;">
            <div id="live-preview-container" style="transition: all 0.3s ease;">
                <div id="live-preview-row" class="row w-100 m-0 align-items-center" style="min-height: 80px;">
                    <!-- JS ile dinamik dolacak -->
                </div>
            </div>
        </div>
    </div>

    <!-- TASARIM VE TİPOGRAFİ AYARLARI -->
    <!-- TASARIM AYARLARI -->
    <h5 class="text-primary mb-3"><i data-feather="droplet" class="me-2"></i>Tasarım & Stil Ayarları</h5>
    <div class="row gx-3 mb-4">
        <div class="col-md-2">
            <label class="small mb-1">Arka Plan</label>
            <input type="color" name="header_bg_color" id="bg_color" class="form-control form-control-color w-100 preview-trigger" value="{{ $settings['header_bg_color'] ?? '#ffffff' }}">
        </div>
        <div class="col-md-2">
            <label class="small mb-1">Yazı Rengi</label>
            <input type="color" name="header_text_color" id="text_color" class="form-control form-control-color w-100 preview-trigger" value="{{ $settings['header_text_color'] ?? '#333333' }}">
        </div>
        <div class="col-md-2">
            <label class="small mb-1">Hover Rengi</label>
            <input type="color" name="header_hover_color" id="hover_color" class="form-control form-control-color w-100" value="{{ $settings['header_hover_color'] ?? '#27ae60' }}">
        </div>
        <div class="col-md-3">
            <label class="small mb-1">Üst/Alt Boşluk (px)</label>
            <input type="number" name="header_padding" id="header_padding" class="form-control preview-trigger" value="{{ $settings['header_padding'] ?? '15' }}" placeholder="Örn: 10">
        </div>
        <div class="col-md-3">
            <label class="small mb-1">Konteyner Tipi</label>
            <select name="header_container_type" id="container_type" class="form-select preview-trigger">
                <option value="container" {{ ($settings['header_container_type'] ?? '') == 'container' ? 'selected' : '' }}>Kutulu (Ortada)</option>
                <option value="container-fluid" {{ ($settings['header_container_type'] ?? '') == 'container-fluid' ? 'selected' : '' }}>Tam Genişlik</option>
            </select>
        </div>
    </div>

    <h5 class="text-primary mb-3"><i data-feather="type" class="me-2"></i>Tipografi (Yazı) Ayarları</h5>
    <div class="row gx-3 mb-4">
        <div class="col-md-4">
            <label class="small mb-1">Yazı Fontu (Google Fonts)</label>
            <select name="header_font_family" id="font_family" class="form-select preview-trigger">
                <option value="inherit" {{ ($settings['header_font_family'] ?? '') == 'inherit' ? 'selected' : '' }}>Tema Varsayılanı</option>
                <option value="'Roboto', sans-serif" {{ ($settings['header_font_family'] ?? '') == "'Roboto', sans-serif" ? 'selected' : '' }}>Roboto</option>
                <option value="'Montserrat', sans-serif" {{ ($settings['header_font_family'] ?? '') == "'Montserrat', sans-serif" ? 'selected' : '' }}>Montserrat</option>
                <option value="'Open Sans', sans-serif" {{ ($settings['header_font_family'] ?? '') == "'Open Sans', sans-serif" ? 'selected' : '' }}>Open Sans</option>
                <option value="'Poppins', sans-serif" {{ ($settings['header_font_family'] ?? '') == "'Poppins', sans-serif" ? 'selected' : '' }}>Poppins</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Yazı Boyutu (px)</label>
            <input type="number" name="header_font_size" id="font_size" class="form-control preview-trigger" value="{{ $settings['header_font_size'] ?? '15' }}">
        </div>
        <div class="col-md-4">
            <label class="small mb-1">Yazı Kalınlığı</label>
            <select name="header_font_weight" id="font_weight" class="form-select preview-trigger">
                <option value="400" {{ ($settings['header_font_weight'] ?? '') == '400' ? 'selected' : '' }}>Normal (400)</option>
                <option value="500" {{ ($settings['header_font_weight'] ?? '') == '500' ? 'selected' : '' }}>Orta (500)</option>
                <option value="600" {{ ($settings['header_font_weight'] ?? '') == '600' ? 'selected' : '' }}>Yarı Kalın (600)</option>
                <option value="700" {{ ($settings['header_font_weight'] ?? '') == '700' ? 'selected' : '' }}>Kalın (700)</option>
            </select>
        </div>
    </div>

    <hr class="mb-4">

    <!-- IZGARA YAPISI -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="text-primary m-0"><i data-feather="layout" class="me-2"></i>Sütun (Grid) Yapılandırması</h5>
        <div class="h6 m-0">Toplam Genişlik: <span id="total-width" class="fw-bold">0</span> <small class="text-muted">/ 12</small></div>
    </div>

    @php
        $headerLayout = json_decode($settings['header_layout'] ?? '[]', true);
        if(!is_array($headerLayout))$headerLayout = [];
    @endphp

    <div id="header-columns-container">
        @foreach($headerLayout as $index =>$col)
            <div class="card mb-3 border-start-lg border-start-primary column-item">
                <div class="card-body">
                    <div class="row gx-3 align-items-center">
                        <div class="col-md-2">
                            <label class="small mb-1">Genişlik</label>
                            <select name="header_layout[{{ $index }}][width]" class="form-select width-select preview-trigger">
                                @for($i=1; $i<=12; $i++)
                                    <option value="{{ $i }}" {{ $col['width'] == $i ? 'selected' : '' }}>col-{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="small mb-1">Hizalama</label>
                            <select name="header_layout[{{ $index }}][align]" class="form-select align-select preview-trigger">
                                <option value="start" {{ ($col['align'] ?? 'start') == 'start' ? 'selected' : '' }}>Sola Hizala</option>
                                <option value="center" {{ ($col['align'] ?? 'start') == 'center' ? 'selected' : '' }}>Ortala</option>
                                <option value="end" {{ ($col['align'] ?? 'start') == 'end' ? 'selected' : '' }}>Sağa Hizala</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="small mb-1">İçerik Türü</label>
                            <select name="header_layout[{{ $index }}][type]" class="form-select type-select preview-trigger" onchange="toggleWidgetContent(this)">
                                <option value="logo" {{ $col['type'] == 'logo' ? 'selected' : '' }}>Sistem Logosu</option>
                                <option value="menu" {{ $col['type'] == 'menu' ? 'selected' : '' }}>Menü</option>
                                <option value="html" {{ $col['type'] == 'html' ? 'selected' : '' }}>Özel HTML/Görsel</option>
                            </select>
                        </div>
                        <div class="col-md-4 widget-content-area">
                            <div class="menu-selection" style="display: {{ $col['type'] == 'menu' ? 'block' : 'none' }};">
                                <label class="small mb-1">Hangi Menü?</label>
                                <select name="header_layout[{{ $index }}][menu_id]" class="form-select preview-trigger">
                                    <option value="header" {{ ($col['menu_id'] ?? '') == 'header' ? 'selected' : '' }}>Header Menü</option>
                                </select>
                            </div>
                            <div class="html-selection" style="display: {{ $col['type'] == 'html' ? 'block' : 'none' }};">
                                <label class="small mb-1">HTML / Resim Kodu</label>
                                <textarea name="header_layout[{{ $index }}][html]" class="form-control font-monospace preview-trigger html-input" rows="1">{{ $col['html'] ?? '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-1 text-end mt-4">
                            <button type="button" class="btn btn-danger btn-icon" onclick="this.closest('.column-item').remove(); updatePreview();"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <button type="button" class="btn btn-outline-primary" onclick="addColumn()"><i data-feather="plus" class="me-2"></i> Yeni Sütun Ekle</button>

    <script>
        let colIndex = {{ count($headerLayout) }};
        
        function addColumn() {
            let container = document.getElementById('header-columns-container');
            let html = `
            <div class="card mb-3 border-start-lg border-start-primary column-item">
                <div class="card-body">
                    <div class="row gx-3 align-items-center">
                        <div class="col-md-2">
                            <label class="small mb-1">Genişlik</label>
                            <select name="header_layout[${colIndex}][width]" class="form-select width-select preview-trigger">
                                <option value="2">col-2</option><option value="3">col-3</option><option value="4">col-4</option>
                                <option value="6">col-6</option><option value="8">col-8</option><option value="12">col-12</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="small mb-1">Hizalama</label>
                            <select name="header_layout[${colIndex}][align]" class="form-select align-select preview-trigger">
                                <option value="start">Sola Hizala</option>
                                <option value="center">Ortala</option>
                                <option value="end">Sağa Hizala</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="small mb-1">İçerik Türü</label>
                            <select name="header_layout[${colIndex}][type]" class="form-select type-select preview-trigger" onchange="toggleWidgetContent(this)">
                                <option value="logo">Sistem Logosu</option>
                                <option value="menu">Menü</option>
                                <option value="html">Özel HTML/Görsel</option>
                            </select>
                        </div>
                        <div class="col-md-4 widget-content-area">
                            <div class="menu-selection" style="display:none;">
                                <label class="small mb-1">Hangi Menü?</label>
                                <select name="header_layout[${colIndex}][menu_id]" class="form-select"><option value="header">Header Menü</option></select>
                            </div>
                            <div class="html-selection" style="display:none;">
                                <label class="small mb-1">HTML / Resim Kodu</label>
                                <textarea name="header_layout[${colIndex}][html]" class="form-control font-monospace preview-trigger html-input" rows="1"></textarea>
                            </div>
                        </div>
                        <div class="col-md-1 text-end mt-4">
                            <button type="button" class="btn btn-danger btn-icon" onclick="this.closest('.column-item').remove(); updatePreview();"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                </div>
            </div>`;
            container.insertAdjacentHTML('beforeend', html);
            colIndex++;
            updatePreview();
        }

        function toggleWidgetContent(selectElem) {
            let type = selectElem.value;
            let container = selectElem.closest('.row');
            container.querySelector('.menu-selection').style.display = (type === 'menu') ? 'block' : 'none';
            container.querySelector('.html-selection').style.display = (type === 'html') ? 'block' : 'none';
            updatePreview();
        }

        // CANLI ÖNİZLEME MOTORU (Tipografi eklendi)
        function updatePreview() {
            let previewContainer = document.getElementById('live-preview-container');
            let previewRow = document.getElementById('live-preview-row');
            let total = 0;
            
            // Tasarım ve Tipografi Ayarlarını Uygula
            let bgColor = document.getElementById('bg_color').value;
            let txtColor = document.getElementById('text_color').value;
            let containerType = document.getElementById('container_type').value;
            
            let fontFam = document.getElementById('font_family').value;
            let fontSz = document.getElementById('font_size').value;
            let fontWt = document.getElementById('font_weight').value;
            
            previewContainer.className = containerType;
            previewRow.style.backgroundColor = bgColor;
            previewRow.style.fontFamily = fontFam;
            previewRow.style.fontSize = fontSz + 'px';
            previewRow.style.fontWeight = fontWt;
            previewRow.innerHTML = ''; 

            document.querySelectorAll('.column-item').forEach(col => {
                let width = col.querySelector('.width-select').value;
                let align = col.querySelector('.align-select').value;
                let type = col.querySelector('.type-select').value;
                let htmlVal = col.querySelector('.html-input').value;
                
                total += parseInt(width);

                let contentHTML = '';
                if(type === 'logo') contentHTML = '<div class="fw-bold fs-4"><i class="fas fa-leaf text-success"></i> L O G O</div>';
                if(type === 'menu') contentHTML = '<ul class="nav"><li class="nav-item px-2">Kurumsal <i class="fas fa-caret-down"></i></li><li class="nav-item px-2">Faaliyetler <i class="fas fa-caret-down"></i></li><li class="nav-item px-2">İletişim</li></ul>';
                if(type === 'html') contentHTML = htmlVal ? `<div style="max-height:50px; overflow:hidden;">${htmlVal}</div>` : '<div class="text-muted border border-dashed p-1">HTML Alanı</div>';

                let colDiv = document.createElement('div');
                colDiv.className = `col-${width} d-flex justify-content-${align} align-items-center py-2`;
                colDiv.style.borderRight = "1px dashed rgba(0,0,0,0.1)"; 
                colDiv.style.color = txtColor;
                colDiv.innerHTML = contentHTML;
                previewRow.appendChild(colDiv);
            });

            let totalSpan = document.getElementById('total-width');
            totalSpan.innerText = total;
            totalSpan.className = total > 12 ? 'text-danger fw-bold' : 'text-success fw-bold';
        }

        document.addEventListener('input', function(e){
            if(e.target && e.target.classList.contains('preview-trigger')){
                updatePreview();
            }
        });
        document.addEventListener('DOMContentLoaded', updatePreview);
    </script>
@endsection