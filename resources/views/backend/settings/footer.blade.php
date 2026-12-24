@extends('backend.settings.layout')
@section('settings_title', 'Gelişmiş Footer (Alt Kısım) Özelleştirici')
@section('settings_content')

<div class="alert alert-info">
    <i data-feather="info" class="me-2"></i> Footer alanının tasarımını, yazı tiplerini ve sütun içeriklerini buradan dinamik olarak yönetebilirsiniz.
</div>

<!-- TASARIM VE TİPOGRAFİ AYARLARI -->
<div class="card mb-4 border-top-lg border-top-secondary">
    <div class="card-header bg-white fw-bold"><i data-feather="droplet" class="me-2 text-primary"></i>Tasarım ve Tipografi</div>
    <div class="card-body">
        <div class="row gx-3 mb-3">
            <div class="col-md-2">
                <label class="small mb-1">Arka Plan Rengi</label>
                <input type="color" name="footer_bg_color" class="form-control form-control-color w-100" value="{{ $settings['footer_bg_color'] ?? '#ffffff' }}">
            </div>
            <div class="col-md-2">
                <label class="small mb-1">Yazı Rengi</label>
                <input type="color" name="footer_text_color" class="form-control form-control-color w-100" value="{{ $settings['footer_text_color'] ?? '#6c757d' }}">
            </div>
            <div class="col-md-2">
                <label class="small mb-1">Başlık (Yeşil) Rengi</label>
                <input type="color" name="footer_heading_color" class="form-control form-control-color w-100" value="{{ $settings['footer_heading_color'] ?? '#7DBA2B' }}">
            </div>
            <div class="col-md-3">
                <label class="small mb-1">En Alt Bar Arka Planı</label>
                <input type="color" name="footer_bottom_bg" class="form-control form-control-color w-100" value="{{ $settings['footer_bottom_bg'] ?? '#7DBA2B' }}">
            </div>
            <div class="col-md-3">
                <label class="small mb-1">En Alt Bar Yazı Rengi</label>
                <input type="color" name="footer_bottom_text" class="form-control form-control-color w-100" value="{{ $settings['footer_bottom_text'] ?? '#ffffff' }}">
            </div>
        </div>
        <div class="row gx-3">
            <div class="col-md-4">
                <label class="small mb-1">Yazı Fontu (Google Fonts)</label>
                <select name="footer_font_family" class="form-select">
                    <option value="inherit" {{ ($settings['footer_font_family'] ?? '') == 'inherit' ? 'selected' : '' }}>Tema Varsayılanı</option>
                    <option value="'Roboto', sans-serif" {{ ($settings['footer_font_family'] ?? '') == "'Roboto', sans-serif" ? 'selected' : '' }}>Roboto</option>
                    <option value="'Montserrat', sans-serif" {{ ($settings['footer_font_family'] ?? '') == "'Montserrat', sans-serif" ? 'selected' : '' }}>Montserrat</option>
                    <option value="'Open Sans', sans-serif" {{ ($settings['footer_font_family'] ?? '') == "'Open Sans', sans-serif" ? 'selected' : '' }}>Open Sans</option>
                    <option value="'Poppins', sans-serif" {{ ($settings['footer_font_family'] ?? '') == "'Poppins', sans-serif" ? 'selected' : '' }}>Poppins</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="small mb-1">Yazı Boyutu (px)</label>
                <input type="number" name="footer_font_size" class="form-control" value="{{ $settings['footer_font_size'] ?? '14' }}">
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- SÜTUN 1: Logo & Hakkımızda -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 border-top-lg border-top-primary">
            <div class="card-header bg-white fw-bold">1. Sütun (Logo & Firma Özeti)</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="small mb-1">Firma Kısa Özeti</label>
                    <textarea name="footer_col_1_text" class="form-control" rows="4">{{ $settings['footer_col_1_text'] ?? '' }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- SÜTUN 2: Hızlı Menü -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 border-top-lg border-top-success">
            <div class="card-header bg-white fw-bold">2. Sütun (Bağlantılar)</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="small mb-1">Sütun Başlığı</label>
                    <input type="text" name="footer_col_2_title" class="form-control" value="{{ $settings['footer_col_2_title'] ?? 'Hızlı Menü' }}">
                </div>
                <div class="mb-3">
                    <label class="small mb-1">Hangi Menü Gösterilsin?</label>
                    <select name="footer_col_2_menu" class="form-select">
                        <option value="">Seçiniz...</option>
                        @foreach(\App\Models\Menu::all() as $menu)
                            <option value="{{ $menu->location }}" {{ ($settings['footer_col_2_menu'] ?? '') == $menu->location ? 'selected' : '' }}>{{ $menu->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- SÜTUN 3: Faaliyetler -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 border-top-lg border-top-warning">
            <div class="card-header bg-white fw-bold">3. Sütun (Bağlantılar)</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="small mb-1">Sütun Başlığı</label>
                    <input type="text" name="footer_col_3_title" class="form-control" value="{{ $settings['footer_col_3_title'] ?? 'Faaliyetler' }}">
                </div>
                <div class="mb-3">
                    <label class="small mb-1">Hangi Menü Gösterilsin?</label>
                    <select name="footer_col_3_menu" class="form-select">
                        <option value="">Seçiniz...</option>
                        @foreach(\App\Models\Menu::all() as $menu)
                            <option value="{{ $menu->location }}" {{ ($settings['footer_col_3_menu'] ?? '') == $menu->location ? 'selected' : '' }}>{{ $menu->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- SÜTUN 4: İletişim -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 border-top-lg border-top-danger">
            <div class="card-header bg-white fw-bold">4. Sütun (İletişim Bilgileri)</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="small mb-1">Sütun Başlığı</label>
                    <input type="text" name="footer_col_4_title" class="form-control" value="{{ $settings['footer_col_4_title'] ?? 'İletişim' }}">
                </div>
                <div class="mb-3">
                    <label class="small mb-1">Adres, E-posta, Telefon (HTML Destekli)</label>
                    <textarea name="footer_col_4_html" class="form-control font-monospace" rows="4">{{ $settings['footer_col_4_html'] ?? '' }}</textarea>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- EN ALT BAR (BAYRAKLAR VE COPYRIGHT) -->
<div class="card mb-4 border-top-lg border-top-dark">
    <div class="card-header bg-white fw-bold"><i data-feather="globe" class="me-2 text-info"></i>En Alt Bar (Telif Hakkı & Dil Bayrakları)</div>
    <div class="card-body">
        <div class="row gx-3">
            <div class="col-md-3 mb-3">
                <label class="small mb-1">Dil Bayraklarını Göster</label>
                <select name="footer_show_flags" class="form-select">
                    <option value="1" {{ ($settings['footer_show_flags'] ?? '1') == '1' ? 'selected' : '' }}>Evet, Göster</option>
                    <option value="0" {{ ($settings['footer_show_flags'] ?? '1') == '0' ? 'selected' : '' }}>Hayır, Gizle</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="small mb-1">Aktif Diller</label>
                <div class="form-control bg-light text-muted" style="min-height:38px">
                    Dil sekmesindeki aktif diller kullanılır.
                </div>
                <small class="text-muted">Bu alan artık <strong>Dil & Bölge</strong> ayarından yönetilir.</small>
            </div>
            <div class="col-md-3 mb-3">
                <label class="small mb-1">Telif Hakkı Hizalaması</label>
                <select name="footer_copyright_align" class="form-select">
                    <option value="start" {{ ($settings['footer_copyright_align'] ?? 'end') == 'start' ? 'selected' : '' }}>Sola Hizala</option>
                    <option value="center" {{ ($settings['footer_copyright_align'] ?? 'end') == 'center' ? 'selected' : '' }}>Ortala</option>
                    <option value="end" {{ ($settings['footer_copyright_align'] ?? 'end') == 'end' ? 'selected' : '' }}>Sağa Hizala</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="small mb-1">Telif Hakkı Metni</label>
                <input type="text" name="footer_copyright" class="form-control" value="{{ $settings['footer_copyright'] ?? '2026 © Akademi Çevre A.Ş.' }}">
            </div>
        </div>
    </div>
</div>

@endsection
