@extends('layouts.backend.admin')

@section('title', 'Sayfayı Düzenle')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js" referrerpolicy="origin"></script>
<form action="{{ route('pages.update', $sourcePage ?? $page) }}" method="POST" enctype="multipart/form-data" id="pageForm">
    @csrf
    @method('PUT')
    <input type="hidden" name="editing_locale" value="{{ $editingLocale ?? setting('language_default', 'tr') }}">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800">
                <i class="fas fa-edit text-primary me-2"></i>Sayfayı Düzenle
            </h1>
            <small class="text-muted">{{ $page->title }} — Elementor benzeri modüler içerik editörü</small>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary" id="previewBtn">
                <i class="fas fa-eye me-1"></i> Önizle
            </button>
            <a href="{{ url($page->slug) }}" target="_blank" class="btn btn-outline-secondary shadow-sm">
                <i class="fas fa-external-link-alt me-1"></i> Görüntüle
            </a>
            <a href="{{ route('pages.index') }}" class="btn btn-light shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Geri
            </a>
            <button type="submit" class="btn btn-success shadow-sm fw-bold px-4">
                <i class="fas fa-save me-1"></i> Değişiklikleri Kaydet
            </button>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-9">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-dark text-white py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span class="fw-bold"><i class="fas fa-cubes me-2"></i>İçerik Blokları</span>
                        <span class="badge bg-secondary" id="block-count">0 blok</span>
                    </div>
                </div>
                <div class="card-body bg-light p-3">
                    <div class="builder-toolbar mb-3">
                        <div class="small text-muted mb-2"><i class="fas fa-plus-circle me-1"></i>Sayfaya eklemek istediğiniz modülü seçin</div>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn btn-primary btn-sm" data-add="heading"><i class="fas fa-heading me-1"></i>Başlık</button>
                            <button type="button" class="btn btn-secondary btn-sm" data-add="text"><i class="fas fa-align-left me-1"></i>Metin</button>
                            <button type="button" class="btn btn-info btn-sm text-white" data-add="image"><i class="fas fa-image me-1"></i>Görsel</button>
                            <button type="button" class="btn btn-outline-info btn-sm" data-add="image_five"><i class="fas fa-images me-1"></i>5'li Görsel Kartı</button>
                            <button type="button" class="btn btn-outline-primary btn-sm" data-add="icon_list"><i class="fas fa-icons me-1"></i>İkon Listesi</button>
                            <button type="button" class="btn btn-outline-success btn-sm" data-add="logo_carousel"><i class="fas fa-people-group me-1"></i>Logo Carousel</button>
                            <button type="button" class="btn btn-outline-danger btn-sm" data-add="slider"><i class="fas fa-sliders-h me-1"></i>MetaSlider</button>
                            <button type="button" class="btn btn-success btn-sm" data-add="button"><i class="fas fa-mouse-pointer me-1"></i>Buton</button>
                            <button type="button" class="btn btn-warning btn-sm" data-add="two_column"><i class="fas fa-columns me-1"></i>2 Sütun</button>
                            <button type="button" class="btn btn-warning btn-sm" data-add="three_column"><i class="fas fa-th me-1"></i>3 Sütun</button>
                            <button type="button" class="btn btn-warning btn-sm" data-add="four_column"><i class="fas fa-th-large me-1"></i>4 Sütun</button>
                            <button type="button" class="btn btn-danger btn-sm" data-add="hero"><i class="fas fa-star me-1"></i>Hero Alanı</button>
                            <button type="button" class="btn btn-dark btn-sm" data-add="features"><i class="fas fa-list-ul me-1"></i>Özellikler</button>
                            <button type="button" class="btn btn-outline-danger btn-sm" data-add="video"><i class="fas fa-video me-1"></i>Video</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-add="quote"><i class="fas fa-quote-left me-1"></i>Alıntı</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-add="divider"><i class="fas fa-minus me-1"></i>Ayırıcı</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-add="spacer"><i class="fas fa-arrows-alt-v me-1"></i>Boşluk</button>
                            <button type="button" class="btn btn-outline-dark btn-sm" data-add="html"><i class="fas fa-code me-1"></i>Özel HTML</button>
                        </div>
                    </div>

                    <div id="drop-zone" class="builder-drop-zone">
                        <div class="text-center text-muted py-5" id="empty-state">
                            <i class="fas fa-mouse-pointer fa-2x mb-3"></i>
                            <h5>Sayfanız henüz boş</h5>
                            <p class="mb-0">Yukarıdaki modüllerden birini seçerek başlayın.</p>
                        </div>
                        <div id="block-container"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3">
            <div class="card shadow-sm border-0 mb-4 page-settings-card"">
                <div class="card-header bg-white fw-bold text-primary">
                    <i class="fas fa-cog me-2"></i>Sayfa Ayarları
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Sayfa Başlığı <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="page-title" class="form-control" value="{{ old('title', $page->title) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kalıcı Bağlantı</label>
                        <input type="text" name="slug" id="page-slug" class="form-control" value="{{ old('slug', $page->slug) }}" placeholder="hakkimizda">
                        <div class="form-text">Boş bırakırsanız başlıktan otomatik üretilir.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Öne Çıkan Görsel</label>
                        <input type="file" name="featured_image" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                        @if($page->featured_image)
                            <div class="mt-2"><img src="{{ asset($page->featured_image) }}" alt="Mevcut görsel" class="img-fluid rounded border" style="max-height:140px"></div>
                            <div class="form-text">Yeni görsel seçerseniz mevcut görsel güncellenir.</div>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Şablon</label>
                        <select name="template" class="form-select">
                            <option value="default" {{ old('template', $page->template) === 'default' ? 'selected' : '' }}>Varsayılan Şablon</option>
                            <option value="contact" {{ old('template', $page->template) === 'contact' ? 'selected' : '' }}>İletişim Şablonu</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Yayın Durumu</label>
                        <select name="status" class="form-select">
                            <option value="published" {{ old('status', $page->status) === 'published' ? 'selected' : '' }}>Yayınlanmış</option>
                            <option value="draft" {{ old('status', $page->status) === 'draft' ? 'selected' : '' }}>Taslak</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white fw-bold text-success">
                    <i class="fas fa-search me-2"></i>SEO Ayarları
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small">Meta Başlık</label>
                        <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $page->meta_title) }}" maxlength="255">
                        <div class="form-text">İdeal uzunluk: 50–60 karakter</div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small">Meta Açıklama</label>
                        <textarea name="meta_description" class="form-control" rows="4" maxlength="160">{{ old('meta_description', $page->meta_description) }}</textarea>
                        <div class="form-text text-end"><span id="meta-count">{{ strlen(old('meta_description', $page->meta_description ?? '')) }}</span>/160</div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4 page-language-card">
                <div class="card-header bg-white fw-bold"><i class="fas fa-language text-success me-2"></i>Sayfa Dilleri</div>
                <div class="card-body">
                    <div class="small text-muted mb-3">Bir dili kopyaladığınızda tüm modüller aynı builder yapısıyla açılır. Buton, başlık, özel HTML ve kolon içindeki metinleri ayrı ayrı çevirebilirsiniz.</div>
                    @php $defaultLocale = (string) setting('language_default', 'tr'); @endphp
                    <div class="d-grid gap-2">
                        <a class="btn {{ ($editingLocale ?? $defaultLocale) === $defaultLocale ? 'btn-success' : 'btn-outline-success' }}" href="{{ route('pages.edit', ['page' => $sourcePage ?? $page, 'locale' => $defaultLocale]) }}">Türkçe ana içerik</a>
                        @foreach(active_locales() as $locale)
                            @continue($locale === $defaultLocale)
                            @if(isset($translations[$locale]))
                                <a class="btn {{ ($editingLocale ?? '') === $locale ? 'btn-success' : 'btn-outline-success' }}" href="{{ route('pages.edit', ['page' => $sourcePage ?? $page, 'locale' => $locale]) }}">{{ supported_locales()[$locale] ?? strtoupper($locale) }} dilini düzenle</a>
                            @else
                                <a class="btn btn-outline-primary w-100" href="{{ route('pages.translation.clone', ['page' => $sourcePage ?? $page, 'locale' => $locale]) }}"><i class="fas fa-copy me-1"></i>{{ supported_locales()[$locale] ?? strtoupper($locale) }} kopyası oluştur</a>
                            @endif
                        @endforeach
                    </div>
                    @if(($editingLocale ?? $defaultLocale) !== $defaultLocale)<div class="alert alert-success small mt-3 mb-0"><strong>{{ supported_locales()[$editingLocale] ?? strtoupper($editingLocale) }}</strong> dili düzenleniyor. Türkçe ana sayfa korunur.</div>@endif
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body small text-muted">
                    <div class="fw-bold text-dark mb-2"><i class="fas fa-lightbulb text-warning me-1"></i>Kullanım ipuçları</div>
                    <ul class="mb-0 ps-3">
                        <li>Blokları sürükleyerek sıralayabilirsiniz.</li>
                        <li>Her blok çoğaltılabilir veya daraltılabilir.</li>
                        <li>Özel HTML alanında yalnızca güvenilir kod kullanın.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- Modül şablonları --}}
<template id="tpl-heading">
    <div class="module-block card border-primary border-2 shadow-sm mb-3" draggable="true" data-type="heading">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
            <span class="module-title text-primary"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-heading me-2"></i>Başlık</span>
            <div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-light duplicate-block"><i class="fas fa-copy"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div>
        </div>
        <div class="card-body module-body">
            <input type="hidden" name="content[__ID__][type]" value="heading">
            <div class="row g-2"><div class="col-md-8"><label class="small text-muted">Başlık metni</label><input type="text" name="content[__ID__][data][text]" class="form-control" placeholder="Güçlü bir başlık yazın"></div><div class="col-md-4"><label class="small text-muted">Seviye</label><select name="content[__ID__][data][level]" class="form-select"><option value="h2">H2</option><option value="h3">H3</option><option value="h4">H4</option><option value="h5">H5</option></select></div></div>
            <div class="row g-2 mt-1"><div class="col-md-6"><label class="small text-muted">Hizalama</label><select name="content[__ID__][data][align]" class="form-select"><option value="left">Sol</option><option value="center">Orta</option><option value="right">Sağ</option></select></div><div class="col-md-6"><label class="small text-muted">Renk</label><input type="text" name="content[__ID__][data][color]" class="form-control" placeholder="#222222"></div></div>
        </div>
    </div>
</template>

<template id="tpl-text">
    <div class="module-block card border-secondary border-2 shadow-sm mb-3" draggable="true" data-type="text">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2"><span class="module-title text-secondary"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-align-left me-2"></i>Metin</span><div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-light duplicate-block"><i class="fas fa-copy"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div></div>
        <div class="card-body module-body"><input type="hidden" name="content[__ID__][type]" value="text"><textarea name="content[__ID__][data][text]" class="form-control rich-text" rows="5" placeholder="Metninizi buraya yazın..."></textarea><div class="small text-muted text-end mt-1"><span class="text-count">0</span> karakter</div></div>
    </div>
</template>

<template id="tpl-image">
    <div class="module-block card border-info border-2 shadow-sm mb-3" draggable="true" data-type="image">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2"><span class="module-title text-info"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-image me-2"></i>Görsel</span><div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-light duplicate-block"><i class="fas fa-copy"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div></div>
        <div class="card-body module-body">
            <input type="hidden" name="content[__ID__][type]" value="image">
            <div class="mb-2">
                <label class="small text-muted">Görsel URL veya sunucu yolu</label>
                <div class="input-group input-group-sm">
                    <!-- type="url" -> type="text" olarak güncellendi -->
                    <input type="text" name="content[__ID__][data][url]" class="form-control" placeholder="Görsel URL">
                    <button class="btn btn-outline-primary btn-select-media" type="button"><i class="fas fa-folder-open"></i> Seç</button>
                </div>
            </div>
            <div class="row g-2 mb-2">
                <!-- type="url" -> type="text" olarak güncellendi -->
                <div class="col-md-8"><label class="small text-muted">Bağlantı (Tıklandığında gidilecek URL - Opsiyonel)</label><input type="text" name="content[__ID__][data][link]" class="form-control" placeholder="/ornek-sayfa veya https://..."></div>
                <div class="col-md-4"><label class="small text-muted">Açılış</label><select name="content[__ID__][data][target]" class="form-select"><option value="_self">Aynı Sekme</option><option value="_blank">Yeni Sekme</option></select></div>
            </div>
            <div class="row g-2">
                <div class="col-md-8"><label class="small text-muted">Alt etiketi</label><input type="text" name="content[__ID__][data][alt]" class="form-control" placeholder="Görsel açıklaması"></div>
                <div class="col-md-4"><label class="small text-muted">Genişlik</label><select name="content[__ID__][data][width]" class="form-select"><option value="100">100%</option><option value="75">75%</option><option value="50">50%</option><option value="auto">Otomatik</option></select></div>
            </div>
            <div class="row g-2 mt-2">
                <div class="col-md-4"><label class="small text-muted">Kart arka planı</label><select name="content[__ID__][data][background_mode]" class="form-select"><option value="transparent">Şeffaf</option><option value="custom">Renkli kart</option></select></div>
                <div class="col-md-4"><label class="small text-muted">Arka plan rengi</label><input type="color" name="content[__ID__][data][background_color]" class="form-control form-control-color" value="#f8f9fa"></div>
                <div class="col-md-4"><label class="small text-muted">Kart iç boşluğu</label><select name="content[__ID__][data][card_padding]" class="form-select"><option value="0">Yok</option><option value="8">8 px</option><option value="16" selected>16 px</option><option value="24">24 px</option><option value="32">32 px</option></select></div>
            </div>
        </div>
    </div>
</template>

<template id="tpl-image_five">
    <div class="module-block card border-info border-2 shadow-sm mb-3" draggable="true" data-type="image_five">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2"><span class="module-title text-info"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-images me-2"></i>5'li Görsel Kartı</span><div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-light duplicate-block"><i class="fas fa-copy"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div></div>
        <div class="card-body module-body">
            <input type="hidden" name="content[__ID__][type]" value="image_five">
            <div class="row g-2 mb-3">
                <div class="col-md-4"><label class="small text-muted">Bölüm başlığı (isteğe bağlı)</label><input type="text" name="content[__ID__][data][title]" class="form-control" placeholder="Örn: Projelerimiz"></div>
                <div class="col-md-4"><label class="small text-muted">Görsellerin dizilimi</label><select name="content[__ID__][data][items_layout]" class="form-select"><option value="grid" selected>Alt satırlara sar (ızgara)</option><option value="row">Yan yana tek sıra (yatay kaydırmalı)</option></select></div>
                <div class="col-md-4"><label class="small text-muted">Kart arka planı</label><select name="content[__ID__][data][card_background]" class="form-select"><option value="light">Açık gri</option><option value="white">Beyaz</option><option value="blue">Mavi</option><option value="purple">Lila</option><option value="green">Yeşil</option><option value="sunset">Renk geçişi — gün batımı</option><option value="ocean">Renk geçişi — okyanus</option><option value="custom">Özel renk</option></select></div>
                <div class="col-md-6"><label class="small text-muted">Özel kart rengi</label><input type="color" name="content[__ID__][data][background_color]" class="form-control form-control-color" value="#f8f9fa" title="Kart arka plan rengini seçin"></div>
                <div class="col-md-6"><div class="form-text mt-4">Seçtiğiniz arka plan tüm kartlara uygulanır. Başlangıçta 5 kart vardır; Görsel Ekle ile istediğiniz kadar artırabilirsiniz.</div></div>
            </div>
            <div class="row g-2" data-image-items>
                <div class="col-md-6 col-xl-4" data-image-item-wrapper>
                    <div class="border rounded bg-light p-2 h-100" data-image-item data-image-index="0">
                        <div class="d-flex justify-content-between align-items-center mb-2"><strong class="small" data-image-label>Görsel 1</strong><span class="badge bg-secondary">Kart</span></div>
                        <label class="small text-muted">Görsel URL / medya kütüphanesi</label>
                        <div class="input-group input-group-sm mb-2"><input type="text" data-image-field="image" name="content[__ID__][data][items][0][image]" class="form-control" placeholder="Görsel yolu veya URL"><button class="btn btn-outline-primary btn-select-media" type="button"><i class="fas fa-folder-open"></i> Seç</button></div>
                        <input type="text" data-image-field="alt" name="content[__ID__][data][items][0][alt]" class="form-control form-control-sm mb-2" placeholder="Alt açıklama">
                        <input type="text" data-image-field="caption" name="content[__ID__][data][items][0][caption]" class="form-control form-control-sm mb-2" placeholder="Kart yazısı / başlık (isteğe bağlı)">
                        <div class="row g-1"><div class="col-8"><input type="text" data-image-field="link" name="content[__ID__][data][items][0][link]" class="form-control form-control-sm" placeholder="Tıklama bağlantısı (isteğe bağlı)"></div><div class="col-4"><select data-image-field="target" name="content[__ID__][data][items][0][target]" class="form-select form-select-sm"><option value="_self">Aynı sekme</option><option value="_blank">Yeni sekme</option></select></div></div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4" data-image-item-wrapper>
                    <div class="border rounded bg-light p-2 h-100" data-image-item data-image-index="1">
                        <div class="d-flex justify-content-between align-items-center mb-2"><strong class="small" data-image-label>Görsel 2</strong><span class="badge bg-secondary">Kart</span></div>
                        <label class="small text-muted">Görsel URL / medya kütüphanesi</label>
                        <div class="input-group input-group-sm mb-2"><input type="text" data-image-field="image" name="content[__ID__][data][items][1][image]" class="form-control" placeholder="Görsel yolu veya URL"><button class="btn btn-outline-primary btn-select-media" type="button"><i class="fas fa-folder-open"></i> Seç</button></div>
                        <input type="text" data-image-field="alt" name="content[__ID__][data][items][1][alt]" class="form-control form-control-sm mb-2" placeholder="Alt açıklama">
                        <input type="text" data-image-field="caption" name="content[__ID__][data][items][1][caption]" class="form-control form-control-sm mb-2" placeholder="Kart yazısı / başlık (isteğe bağlı)">
                        <div class="row g-1"><div class="col-8"><input type="text" data-image-field="link" name="content[__ID__][data][items][1][link]" class="form-control form-control-sm" placeholder="Tıklama bağlantısı (isteğe bağlı)"></div><div class="col-4"><select data-image-field="target" name="content[__ID__][data][items][1][target]" class="form-select form-select-sm"><option value="_self">Aynı sekme</option><option value="_blank">Yeni sekme</option></select></div></div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4" data-image-item-wrapper>
                    <div class="border rounded bg-light p-2 h-100" data-image-item data-image-index="2">
                        <div class="d-flex justify-content-between align-items-center mb-2"><strong class="small" data-image-label>Görsel 3</strong><span class="badge bg-secondary">Kart</span></div>
                        <label class="small text-muted">Görsel URL / medya kütüphanesi</label>
                        <div class="input-group input-group-sm mb-2"><input type="text" data-image-field="image" name="content[__ID__][data][items][2][image]" class="form-control" placeholder="Görsel yolu veya URL"><button class="btn btn-outline-primary btn-select-media" type="button"><i class="fas fa-folder-open"></i> Seç</button></div>
                        <input type="text" data-image-field="alt" name="content[__ID__][data][items][2][alt]" class="form-control form-control-sm mb-2" placeholder="Alt açıklama">
                        <input type="text" data-image-field="caption" name="content[__ID__][data][items][2][caption]" class="form-control form-control-sm mb-2" placeholder="Kart yazısı / başlık (isteğe bağlı)">
                        <div class="row g-1"><div class="col-8"><input type="text" data-image-field="link" name="content[__ID__][data][items][2][link]" class="form-control form-control-sm" placeholder="Tıklama bağlantısı (isteğe bağlı)"></div><div class="col-4"><select data-image-field="target" name="content[__ID__][data][items][2][target]" class="form-select form-select-sm"><option value="_self">Aynı sekme</option><option value="_blank">Yeni sekme</option></select></div></div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4" data-image-item-wrapper>
                    <div class="border rounded bg-light p-2 h-100" data-image-item data-image-index="3">
                        <div class="d-flex justify-content-between align-items-center mb-2"><strong class="small" data-image-label>Görsel 4</strong><span class="badge bg-secondary">Kart</span></div>
                        <label class="small text-muted">Görsel URL / medya kütüphanesi</label>
                        <div class="input-group input-group-sm mb-2"><input type="text" data-image-field="image" name="content[__ID__][data][items][3][image]" class="form-control" placeholder="Görsel yolu veya URL"><button class="btn btn-outline-primary btn-select-media" type="button"><i class="fas fa-folder-open"></i> Seç</button></div>
                        <input type="text" data-image-field="alt" name="content[__ID__][data][items][3][alt]" class="form-control form-control-sm mb-2" placeholder="Alt açıklama">
                        <input type="text" data-image-field="caption" name="content[__ID__][data][items][3][caption]" class="form-control form-control-sm mb-2" placeholder="Kart yazısı / başlık (isteğe bağlı)">
                        <div class="row g-1"><div class="col-8"><input type="text" data-image-field="link" name="content[__ID__][data][items][3][link]" class="form-control form-control-sm" placeholder="Tıklama bağlantısı (isteğe bağlı)"></div><div class="col-4"><select data-image-field="target" name="content[__ID__][data][items][3][target]" class="form-select form-select-sm"><option value="_self">Aynı sekme</option><option value="_blank">Yeni sekme</option></select></div></div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4" data-image-item-wrapper>
                    <div class="border rounded bg-light p-2 h-100" data-image-item data-image-index="4">
                        <div class="d-flex justify-content-between align-items-center mb-2"><strong class="small" data-image-label>Görsel 5</strong><span class="badge bg-secondary">Kart</span></div>
                        <label class="small text-muted">Görsel URL / medya kütüphanesi</label>
                        <div class="input-group input-group-sm mb-2"><input type="text" data-image-field="image" name="content[__ID__][data][items][4][image]" class="form-control" placeholder="Görsel yolu veya URL"><button class="btn btn-outline-primary btn-select-media" type="button"><i class="fas fa-folder-open"></i> Seç</button></div>
                        <input type="text" data-image-field="alt" name="content[__ID__][data][items][4][alt]" class="form-control form-control-sm mb-2" placeholder="Alt açıklama">
                        <input type="text" data-image-field="caption" name="content[__ID__][data][items][4][caption]" class="form-control form-control-sm mb-2" placeholder="Kart yazısı / başlık (isteğe bağlı)">
                        <div class="row g-1"><div class="col-8"><input type="text" data-image-field="link" name="content[__ID__][data][items][4][link]" class="form-control form-control-sm" placeholder="Tıklama bağlantısı (isteğe bağlı)"></div><div class="col-4"><select data-image-field="target" name="content[__ID__][data][items][4][target]" class="form-select form-select-sm"><option value="_self">Aynı sekme</option><option value="_blank">Yeni sekme</option></select></div></div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-outline-primary btn-sm mt-3" data-image-add><i class="fas fa-plus me-1"></i>Görsel Ekle</button>
        </div>
    </div>
</template>

<template id="tpl-icon_list">
    <div class="module-block card border-primary border-2 shadow-sm mb-3" draggable="true" data-type="icon_list">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2"><span class="module-title text-primary"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-icons me-2"></i>İkon Listesi</span><div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-light duplicate-block"><i class="fas fa-copy"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div></div>
        <div class="card-body module-body">
            <input type="hidden" name="content[__ID__][type]" value="icon_list">
            <div class="row g-2 mb-3">
                <div class="col-md-6"><label class="small text-muted">Liste başlığı (isteğe bağlı)</label><input type="text" name="content[__ID__][data][title]" class="form-control"></div>
                <div class="col-md-3"><label class="small text-muted">Düzen</label><select name="content[__ID__][data][layout]" class="form-select"><option value="grid">Kartlı liste</option><option value="inline">Yan yana</option><option value="list">Dikey liste</option></select></div>
                <div class="col-md-3"><label class="small text-muted">İkon rengi</label><input type="color" name="content[__ID__][data][icon_color]" class="form-control form-control-color" value="#0d6efd"></div>
            </div>
            <div class="small text-muted mb-2">İkon alanına Font Awesome sınıfını yazın (ör. <code>fas fa-star</code>, <code>fas fa-check</code>).</div>
            <div class="icon-list-items" data-icon-items>
                <div class="icon-list-item border rounded p-2 mb-2" data-icon-item data-item-index="0">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3"><label class="small text-muted">İkon sınıfı</label><input type="text" data-icon-field="icon" name="content[__ID__][data][items][0][icon]" class="form-control form-control-sm" value="fas fa-star" placeholder="fas fa-star"></div>
                        <div class="col-md-3"><label class="small text-muted">Metin</label><input type="text" data-icon-field="label" name="content[__ID__][data][items][0][label]" class="form-control form-control-sm" placeholder="Liste öğesi"></div>
                        <div class="col-md-4"><label class="small text-muted">Bağlantı (isteğe bağlı)</label><input type="text" data-icon-field="link" name="content[__ID__][data][items][0][link]" class="form-control form-control-sm" placeholder="/sayfa veya https://..."></div>
                        <div class="col-md-2"><label class="small text-muted">Açılış</label><div class="d-flex gap-1"><select data-icon-field="target" name="content[__ID__][data][items][0][target]" class="form-select form-select-sm"><option value="_self">Aynı sekme</option><option value="_blank">Yeni sekme</option></select><button type="button" class="btn btn-sm btn-outline-danger" data-icon-remove title="Satırı sil"><i class="fas fa-trash"></i></button></div></div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-outline-primary btn-sm" data-icon-add><i class="fas fa-plus me-1"></i>İkon satırı ekle</button>
        </div>
    </div>
</template>

<template id="tpl-logo_carousel">
    <div class="module-block card border-success border-2 shadow-sm mb-3" draggable="true" data-type="logo_carousel">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2"><span class="module-title text-success"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-people-group me-2"></i>Logo Carousel</span><div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-light duplicate-block"><i class="fas fa-copy"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div></div>
        <div class="card-body module-body">
            <input type="hidden" name="content[__ID__][type]" value="logo_carousel">
            <div class="row g-2 mb-3">
                <div class="col-md-6"><label class="small text-muted">Bölüm başlığı (isteğe bağlı)</label><input type="text" name="content[__ID__][data][title]" class="form-control" placeholder="Örn: Üyeliklerimiz"></div>
                <div class="col-md-3"><label class="small text-muted">Otomatik kaydırma</label><select name="content[__ID__][data][autoplay]" class="form-select"><option value="yes">Açık</option><option value="no">Kapalı</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Arka plan rengi</label><input type="color" name="content[__ID__][data][background_color]" class="form-control form-control-color" value="#ffffff"></div>
                <div class="col-md-3"><label class="small text-muted">Logo sayısı (masaüstü)</label><select name="content[__ID__][data][items_desktop]" class="form-select"><option value="3">3</option><option value="4">4</option><option value="5" selected>5</option><option value="6">6</option><option value="7">7</option><option value="8">8</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Tablet</label><select name="content[__ID__][data][items_tablet]" class="form-select"><option value="2">2</option><option value="3" selected>3</option><option value="4">4</option><option value="5">5</option><option value="6">6</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Mobil</label><select name="content[__ID__][data][items_mobile]" class="form-select"><option value="1">1</option><option value="2" selected>2</option><option value="3">3</option><option value="4">4</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Kayma süresi (saniye)</label><input type="number" name="content[__ID__][data][speed]" class="form-control" value="24" min="8" max="120"></div>
                <div class="col-md-3"><label class="small text-muted">Logolar arası boşluk (px)</label><input type="number" name="content[__ID__][data][gap]" class="form-control" value="32" min="0" max="80"></div>
                <div class="col-md-3"><label class="small text-muted">Logo yüksekliği (px)</label><input type="number" name="content[__ID__][data][logo_height]" class="form-control" value="72" min="32" max="180"></div>
            </div>
            <div class="small text-muted mb-2">Logo görseli seçin; isteğe bağlı olarak her logoya ayrı bağlantı ekleyebilirsiniz.</div>
            <div class="logo-carousel-items" data-logo-items>
                <div class="logo-carousel-item border rounded p-2 mb-2" data-logo-item data-item-index="0">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4"><label class="small text-muted">Logo görseli</label><div class="input-group input-group-sm"><input type="text" data-logo-field="image" name="content[__ID__][data][items][0][image]" class="form-control" placeholder="Görsel yolu / URL"><button type="button" class="btn btn-outline-primary btn-select-media"><i class="fas fa-folder-open"></i> Seç</button></div></div>
                        <div class="col-md-2"><label class="small text-muted">Logo adı / alt</label><input type="text" data-logo-field="alt" name="content[__ID__][data][items][0][alt]" class="form-control form-control-sm" placeholder="Logo açıklaması"></div>
                        <div class="col-md-4"><label class="small text-muted">Bağlantı (isteğe bağlı)</label><input type="text" data-logo-field="link" name="content[__ID__][data][items][0][link]" class="form-control form-control-sm" placeholder="https://..."></div>
                        <div class="col-md-2"><label class="small text-muted">Açılış</label><div class="d-flex gap-1"><select data-logo-field="target" name="content[__ID__][data][items][0][target]" class="form-select form-select-sm"><option value="_self">Aynı sekme</option><option value="_blank">Yeni sekme</option></select><button type="button" class="btn btn-sm btn-outline-danger" data-logo-remove title="Satırı sil"><i class="fas fa-trash"></i></button></div></div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-outline-success btn-sm" data-logo-add><i class="fas fa-plus me-1"></i>Logo ekle</button>
        </div>
    </div>
</template>

<template id="tpl-slider">
    <div class="module-block card border-danger border-2 shadow-sm mb-3" draggable="true" data-type="slider">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2"><span class="module-title text-danger"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-sliders-h me-2"></i>MetaSlider — Görsel / Video Slider</span><div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-light duplicate-block"><i class="fas fa-copy"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div></div>
        <div class="card-body module-body">
            <input type="hidden" name="content[__ID__][type]" value="slider">
            <div class="row g-2 mb-3">
                <div class="col-md-5"><label class="small text-muted">Slider başlığı / erişilebilir ad</label><input type="text" name="content[__ID__][data][title]" class="form-control" placeholder="Örn: Projelerimiz"></div>
                <div class="col-md-3"><label class="small text-muted">Genişlik</label><select name="content[__ID__][data][width_mode]" class="form-select"><option value="full">Kapsayıcı genişliği (%100)</option><option value="boxed">Maksimum genişlik kullan</option></select></div>
                <div class="col-md-2"><label class="small text-muted">Maks. genişlik (px)</label><input type="number" name="content[__ID__][data][max_width]" class="form-control" value="1200" min="320" max="2400"></div>
                <div class="col-md-2"><label class="small text-muted">Arka plan</label><input type="color" name="content[__ID__][data][background_color]" class="form-control form-control-color" value="#111827"></div>
                <div class="col-md-2"><label class="small text-muted">Başlangıç slaytı</label><input type="number" name="content[__ID__][data][start_at]" class="form-control" value="1" min="1" max="100"></div>
                <div class="col-md-3"><label class="small text-muted">Yükseklik — masaüstü (px)</label><input type="number" name="content[__ID__][data][height_desktop]" class="form-control" value="500" min="120" max="1200"></div>
                <div class="col-md-3"><label class="small text-muted">Tablet (px)</label><input type="number" name="content[__ID__][data][height_tablet]" class="form-control" value="360" min="120" max="900"></div>
                <div class="col-md-3"><label class="small text-muted">Mobil (px)</label><input type="number" name="content[__ID__][data][height_mobile]" class="form-control" value="250" min="120" max="700"></div>
                <div class="col-md-3"><label class="small text-muted">Görsel sığdırma / crop</label><select name="content[__ID__][data][image_fit]" class="form-select"><option value="cover">Smart Crop — alanı doldur</option><option value="contain">Contain — tamamını göster</option><option value="fill">Fill — alanı esnet</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Gösterim türü</label><select name="content[__ID__][data][mode]" class="form-select"><option value="slider">Tek slayt</option><option value="carousel">Carousel — çoklu slayt</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Geçiş efekti</label><select name="content[__ID__][data][animation]" class="form-select"><option value="slide">Kaydırma</option><option value="fade">Fade</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Kaydırma yönü</label><select name="content[__ID__][data][direction]" class="form-select"><option value="horizontal">Yatay</option><option value="vertical">Dikey</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Geçiş süresi (ms)</label><input type="number" name="content[__ID__][data][animation_speed]" class="form-control" value="600" min="100" max="3000" step="50"></div>
                <div class="col-md-3"><label class="small text-muted">Carousel: masaüstünde görünen</label><select name="content[__ID__][data][per_view_desktop]" class="form-select"><option>2</option><option selected>3</option><option>4</option><option>5</option><option>6</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Tablet</label><select name="content[__ID__][data][per_view_tablet]" class="form-select"><option>1</option><option selected>2</option><option>3</option><option>4</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Mobil</label><select name="content[__ID__][data][per_view_mobile]" class="form-select"><option selected>1</option><option>2</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Carousel öğe aralığı (px)</label><input type="number" name="content[__ID__][data][item_gap]" class="form-control" value="12" min="0" max="60"></div>
                <div class="col-md-3"><label class="small text-muted">Otomatik oynatma</label><select name="content[__ID__][data][autoplay]" class="form-select"><option value="yes" selected>Açık</option><option value="no">Kapalı</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Slayt aralığı (ms)</label><input type="number" name="content[__ID__][data][interval]" class="form-control" value="7000" min="1000" max="60000" step="500"></div>
                <div class="col-md-3"><label class="small text-muted">Sonsuz döngü</label><select name="content[__ID__][data][loop]" class="form-select"><option value="yes" selected>Evet</option><option value="no">Hayır</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Üzerine gelince duraklat</label><select name="content[__ID__][data][pause_on_hover]" class="form-select"><option value="yes" selected>Evet</option><option value="no">Hayır</option></select></div>
                <div class="col-md-3"><label class="small text-muted">İşlemde duraklat</label><select name="content[__ID__][data][pause_on_action]" class="form-select"><option value="yes" selected>Evet</option><option value="no">Hayır</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Oynat / duraklat düğmesi</label><select name="content[__ID__][data][pause_play]" class="form-select"><option value="yes">Göster</option><option value="no" selected>Gizle</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Önceki / sonraki okları</label><select name="content[__ID__][data][arrows]" class="form-select"><option value="yes" selected>Açık</option><option value="no">Kapalı</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Nokta navigasyonu</label><select name="content[__ID__][data][dots]" class="form-select"><option value="yes" selected>Açık</option><option value="no">Kapalı</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Küçük görsel navigasyonu</label><select name="content[__ID__][data][thumbnails]" class="form-select"><option value="no" selected>Kapalı</option><option value="yes">Açık</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Alt yazıları göster</label><select name="content[__ID__][data][show_captions]" class="form-select"><option value="yes" selected>Evet</option><option value="no">Hayır</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Alt yazı konumu</label><select name="content[__ID__][data][caption_position]" class="form-select"><option value="overlay">Görsel üzerinde</option><option value="below">Görsel altında</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Dokunarak kaydırma</label><select name="content[__ID__][data][touch]" class="form-select"><option value="yes" selected>Açık</option><option value="no">Kapalı</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Klavye kontrolü</label><select name="content[__ID__][data][keyboard]" class="form-select"><option value="yes" selected>Açık</option><option value="no">Kapalı</option></select></div>
                <div class="col-md-3"><label class="small text-muted">Görselleri lazy-load et</label><select name="content[__ID__][data][lazy_load]" class="form-select"><option value="yes" selected>Evet</option><option value="no">Hayır</option></select></div>
            </div>
            <div class="alert alert-light border small py-2 mb-3">Görsel veya video slaytları ekleyin. Yerel video için MP4 önerilir; video URL’sini yapıştırabilir, poster/kapak görseli ve VTT altyazı yolu belirleyebilirsiniz. Otomatik video oynatma tarayıcı kısıtları nedeniyle sessiz moda ihtiyaç duyabilir.</div>
            <div data-slider-slides>
                <div class="slider-slide-editor border rounded p-3 mb-3" data-slider-slide data-slide-index="0">
                    <div class="d-flex justify-content-between align-items-center mb-2"><strong class="small"><i class="fas fa-film me-1"></i>Slayt</strong><button type="button" class="btn btn-sm btn-outline-danger" data-slider-remove><i class="fas fa-trash"></i> Sil</button></div>
                    <div class="row g-2">
                        <div class="col-md-3"><label class="small text-muted">Medya türü</label><select data-slider-field="type" name="content[__ID__][data][slides][0][type]" class="form-select form-select-sm"><option value="image">Görsel</option><option value="local_video">Yerel video (MP4/WebM/MOV)</option><option value="youtube">YouTube</option><option value="vimeo">Vimeo</option></select></div>
                        <div class="col-md-9"><label class="small text-muted">Görsel, video veya YouTube/Vimeo URL</label><div class="input-group input-group-sm"><input type="text" data-slider-field="source" name="content[__ID__][data][slides][0][source]" class="form-control" placeholder="Görsel/video URL veya medya yolu"><button type="button" class="btn btn-outline-primary btn-select-media" data-media-kind="image" data-slider-source-picker><i class="fas fa-folder-open"></i> Medyadan seç</button></div></div>
                        <div class="col-md-6 slider-upload-settings" data-video-upload><label class="small text-muted">Video dosyasını yükle (MP4/WebM/MOV, en fazla 200 MB)</label><input type="file" data-slider-field="video_file" name="content[__ID__][data][slides][0][video_file]" class="form-control form-control-sm" accept="video/mp4,video/webm,video/quicktime"><div class="form-text">Dosya seçilirse kaynak yolu kaydedilen videoya çevrilir.</div></div>
                        <div class="col-md-6"><label class="small text-muted">Video poster / kapak görseli (isteğe bağlı)</label><div class="input-group input-group-sm"><input type="text" data-slider-field="poster" name="content[__ID__][data][slides][0][poster]" class="form-control" placeholder="Kapak görseli URL"><button type="button" class="btn btn-outline-primary btn-select-media"><i class="fas fa-image"></i> Seç</button></div></div>
                        <div class="col-md-3"><label class="small text-muted">Alt metin / video adı</label><input type="text" data-slider-field="alt" name="content[__ID__][data][slides][0][alt]" class="form-control form-control-sm" placeholder="Erişilebilir açıklama"></div>
                        <div class="col-md-3"><label class="small text-muted">Odak noktası</label><select data-slider-field="position" name="content[__ID__][data][slides][0][position]" class="form-select form-select-sm"><option value="center">Orta</option><option value="top">Üst</option><option value="bottom">Alt</option><option value="left">Sol</option><option value="right">Sağ</option></select></div>
                        <div class="col-md-6"><label class="small text-muted">Alt yazı (isteğe bağlı)</label><input type="text" data-slider-field="caption" name="content[__ID__][data][slides][0][caption]" class="form-control form-control-sm" placeholder="Görsel/video üzerinde görünecek metin"></div>
                        <div class="col-md-4"><label class="small text-muted">Slayt bağlantısı (isteğe bağlı)</label><input type="text" data-slider-field="link" name="content[__ID__][data][slides][0][link]" class="form-control form-control-sm" placeholder="https://... veya /sayfa"></div>
                        <div class="col-md-2"><label class="small text-muted">Bağlantı açılışı</label><select data-slider-field="target" name="content[__ID__][data][slides][0][target]" class="form-select form-select-sm"><option value="_self">Aynı sekme</option><option value="_blank">Yeni sekme</option></select></div>
                        <div class="col-12 slider-video-settings" data-video-settings>
                            <div class="row g-2"><div class="col-md-2"><label class="small text-muted">Video kontrolleri</label><select data-slider-field="video_controls" name="content[__ID__][data][slides][0][video_controls]" class="form-select form-select-sm"><option value="yes" selected>Göster</option><option value="no">Gizle</option></select></div><div class="col-md-2"><label class="small text-muted">Slayt açılınca oynat</label><select data-slider-field="video_autoplay" name="content[__ID__][data][slides][0][video_autoplay]" class="form-select form-select-sm"><option value="no" selected>Hayır</option><option value="yes">Evet</option></select></div><div class="col-md-2"><label class="small text-muted">Sessiz başlat</label><select data-slider-field="video_muted" name="content[__ID__][data][slides][0][video_muted]" class="form-select form-select-sm"><option value="yes" selected>Evet</option><option value="no">Hayır</option></select></div><div class="col-md-2"><label class="small text-muted">Videoyu döngüye al</label><select data-slider-field="video_loop" name="content[__ID__][data][slides][0][video_loop]" class="form-select form-select-sm"><option value="no" selected>Hayır</option><option value="yes">Evet</option></select></div><div class="col-md-4"><label class="small text-muted">VTT altyazı dosyası URL (isteğe bağlı)</label><input type="text" data-slider-field="captions_url" name="content[__ID__][data][slides][0][captions_url]" class="form-control form-control-sm" placeholder="/uploads/video.vtt"></div></div>
                            <div class="row g-2 mt-1"><div class="col-md-8"><label class="small text-muted">Alternatif video kaynağı (isteğe bağlı, ör. WebM)</label><input type="text" data-slider-field="fallback_source" name="content[__ID__][data][slides][0][fallback_source]" class="form-control form-control-sm" placeholder="İkinci video URL / yolu"></div></div>
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-outline-danger btn-sm" data-slider-add><i class="fas fa-plus me-1"></i>Slayt ekle</button>
        </div>
    </div>
</template>

<template id="tpl-button">
    <div class="module-block card border-success border-2 shadow-sm mb-3" draggable="true" data-type="button">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2"><span class="module-title text-success"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-mouse-pointer me-2"></i>Buton</span><div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-light duplicate-block"><i class="fas fa-copy"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div></div>
        <div class="card-body module-body"><input type="hidden" name="content[__ID__][type]" value="button"><div class="row g-2"><div class="col-md-4"><label class="small text-muted">Buton metni</label><input type="text" name="content[__ID__][data][text]" class="form-control" value="Daha Fazla Bilgi"></div><div class="col-md-5"><label class="small text-muted">Bağlantı</label> <!-- type="url" -> type="text" olarak güncellendi --><input type="text" name="content[__ID__][data][url]" class="form-control" placeholder="/sayfa-adi veya https://..."></div><div class="col-md-3"><label class="small text-muted">Stil</label><select name="content[__ID__][data][style]" class="form-select"><option value="primary">Mavi</option><option value="success">Yeşil</option><option value="dark">Koyu</option><option value="outline">Çerçeveli</option></select></div></div></div>
    </div>
</template>

<template id="tpl-two_column">
    <div class="module-block card border-warning border-2 shadow-sm mb-3" draggable="true" data-type="two_column">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2"><span class="module-title text-warning"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-columns me-2"></i>2 Sütun</span><div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-light duplicate-block"><i class="fas fa-copy"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div></div>
        <div class="card-body module-body"><input type="hidden" name="content[__ID__][type]" value="two_column"><div class="row g-3"><div class="col-md-6"><div class="nested-column" data-column="0"><div class="d-flex justify-content-between align-items-center mb-2"><strong class="small">1. Sütun</strong><div class="btn-group btn-group-sm"><button type="button" class="btn btn-outline-primary" data-nested-add="heading">Başlık</button><button type="button" class="btn btn-outline-info" data-nested-add="image">Görsel</button><button type="button" class="btn btn-outline-primary" data-nested-add="image_box">Görsel Kutusu</button><button type="button" class="btn btn-outline-success" data-nested-add="button">Buton</button><button type="button" class="btn btn-outline-danger" data-nested-add="video">Video</button><button type="button" class="btn btn-outline-secondary" data-nested-add="text">Metin</button></div></div><div class="nested-container"></div></div></div><div class="col-md-6"><div class="nested-column" data-column="1"><div class="d-flex justify-content-between align-items-center mb-2"><strong class="small">2. Sütun</strong><div class="btn-group btn-group-sm"><button type="button" class="btn btn-outline-primary" data-nested-add="heading">Başlık</button><button type="button" class="btn btn-outline-info" data-nested-add="image">Görsel</button><button type="button" class="btn btn-outline-primary" data-nested-add="image_box">Görsel Kutusu</button><button type="button" class="btn btn-outline-success" data-nested-add="button">Buton</button><button type="button" class="btn btn-outline-danger" data-nested-add="video">Video</button><button type="button" class="btn btn-outline-secondary" data-nested-add="text">Metin</button></div></div><div class="nested-container"></div></div></div></div></div>
    </div>
</template>

<template id="tpl-three_column">
    <div class="module-block card border-warning border-2 shadow-sm mb-3" draggable="true" data-type="three_column">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2"><span class="module-title text-warning"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-th me-2"></i>3 Sütun</span><div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-light duplicate-block"><i class="fas fa-copy"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div></div>
        <div class="card-body module-body"><input type="hidden" name="content[__ID__][type]" value="three_column"><div class="row g-3"><div class="col-md-4"><div class="nested-column" data-column="0"><div class="d-flex justify-content-between align-items-center mb-2"><strong class="small">1. Sütun</strong><div class="btn-group btn-group-sm"><button type="button" class="btn btn-outline-primary" data-nested-add="heading">Başlık</button><button type="button" class="btn btn-outline-info" data-nested-add="image">Görsel</button><button type="button" class="btn btn-outline-primary" data-nested-add="image_box">Görsel Kutusu</button><button type="button" class="btn btn-outline-success" data-nested-add="button">Buton</button><button type="button" class="btn btn-outline-danger" data-nested-add="video">Video</button><button type="button" class="btn btn-outline-secondary" data-nested-add="text">Metin</button></div></div><div class="nested-container"></div></div></div><div class="col-md-4"><div class="nested-column" data-column="1"><div class="d-flex justify-content-between align-items-center mb-2"><strong class="small">2. Sütun</strong><div class="btn-group btn-group-sm"><button type="button" class="btn btn-outline-primary" data-nested-add="heading">Başlık</button><button type="button" class="btn btn-outline-info" data-nested-add="image">Görsel</button><button type="button" class="btn btn-outline-primary" data-nested-add="image_box">Görsel Kutusu</button><button type="button" class="btn btn-outline-success" data-nested-add="button">Buton</button><button type="button" class="btn btn-outline-danger" data-nested-add="video">Video</button><button type="button" class="btn btn-outline-secondary" data-nested-add="text">Metin</button></div></div><div class="nested-container"></div></div></div><div class="col-md-4"><div class="nested-column" data-column="2"><div class="d-flex justify-content-between align-items-center mb-2"><strong class="small">3. Sütun</strong><div class="btn-group btn-group-sm"><button type="button" class="btn btn-outline-primary" data-nested-add="heading">Başlık</button><button type="button" class="btn btn-outline-info" data-nested-add="image">Görsel</button><button type="button" class="btn btn-outline-primary" data-nested-add="image_box">Görsel Kutusu</button><button type="button" class="btn btn-outline-success" data-nested-add="button">Buton</button><button type="button" class="btn btn-outline-danger" data-nested-add="video">Video</button><button type="button" class="btn btn-outline-secondary" data-nested-add="text">Metin</button></div></div><div class="nested-container"></div></div></div></div></div>
    </div>
</template>

<template id="tpl-four_column">
    <div class="module-block card border-warning border-2 shadow-sm mb-3" draggable="true" data-type="four_column">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2"><span class="module-title text-warning"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-th-large me-2"></i>4 Sütun</span><div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-light duplicate-block"><i class="fas fa-copy"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div></div>
        <div class="card-body module-body"><input type="hidden" name="content[__ID__][type]" value="four_column"><div class="row g-3">
            <div class="col-md-3"><div class="nested-column" data-column="0"><strong class="small d-block mb-2">1. Sütun</strong><div class="nested-toolbar mb-2"><button type="button" class="btn btn-outline-primary btn-sm" data-nested-add="heading">Başlık</button><button type="button" class="btn btn-outline-info btn-sm" data-nested-add="image">Görsel</button><button type="button" class="btn btn-outline-success btn-sm" data-nested-add="button">Buton</button><button type="button" class="btn btn-outline-danger btn-sm" data-nested-add="video">Video</button><button type="button" class="btn btn-outline-secondary btn-sm" data-nested-add="text">Metin</button></div><div class="nested-container"></div></div></div>
            <div class="col-md-3"><div class="nested-column" data-column="1"><strong class="small d-block mb-2">2. Sütun</strong><div class="nested-toolbar mb-2"><button type="button" class="btn btn-outline-primary btn-sm" data-nested-add="heading">Başlık</button><button type="button" class="btn btn-outline-info btn-sm" data-nested-add="image">Görsel</button><button type="button" class="btn btn-outline-success btn-sm" data-nested-add="button">Buton</button><button type="button" class="btn btn-outline-danger btn-sm" data-nested-add="video">Video</button><button type="button" class="btn btn-outline-secondary btn-sm" data-nested-add="text">Metin</button></div><div class="nested-container"></div></div></div>
            <div class="col-md-3"><div class="nested-column" data-column="2"><strong class="small d-block mb-2">3. Sütun</strong><div class="nested-toolbar mb-2"><button type="button" class="btn btn-outline-primary btn-sm" data-nested-add="heading">Başlık</button><button type="button" class="btn btn-outline-info btn-sm" data-nested-add="image">Görsel</button><button type="button" class="btn btn-outline-success btn-sm" data-nested-add="button">Buton</button><button type="button" class="btn btn-outline-danger btn-sm" data-nested-add="video">Video</button><button type="button" class="btn btn-outline-secondary btn-sm" data-nested-add="text">Metin</button></div><div class="nested-container"></div></div></div>
            <div class="col-md-3"><div class="nested-column" data-column="3"><strong class="small d-block mb-2">4. Sütun</strong><div class="nested-toolbar mb-2"><button type="button" class="btn btn-outline-primary btn-sm" data-nested-add="heading">Başlık</button><button type="button" class="btn btn-outline-info btn-sm" data-nested-add="image">Görsel</button><button type="button" class="btn btn-outline-success btn-sm" data-nested-add="button">Buton</button><button type="button" class="btn btn-outline-danger btn-sm" data-nested-add="video">Video</button><button type="button" class="btn btn-outline-secondary btn-sm" data-nested-add="text">Metin</button></div><div class="nested-container"></div></div></div>
        </div></div>
    </div>
</template>

<template id="tpl-hero">
    <div class="module-block card border-danger border-2 shadow-sm mb-3" draggable="true" data-type="hero">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2"><span class="module-title text-danger"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-star me-2"></i>Hero Alanı</span><div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-light duplicate-block"><i class="fas fa-copy"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div></div>
        <div class="card-body module-body"><input type="hidden" name="content[__ID__][type]" value="hero"><div class="row g-2"><div class="col-md-6"><label class="small text-muted">Ana başlık</label><input type="text" name="content[__ID__][data][title]" class="form-control"></div><div class="col-md-6"><label class="small text-muted">Arka plan görseli</label> <!-- type="url" -> type="text" olarak güncellendi --><input type="text" name="content[__ID__][data][background]" class="form-control" placeholder="/gorsel-yolu veya https://..."></div><div class="col-12"><label class="small text-muted">Açıklama</label><textarea name="content[__ID__][data][text]" class="form-control rich-text" rows="3"></textarea></div></div></div>
    </div>
</template>

<template id="tpl-features">
    <div class="module-block card border-dark border-2 shadow-sm mb-3" draggable="true" data-type="features">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2"><span class="module-title text-dark"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-list-ul me-2"></i>Özellik Listesi</span><div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-light duplicate-block"><i class="fas fa-copy"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div></div>
        <div class="card-body module-body"><input type="hidden" name="content[__ID__][type]" value="features"><label class="small text-muted">Liste başlığı</label><input type="text" name="content[__ID__][data][title]" class="form-control mb-2"><label class="small text-muted">Maddeler (her satıra bir madde)</label><textarea name="content[__ID__][data][items]" class="form-control rich-text" rows="5" placeholder="Hızlı kurulum\nMobil uyumlu tasarım\SEO dostu yapı"></textarea></div>
    </div>
</template>

<template id="tpl-video">
    <div class="module-block card border-danger border-2 shadow-sm mb-3" draggable="true" data-type="video">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2"><span class="module-title text-danger"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-video me-2"></i>Video</span><div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-light duplicate-block"><i class="fas fa-copy"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div></div>
        <div class="card-body module-body">
            <input type="hidden" name="content[__ID__][type]" value="video">
            <label class="small text-muted">YouTube bağlantısı veya video yolu</label>
            <div class="input-group mb-1"><input type="text" name="content[__ID__][data][url]" data-video-url class="form-control" placeholder="https://youtu.be/... veya /uploads/video.mp4"><button type="button" class="btn btn-outline-primary btn-select-media" data-media-kind="video"><i class="fas fa-folder-open"></i> Videolardan seç</button></div>
            <div class="form-text mb-2">YouTube paylaşım linkini olduğu gibi yapıştırın; gömülü olarak gösterilir. Yerel dosya için aşağıdan yükleyin veya ortam kütüphanesinden seçin.</div>
            <label class="small text-muted">Bilgisayarınızdan video yükle (MP4, WebM, MOV — en fazla 200 MB)</label>
            <input type="file" name="content[__ID__][data][video_file]" data-video-file class="form-control form-control-sm mb-3" accept="video/mp4,video/webm,video/quicktime">
            <div class="row g-2"><div class="col-md-6"><label class="small text-muted">Başlık</label><input type="text" name="content[__ID__][data][title]" class="form-control"></div><div class="col-md-6"><label class="small text-muted">Oran</label><select name="content[__ID__][data][ratio]" class="form-select"><option value="16by9">16:9</option><option value="4by3">4:3</option></select></div></div>
        </div>
    </div>
</template>

<template id="tpl-quote">
    <div class="module-block card border-secondary border-2 shadow-sm mb-3" draggable="true" data-type="quote">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2"><span class="module-title text-secondary"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-quote-left me-2"></i>Alıntı</span><div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-light duplicate-block"><i class="fas fa-copy"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div></div>
        <div class="card-body module-body"><input type="hidden" name="content[__ID__][type]" value="quote"><textarea name="content[__ID__][data][text]" class="form-control rich-text mb-2" rows="3" placeholder="Alıntı metni..."></textarea><input type="text" name="content[__ID__][data][author]" class="form-control" placeholder="Yazar veya kaynak"></div>
    </div>
</template>

<template id="tpl-divider">
    <div class="module-block card border-secondary border-2 shadow-sm mb-3" draggable="true" data-type="divider">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2"><span class="module-title text-secondary"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-minus me-2"></i>Ayırıcı</span><div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div></div>
        <div class="card-body module-body"><input type="hidden" name="content[__ID__][type]" value="divider"><div class="row g-2"><div class="col-md-6"><label class="small text-muted">Stil</label><select name="content[__ID__][data][style]" class="form-select"><option value="solid">Düz</option><option value="dashed">Kesikli</option><option value="dotted">Noktalı</option></select></div><div class="col-md-6"><label class="small text-muted">Renk</label><input type="text" name="content[__ID__][data][color]" class="form-control" placeholder="#dddddd"></div></div></div>
    </div>
</template>

<template id="tpl-spacer">
    <div class="module-block card border-secondary border-2 shadow-sm mb-3" draggable="true" data-type="spacer">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2"><span class="module-title text-secondary"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-arrows-alt-v me-2"></i>Boşluk</span><div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div></div>
        <div class="card-body module-body"><input type="hidden" name="content[__ID__][type]" value="spacer"><label class="small text-muted">Boşluk yüksekliği (px)</label><input type="number" name="content[__ID__][data][height]" class="form-control" value="40" min="1" max="500"></div>
    </div>
</template>

<template id="tpl-html">
    <div class="module-block card border-dark border-2 shadow-sm mb-3" draggable="true" data-type="html">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2"><span class="module-title text-dark"><i class="fas fa-grip-vertical drag-handle me-2"></i><i class="fas fa-code me-2"></i>Özel HTML</span><div class="btn-group btn-group-sm"><button type="button" class="btn btn-light toggle-block"><i class="fas fa-chevron-up"></i></button><button type="button" class="btn btn-light duplicate-block"><i class="fas fa-copy"></i></button><button type="button" class="btn btn-danger remove-block"><i class="fas fa-trash"></i></button></div></div>
        <div class="card-body module-body"><input type="hidden" name="content[__ID__][type]" value="html"><div class="alert alert-warning py-2 small"><i class="fas fa-shield-alt me-1"></i>Yalnızca güvendiğiniz HTML/iframe kodlarını kullanın.</div><textarea name="content[__ID__][data]" class="form-control bg-dark text-warning font-monospace" rows="6" placeholder="<div>...</div> veya <iframe ...></iframe>"></textarea></div>
    </div>
</template>

<div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable"><div class="modal-content"><div class="modal-header"><h5 class="modal-title"><i class="fas fa-eye me-2"></i>Sayfa Önizlemesi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body" id="preview-content"></div></div></div>
</div>

<div class="modal fade" id="mediaSelectorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title"><i class="fas fa-images me-2"></i>Ortam Kütüphanesinden Seç</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Kapat"></button>
            </div>
            <div class="modal-body bg-light">
                <div class="row g-3" id="media-selector-grid">
                    <div class="col-12 text-center py-5 text-muted">
                        <i class="fas fa-spinner fa-spin fa-2x mb-2"></i><br>Görseller yükleniyor...
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .builder-drop-zone { min-height: 430px; border: 2px dashed #d9dee7; border-radius: .5rem; padding: .75rem; transition: .2s; }
    .builder-drop-zone.drag-over { border-color: #0d6efd; background: #eef6ff; }
    .module-block { transition: box-shadow .2s, opacity .2s; }
    .module-block.dragging { opacity: .45; }
    .drag-handle { cursor: grab; color: #adb5bd; }
    .drag-handle:active { cursor: grabbing; }
    .module-block.is-collapsed .module-body { display: none; }
    .module-block.is-collapsed .toggle-block i { transform: rotate(180deg); }
    .font-monospace { font-size: .85rem; }
    .nested-column { min-height: 130px; padding: .75rem; border: 1px dashed #cbd5e1; border-radius: .45rem; background: #fff; }
    .nested-container:empty::before { content: 'Bu sütuna modül ekleyin'; display: block; color: #adb5bd; font-size: .78rem; text-align: center; padding: .8rem .2rem; }
    .nested-column { min-width: 0; overflow: hidden; }
    .nested-toolbar { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .35rem; }
    .nested-toolbar .btn { width: 100%; min-width: 0; white-space: normal; overflow-wrap: anywhere; line-height: 1.15; padding: .32rem .25rem; font-size: .74rem; }
    @media (max-width: 575.98px) { .nested-toolbar { grid-template-columns: 1fr; } }

    .nested-toolbar { display:flex; flex-wrap:wrap; gap:.3rem; }
    .nested-toolbar .btn { flex:1 1 auto; min-width:0; white-space:normal; line-height:1.15; padding:.3rem .38rem; }
    .page-settings-card { position:relative; z-index:1; }
    .nested-block { border: 1px solid #dee2e6; border-radius: .35rem; padding: .55rem; margin-bottom: .55rem; background: #f8fafc; }
    .nested-block:last-child { margin-bottom: 0; }
    .nested-block-title { font-size: .78rem; font-weight: 600; color: #495057; }
    .column-width-control { max-width: 130px; }
</style>

<script>
(function () {
    const container = document.getElementById('block-container');
    const emptyState = document.getElementById('empty-state');
    const dropZone = document.getElementById('drop-zone');
    const count = document.getElementById('block-count');
    let nextId = Date.now();
    let slugTouched = false;

    function initRichEditors(root = document) {
        if (!window.tinymce) return;
        root.querySelectorAll('textarea.rich-text:not(.tiny-ready)').forEach(function (textarea) {
            textarea.classList.add('tiny-ready');
            tinymce.init({
                target: textarea,
                height: 220,
                menubar: 'file edit view insert format tools table help',
                plugins: 'advlist autolink lists link image media table code fullscreen searchreplace wordcount visualblocks emoticons',
                toolbar: 'undo redo | blocks | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright | bullist numlist | link image media table | code fullscreen',
                branding: false,
                promotion: false,
                language: 'tr',
                language_url: 'https://cdn.jsdelivr.net/npm/tinymce-i18n@26.9.14/langs7/tr.js',
                setup: function (editor) { editor.on('change keyup', function () { editor.save(); }); }
            });
        });
    }

    /* JS İçindeki type="url" Alanları da type="text" Olarak Güncellendi */
    function nestedBlockHtml(parentId, columnIndex, type, blockId) {
        const prefix = `content[${parentId}][data][columns][${columnIndex}][blocks][${blockId}]`;
        const remove = '<button type="button" class="btn btn-sm btn-outline-danger nested-remove"><i class="fas fa-trash"></i></button>';
        if (type === 'heading') return `<div class="nested-block" data-nested-type="heading"><input type="hidden" name="${prefix}[type]" value="heading"><div class="d-flex justify-content-between mb-1"><span class="nested-block-title"><i class="fas fa-heading me-1"></i>Başlık</span>${remove}</div><input type="text" name="${prefix}[data][text]" class="form-control form-control-sm" placeholder="Başlık"></div>`;
        if (type === 'image') return `<div class="nested-block" data-nested-type="image"><input type="hidden" name="${prefix}[type]" value="image"><div class="d-flex justify-content-between mb-1"><span class="nested-block-title"><i class="fas fa-image me-1"></i>Görsel</span>${remove}</div><div class="input-group input-group-sm mb-1"><input type="text" name="${prefix}[data][url]" class="form-control form-control-sm" placeholder="Görsel URL"><button class="btn btn-outline-primary btn-select-media" type="button"><i class="fas fa-folder-open"></i> Seç</button></div><input type="text" name="${prefix}[data][alt]" class="form-control form-control-sm mb-1" placeholder="Alt etiketi"><input type="text" name="${prefix}[data][link]" class="form-control form-control-sm mb-1" placeholder="Tıklanma Linki (Opsiyonel)"><label class="small text-muted"><input type="checkbox" name="${prefix}[data][target]" value="_blank"> Yeni sekmede aç</label></div>`;
        if (type === 'image_box') return `<div class="nested-block" data-nested-type="image_box"><input type="hidden" name="${prefix}[type]" value="image_box"><div class="d-flex justify-content-between mb-1"><span class="nested-block-title"><i class="fas fa-id-card me-1"></i>Görsel Kutusu</span>${remove}</div><div class="input-group input-group-sm mb-1"><input type="text" name="${prefix}[data][url]" class="form-control form-control-sm" placeholder="Görsel URL"><button class="btn btn-outline-primary btn-select-media" type="button"><i class="fas fa-folder-open"></i> Seç</button></div><div class="row g-1 mb-1"><div class="col-6"><input type="text" name="${prefix}[data][title]" class="form-control form-control-sm" placeholder="Üst başlık"></div><div class="col-6"><input type="text" name="${prefix}[data][subtitle]" class="form-control form-control-sm" placeholder="Alt başlık"></div></div><input type="text" name="${prefix}[data][link]" class="form-control form-control-sm mb-1" placeholder="Bağlantı URL"><div class="row g-1"><div class="col-6"><input type="text" name="${prefix}[data][link_text]" class="form-control form-control-sm" placeholder="Link metni"></div><div class="col-6"><select name="${prefix}[data][position]" class="form-select form-select-sm"><option value="top">Görsel üstte</option><option value="left">Görsel solda</option><option value="right">Görsel sağda</option></select></div></div><label class="small mt-1"><input type="checkbox" name="${prefix}[data][target]" value="_blank"> Yeni sekmede aç</label></div>`;
        if (type === 'button') return `<div class="nested-block" data-nested-type="button"><input type="hidden" name="${prefix}[type]" value="button"><div class="d-flex justify-content-between mb-1"><span class="nested-block-title"><i class="fas fa-mouse-pointer me-1"></i>Buton</span>${remove}</div><input type="text" name="${prefix}[data][text]" class="form-control form-control-sm mb-1" value="Daha Fazla Bilgi" placeholder="Buton metni"><input type="text" name="${prefix}[data][url]" class="form-control form-control-sm" placeholder="Buton bağlantısı"></div>`;
        if (type === 'video') return `<div class="nested-block" data-nested-type="video"><input type="hidden" name="${prefix}[type]" value="video"><div class="d-flex justify-content-between mb-1"><span class="nested-block-title"><i class="fas fa-video me-1"></i>Video</span>${remove}</div><div class="input-group input-group-sm mb-1"><input type="text" name="${prefix}[data][url]" data-video-url class="form-control" placeholder="YouTube paylaşım linki veya /uploads/video.mp4"><button type="button" class="btn btn-outline-primary btn-select-media" data-media-kind="video" title="Ortam kütüphanesinden video seç"><i class="fas fa-folder-open"></i></button></div><div class="form-text mb-1">YouTube linki otomatik gömülür.</div><label class="small text-muted">Yerel video yükle (MP4/WebM/MOV, en fazla 200 MB)</label><input type="file" name="${prefix}[data][video_file]" data-video-file class="form-control form-control-sm" accept="video/mp4,video/webm,video/quicktime"></div>`;
        return `<div class="nested-block" data-nested-type="text"><input type="hidden" name="${prefix}[type]" value="text"><div class="d-flex justify-content-between mb-1"><span class="nested-block-title"><i class="fas fa-align-left me-1"></i>Metin</span>${remove}</div><textarea name="${prefix}[data][text]" class="form-control rich-text" rows="3" placeholder="Metin"></textarea></div>`;
    }

    function addNestedBlock(column, type, values = null) {
        const parent = column.closest('.module-block');
        const parentId = parent.querySelector('input[name$="[type]"]').name.match(/content\[([^\]]+)\]/)[1];
        const columnIndex = column.dataset.column;
        const blockId = Date.now() + Math.floor(Math.random() * 10000);
        const target = column.querySelector('.nested-container');
        target.insertAdjacentHTML('beforeend', nestedBlockHtml(parentId, columnIndex, type, blockId));
        if (values) target.lastElementChild.querySelectorAll('input, textarea, select').forEach(field => { const match = field.name.match(/\[data\]\[([^\]]+)\]$/); const key = match ? match[1] : null; if (field.type === 'file') return; if (key && values[key] !== undefined) { if (field.type === 'checkbox') field.checked = values[key] === true || values[key] === field.value; else field.value = values[key]; } });
        initRichEditors(target.lastElementChild);
    }

    function initializeColumnWidths(module) {
        const columns = module.querySelectorAll('.nested-column');
        const defaultWidth = (100 / (columns.length || 1)).toFixed(2);
        columns.forEach((column, index) => {
            if (column.querySelector('.column-width-input')) return;
            const parentId = module.querySelector('input[name$="[type]"]').name.match(/content\[([^\]]+)\]/)[1];
            column.insertAdjacentHTML('afterbegin', `<div class="column-style-controls row g-2 mb-2"><div class="col-6"><label class="small text-muted">Genişlik (%)</label><input type="number" class="form-control form-control-sm column-width-input" name="content[${parentId}][data][columns][${index}][width]" value="${defaultWidth}" min="1" max="100" step="0.01"></div><div class="col-6"><label class="small text-muted">Kart arka planı</label><input type="color" class="form-control form-control-color column-background-input" name="content[${parentId}][data][columns][${index}][background_color]" value="#f8f9fa" title="Bu sütunun kart rengini seçin"></div></div>`);
        });
    }

    function initializeImageFiveItems(module) {
        const list = module.querySelector('[data-image-items]');
        if (!list) return;
        const match = module.querySelector('input[name$="[type]"]')?.name.match(/content\[([^\]]+)\]/);
        if (!match) return;
        const parentId = match[1];
        const cards = [...list.querySelectorAll('[data-image-item]')];
        cards.forEach((card, index) => {
            const wrapper = card.parentElement;
            wrapper.setAttribute('data-image-item-wrapper', '');
            card.dataset.imageIndex = index;
            const label = card.querySelector('[data-image-label]') || card.querySelector('strong.small');
            if (label) label.textContent = `Görsel ${index + 1}`;
            const header = card.querySelector('.d-flex.justify-content-between');
            if (header && !header.querySelector('[data-image-remove]')) {
                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'btn btn-sm btn-outline-danger';
                remove.dataset.imageRemove = '';
                remove.title = 'Bu görseli sil';
                remove.innerHTML = '<i class="fas fa-trash"></i> Sil';
                header.appendChild(remove);
            }
            const removeButton = header?.querySelector('[data-image-remove]');
            if (removeButton) removeButton.disabled = cards.length <= 1;
            card.querySelectorAll('[data-image-field]').forEach(field => {
                field.name = `content[${parentId}][data][items][${index}][${field.dataset.imageField}]`;
            });
        });
    }

    function addImageFiveItem(module) {
        const list = module.querySelector('[data-image-items]');
        const firstCard = list?.querySelector('[data-image-item]');
        if (!list || !firstCard) return;
        const wrapper = firstCard.parentElement.cloneNode(true);
        wrapper.querySelectorAll('[data-image-field]').forEach(field => {
            if (field.tagName === 'SELECT') field.value = '_self';
            else field.value = '';
        });
        list.appendChild(wrapper);
        initializeImageFiveItems(module);
    }

    function setImageFiveItems(module, parentId, items) {
        const list = module.querySelector('[data-image-items]');
        if (!list) return;
        const normalized = Array.isArray(items) ? items : Object.values(items || {});
        const desiredCount = Math.max(1, normalized.length);
        let cards = [...list.querySelectorAll('[data-image-item]')];
        while (cards.length > desiredCount) {
            cards.pop().parentElement.remove();
        }
        while (cards.length < desiredCount) {
            addImageFiveItem(module);
            cards = [...list.querySelectorAll('[data-image-item]')];
        }
        initializeImageFiveItems(module);
        cards = [...list.querySelectorAll('[data-image-item]')];
        cards.forEach((card, index) => {
            const item = normalized[index] || {};
            card.querySelectorAll('[data-image-field]').forEach(field => {
                const value = item[field.dataset.imageField];
                if (value !== undefined && value !== null) field.value = value;
                else if (field.tagName === 'SELECT') field.value = '_self';
                else field.value = '';
            });
        });
        initializeImageFiveItems(module);
    }

    function refreshState() {
        const total = container.querySelectorAll('.module-block').length;
        emptyState.style.display = total ? 'none' : 'block';
        count.textContent = total + ' blok';
    }

    function addBlock(type, sourceHtml = null) {
        const template = document.getElementById('tpl-' + type);
        if (!template) return;
        const id = nextId++;
        const html = (sourceHtml || template.innerHTML).replace(/__ID__/g, id);
        container.insertAdjacentHTML('beforeend', html);
        if (type === 'slider') updateSliderSlideRow(container.lastElementChild.querySelector('[data-slider-slide]'));
        initializeColumnWidths(container.lastElementChild);
        if (type === 'image_five') initializeImageFiveItems(container.lastElementChild);
        initRichEditors(container.lastElementChild);
        refreshState();
        container.lastElementChild?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    document.querySelectorAll('[data-add]').forEach(btn => {
        btn.addEventListener('click', () => addBlock(btn.dataset.add));
    });

    document.addEventListener('change', function (event) {
        const sliderTypeSelect = event.target.closest('[data-slider-field="type"]');
        if (sliderTypeSelect) updateSliderSlideRow(sliderTypeSelect.closest('[data-slider-slide]'));
    });

    document.addEventListener('click', function (event) {
        const addButton = event.target.closest('[data-nested-add]');
        if (addButton) addNestedBlock(addButton.closest('.nested-column'), addButton.dataset.nestedAdd);
        if (event.target.closest('.nested-remove')) event.target.closest('.nested-block').remove();
        const imageAddButton = event.target.closest('[data-image-add]');
        if (imageAddButton) addImageFiveItem(imageAddButton.closest('.module-block'));
        const imageRemoveButton = event.target.closest('[data-image-remove]');
        if (imageRemoveButton) {
            const module = imageRemoveButton.closest('.module-block');
            if (module.querySelectorAll('[data-image-item]').length > 1) {
                imageRemoveButton.closest('[data-image-item-wrapper]').remove();
                initializeImageFiveItems(module);
            }
        }
        const iconAddButton = event.target.closest('[data-icon-add]');
        if (iconAddButton) {
            const module = iconAddButton.closest('.module-block');
            const parentId = module.querySelector('input[name$="[type]"]').name.match(/content\[([^\]]+)\]/)[1];
            addIconItem(module, parentId);
        }
        const iconRemoveButton = event.target.closest('[data-icon-remove]');
        if (iconRemoveButton) iconRemoveButton.closest('[data-icon-item]').remove();
        const logoAddButton = event.target.closest('[data-logo-add]');
        if (logoAddButton) {
            const module = logoAddButton.closest('.module-block');
            const parentId = module.querySelector('input[name$="[type]"]').name.match(/content\[([^\]]+)\]/)[1];
            addLogoItem(module, parentId);
        }
        const logoRemoveButton = event.target.closest('[data-logo-remove]');
        if (logoRemoveButton) logoRemoveButton.closest('[data-logo-item]').remove();
        const sliderAddButton = event.target.closest('[data-slider-add]');
        if (sliderAddButton) {
            const module = sliderAddButton.closest('.module-block');
            const parentId = module.querySelector('input[name$="[type]"]').name.match(/content\[([^\]]+)\]/)[1];
            addSliderSlide(module, parentId);
        }
        const sliderRemoveButton = event.target.closest('[data-slider-remove]');
        if (sliderRemoveButton) {
            const list = sliderRemoveButton.closest('[data-slider-slides]');
            sliderRemoveButton.closest('[data-slider-slide]').remove();
            if (list && !list.querySelector('[data-slider-slide]')) {
                const module = list.closest('.module-block');
                const parentId = module.querySelector('input[name$="[type]"]').name.match(/content\[([^\]]+)\]/)[1];
                addSliderSlide(module, parentId);
            }
        }
        const sliderTypeSelect = event.target.closest('[data-slider-field="type"]');
        if (sliderTypeSelect) updateSliderSlideRow(sliderTypeSelect.closest('[data-slider-slide]'));
    });


    let nextIconItemId = Date.now();
    function addIconItem(module, parentId, values = {}, itemIndex = null) {
        const list = module.querySelector('[data-icon-items]');
        if (!list) return;
        const index = itemIndex === null ? nextIconItemId++ : itemIndex;
        const html = `<div class="icon-list-item border rounded p-2 mb-2" data-icon-item data-item-index="__INDEX__">       <div class="row g-2 align-items-end">         <div class="col-md-3"><label class="small text-muted">İkon sınıfı</label><input type="text" data-icon-field="icon" name="content[__PARENT__][data][items][__INDEX__][icon]" class="form-control form-control-sm" value="fas fa-star" placeholder="fas fa-star"></div>         <div class="col-md-3"><label class="small text-muted">Metin</label><input type="text" data-icon-field="label" name="content[__PARENT__][data][items][__INDEX__][label]" class="form-control form-control-sm" placeholder="Liste öğesi"></div>         <div class="col-md-4"><label class="small text-muted">Bağlantı (isteğe bağlı)</label><input type="text" data-icon-field="link" name="content[__PARENT__][data][items][__INDEX__][link]" class="form-control form-control-sm" placeholder="/sayfa veya https://..."></div>         <div class="col-md-2"><label class="small text-muted">Açılış</label><div class="d-flex gap-1"><select data-icon-field="target" name="content[__PARENT__][data][items][__INDEX__][target]" class="form-select form-select-sm"><option value="_self">Aynı sekme</option><option value="_blank">Yeni sekme</option></select><button type="button" class="btn btn-sm btn-outline-danger" data-icon-remove title="Satırı sil"><i class="fas fa-trash"></i></button></div></div>       </div>     </div>`.replaceAll('__PARENT__', parentId).replaceAll('__INDEX__', index);
        list.insertAdjacentHTML('beforeend', html);
        const row = list.lastElementChild;
        row.querySelectorAll('[data-icon-field]').forEach(field => {
            const value = values[field.dataset.iconField];
            if (value !== undefined && value !== null) field.value = value;
        });
    }

    function setIconItems(module, parentId, items) {
        const list = module.querySelector('[data-icon-items]');
        if (!list) return;
        list.innerHTML = '';
        const normalized = Array.isArray(items) ? items : Object.values(items || {});
        if (normalized.length) normalized.forEach((item, index) => addIconItem(module, parentId, item || {}, index));
        else addIconItem(module, parentId, { icon: 'fas fa-star' }, 0);
    }

    window.pageBuilderAddNestedBlock = addNestedBlock;
    window.pageBuilderInitializeColumnWidths = initializeColumnWidths;
    window.pageBuilderInitRichEditors = initRichEditors;
    window.pageBuilderSetImageFiveItems = setImageFiveItems;
    window.pageBuilderInitializeImageFiveItems = initializeImageFiveItems;

    let nextLogoItemId = Date.now();
    function addLogoItem(module, parentId, values = {}, itemIndex = null) {
        const list = module.querySelector('[data-logo-items]');
        if (!list) return;
        const index = itemIndex === null ? nextLogoItemId++ : itemIndex;
        const html = `<div class="logo-carousel-item border rounded p-2 mb-2" data-logo-item data-item-index="__INDEX__">       <div class="row g-2 align-items-end">         <div class="col-md-4"><label class="small text-muted">Logo görseli</label><div class="input-group input-group-sm"><input type="text" data-logo-field="image" name="content[__PARENT__][data][items][__INDEX__][image]" class="form-control" placeholder="Görsel yolu / URL"><button type="button" class="btn btn-outline-primary btn-select-media"><i class="fas fa-folder-open"></i> Seç</button></div></div>         <div class="col-md-2"><label class="small text-muted">Logo adı / alt</label><input type="text" data-logo-field="alt" name="content[__PARENT__][data][items][__INDEX__][alt]" class="form-control form-control-sm" placeholder="Logo açıklaması"></div>         <div class="col-md-4"><label class="small text-muted">Bağlantı (isteğe bağlı)</label><input type="text" data-logo-field="link" name="content[__PARENT__][data][items][__INDEX__][link]" class="form-control form-control-sm" placeholder="https://..."></div>         <div class="col-md-2"><label class="small text-muted">Açılış</label><div class="d-flex gap-1"><select data-logo-field="target" name="content[__PARENT__][data][items][__INDEX__][target]" class="form-select form-select-sm"><option value="_self">Aynı sekme</option><option value="_blank">Yeni sekme</option></select><button type="button" class="btn btn-sm btn-outline-danger" data-logo-remove title="Satırı sil"><i class="fas fa-trash"></i></button></div></div>       </div>     </div>`.replaceAll('__PARENT__', parentId).replaceAll('__INDEX__', index);
        list.insertAdjacentHTML('beforeend', html);
        const row = list.lastElementChild;
        row.querySelectorAll('[data-logo-field]').forEach(field => {
            const value = values[field.dataset.logoField];
            if (value !== undefined && value !== null) field.value = value;
        });
    }
    function setLogoItems(module, parentId, items) {
        const list = module.querySelector('[data-logo-items]');
        if (!list) return;
        list.innerHTML = '';
        const normalized = Array.isArray(items) ? items : Object.values(items || {});
        if (normalized.length) normalized.forEach((item, index) => addLogoItem(module, parentId, item || {}, index));
        else addLogoItem(module, parentId, {}, 0);
    }

    window.pageBuilderSetIconItems = setIconItems;

    let nextSliderSlideId = Date.now();
    function updateSliderSlideRow(row) {
        if (!row) return;
        const type = row.querySelector('[data-slider-field="type"]')?.value || 'image';
        const videoSettings = row.querySelector('[data-video-settings]');
        if (videoSettings) videoSettings.style.display = type === 'image' ? 'none' : 'block';
        const videoUpload = row.querySelector('[data-video-upload]');
        if (videoUpload) videoUpload.style.display = type === 'local_video' ? 'block' : 'none';
        const source = row.querySelector('[data-slider-field="source"]');
        if (source) source.placeholder = type === 'image' ? 'Görsel URL veya medya yolu' : (type === 'local_video' ? 'MP4/WebM/MOV dosya yolu veya URL' : (type === 'youtube' ? 'YouTube video URL' : 'Vimeo video URL'));
        const sourcePicker = row.querySelector('[data-slider-source-picker]');
        if (sourcePicker) sourcePicker.dataset.mediaKind = type === 'image' ? 'image' : 'video';
    }
    function addSliderSlide(module, parentId, values = {}, itemIndex = null) {
        const list = module.querySelector('[data-slider-slides]');
        if (!list) return;
        const index = itemIndex === null ? nextSliderSlideId++ : itemIndex;
        const html = `<div class="slider-slide-editor border rounded p-3 mb-3" data-slider-slide data-slide-index="__INDEX__"> <div class="d-flex justify-content-between align-items-center mb-2"><strong class="small"><i class="fas fa-film me-1"></i>Slayt</strong><button type="button" class="btn btn-sm btn-outline-danger" data-slider-remove><i class="fas fa-trash"></i> Sil</button></div><div class="row g-2"><div class="col-md-3"><label class="small text-muted">Medya türü</label><select data-slider-field="type" name="content[__PARENT__][data][slides][__INDEX__][type]" class="form-select form-select-sm"><option value="image">Görsel</option><option value="local_video">Yerel video (MP4/WebM/MOV)</option><option value="youtube">YouTube</option><option value="vimeo">Vimeo</option></select></div><div class="col-md-9"><label class="small text-muted">Görsel, video veya YouTube/Vimeo URL</label><div class="input-group input-group-sm"><input type="text" data-slider-field="source" name="content[__PARENT__][data][slides][__INDEX__][source]" class="form-control" placeholder="Görsel/video URL veya medya yolu"><button type="button" class="btn btn-outline-primary btn-select-media"><i class="fas fa-folder-open"></i> Medyadan seç</button></div></div><div class="col-md-6 slider-upload-settings" data-video-upload><label class="small text-muted">Video dosyası yükle (MP4/WebM/MOV, en fazla 200 MB)</label><input type="file" data-slider-field="video_file" name="content[__PARENT__][data][slides][__INDEX__][video_file]" class="form-control form-control-sm" accept="video/mp4,video/webm,video/quicktime"><div class="form-text">Yüklenirse kaynak yolu kaydedilir.</div></div><div class="col-md-6"><label class="small text-muted">Video poster / kapak görseli (isteğe bağlı)</label><div class="input-group input-group-sm"><input type="text" data-slider-field="poster" name="content[__PARENT__][data][slides][__INDEX__][poster]" class="form-control" placeholder="Kapak görseli URL"><button type="button" class="btn btn-outline-primary btn-select-media"><i class="fas fa-image"></i> Seç</button></div></div><div class="col-md-3"><label class="small text-muted">Alt metin / video adı</label><input type="text" data-slider-field="alt" name="content[__PARENT__][data][slides][__INDEX__][alt]" class="form-control form-control-sm" placeholder="Erişilebilir açıklama"></div><div class="col-md-3"><label class="small text-muted">Odak noktası</label><select data-slider-field="position" name="content[__PARENT__][data][slides][__INDEX__][position]" class="form-select form-select-sm"><option value="center">Orta</option><option value="top">Üst</option><option value="bottom">Alt</option><option value="left">Sol</option><option value="right">Sağ</option></select></div><div class="col-md-6"><label class="small text-muted">Alt yazı (isteğe bağlı)</label><input type="text" data-slider-field="caption" name="content[__PARENT__][data][slides][__INDEX__][caption]" class="form-control form-control-sm" placeholder="Görsel/video üzerinde görünecek metin"></div><div class="col-md-4"><label class="small text-muted">Slayt bağlantısı (isteğe bağlı)</label><input type="text" data-slider-field="link" name="content[__PARENT__][data][slides][__INDEX__][link]" class="form-control form-control-sm" placeholder="https://... veya /sayfa"></div><div class="col-md-2"><label class="small text-muted">Bağlantı açılışı</label><select data-slider-field="target" name="content[__PARENT__][data][slides][__INDEX__][target]" class="form-select form-select-sm"><option value="_self">Aynı sekme</option><option value="_blank">Yeni sekme</option></select></div><div class="col-12 slider-video-settings" data-video-settings><div class="row g-2"><div class="col-md-2"><label class="small text-muted">Video kontrolleri</label><select data-slider-field="video_controls" name="content[__PARENT__][data][slides][__INDEX__][video_controls]" class="form-select form-select-sm"><option value="yes" selected>Göster</option><option value="no">Gizle</option></select></div><div class="col-md-2"><label class="small text-muted">Slayt açılınca oynat</label><select data-slider-field="video_autoplay" name="content[__PARENT__][data][slides][__INDEX__][video_autoplay]" class="form-select form-select-sm"><option value="no" selected>Hayır</option><option value="yes">Evet</option></select></div><div class="col-md-2"><label class="small text-muted">Sessiz başlat</label><select data-slider-field="video_muted" name="content[__PARENT__][data][slides][__INDEX__][video_muted]" class="form-select form-select-sm"><option value="yes" selected>Evet</option><option value="no">Hayır</option></select></div><div class="col-md-2"><label class="small text-muted">Videoyu döngüye al</label><select data-slider-field="video_loop" name="content[__PARENT__][data][slides][__INDEX__][video_loop]" class="form-select form-select-sm"><option value="no" selected>Hayır</option><option value="yes">Evet</option></select></div><div class="col-md-4"><label class="small text-muted">VTT altyazı dosyası URL (isteğe bağlı)</label><input type="text" data-slider-field="captions_url" name="content[__PARENT__][data][slides][__INDEX__][captions_url]" class="form-control form-control-sm" placeholder="/uploads/video.vtt"></div></div><div class="row g-2 mt-1"><div class="col-md-8"><label class="small text-muted">Alternatif video kaynağı (isteğe bağlı, ör. WebM)</label><input type="text" data-slider-field="fallback_source" name="content[__PARENT__][data][slides][__INDEX__][fallback_source]" class="form-control form-control-sm" placeholder="İkinci video URL / yolu"></div></div></div></div></div>`.replaceAll('__PARENT__', parentId).replaceAll('__INDEX__', index);
        list.insertAdjacentHTML('beforeend', html);
        const row = list.lastElementChild;
        row.querySelectorAll('[data-slider-field]').forEach(field => {
            const value = values[field.dataset.sliderField];
            if (value !== undefined && value !== null) field.value = value;
        });
        updateSliderSlideRow(row);
    }
    function setSliderSlides(module, parentId, slides) {
        const list = module.querySelector('[data-slider-slides]');
        if (!list) return;
        list.innerHTML = '';
        const normalized = Array.isArray(slides) ? slides : Object.values(slides || {});
        if (normalized.length) normalized.forEach((slide, index) => addSliderSlide(module, parentId, slide || {}, index));
        else addSliderSlide(module, parentId, {}, 0);
    }

    window.pageBuilderSetSliderSlides = setSliderSlides;
    window.pageBuilderSetLogoItems = setLogoItems;

    container.addEventListener('click', function (event) {
        const block = event.target.closest('.module-block');
        if (!block) return;
        if (event.target.closest('.remove-block')) {
            if (confirm('Bu bloğu silmek istediğinize emin misiniz?')) { block.remove(); refreshState(); }
        }
        if (event.target.closest('.toggle-block')) {
            block.classList.toggle('is-collapsed');
        }
        if (event.target.closest('.duplicate-block')) {
            const type = block.dataset.type;
            addBlock(type, block.outerHTML.replace(/content\[\d+\]/g, 'content[__ID__]'));
        }
    });

    container.addEventListener('input', function (event) {
        const counter = event.target.closest('.module-body')?.querySelector('.text-count');
        if (counter && event.target.tagName === 'TEXTAREA') counter.textContent = event.target.value.length;
    });

    let dragged = null;
    container.addEventListener('dragstart', e => {
        dragged = e.target.closest('.module-block');
        if (dragged) dragged.classList.add('dragging');
    });
    container.addEventListener('dragend', () => {
        if (dragged) dragged.classList.remove('dragging');
        dragged = null;
    });
    container.addEventListener('dragover', e => {
        e.preventDefault();
        const target = e.target.closest('.module-block');
        if (!dragged || !target || target === dragged) return;
        const rect = target.getBoundingClientRect();
        container.insertBefore(dragged, e.clientY < rect.top + rect.height / 2 ? target : target.nextSibling);
    });

    document.getElementById('page-title').addEventListener('input', function () {
        if (slugTouched) return;
        document.getElementById('page-slug').value = this.value.toLocaleLowerCase('tr-TR').replace(/[ğüşıöç]/g, c => ({ğ:'g',ü:'u',ş:'s',ı:'i',ö:'o',ç:'c'})[c]).replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    });
    document.getElementById('page-slug').addEventListener('input', () => slugTouched = true);
    document.querySelector('[name="meta_description"]').addEventListener('input', function () { document.getElementById('meta-count').textContent = this.value.length; });

    dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('drag-over'); });
    dropZone.addEventListener('dragleave', () => dropZone.classList.remove('drag-over'));
    dropZone.addEventListener('drop', () => dropZone.classList.remove('drag-over'));

    document.getElementById('previewBtn').addEventListener('click', function () {
        const preview = document.getElementById('preview-content');
        preview.innerHTML = '';
        container.querySelectorAll('.module-block').forEach(block => {
            const type = block.dataset.type;
            const values = [...block.querySelectorAll('input, textarea, select')].reduce((o, el) => { o[el.name.split('][').pop().replace(']', '')] = el.value; return o; }, {});
            let html = '';
            if (type === 'heading') html = `<${values.level || 'h2'} class="mb-3 text-${values.align || 'start'}">${escapeHtml(values.text || '')}</${values.level || 'h2'}>`;
            else if (type === 'text') html = `<p class="mb-4" style="white-space:pre-line">${escapeHtml(values.text || '')}</p>`;
            else if (type === 'image' && values.url) {
                const bgMode = values.background_mode === 'custom' ? 'custom' : 'transparent';
                const bgColor = /^#[0-9a-f]{6}$/i.test(values.background_color || '') ? values.background_color : '#f8f9fa';
                const padding = Math.max(0, Math.min(64, parseInt(values.card_padding || '0', 10) || 0));
                let imgHtml = `<img src="${escapeAttr(values.url)}" alt="${escapeAttr(values.alt || '')}" class="img-fluid mb-4" style="max-width:${values.width || 100}%">`;
                if(values.link) imgHtml = `<a href="${escapeAttr(values.link)}" target="${values.target === '_blank' || values.target === true ? '_blank' : '_self'}">${imgHtml}</a>`;
                html = bgMode === 'custom' ? `<figure class="mb-4 rounded" style="background:${bgColor};padding:${padding}px">${imgHtml}</figure>` : imgHtml;
            }

            else if (['two_column', 'three_column', 'four_column'].includes(type)) {
                const columnCards = [...block.querySelectorAll('.nested-column')].map(column => {
                    const width = Math.max(1, Math.min(100, parseFloat(column.querySelector('.column-width-input')?.value || 0) || 100 / block.querySelectorAll('.nested-column').length));
                    const bg = /^#[0-9a-f]{6}$/i.test(column.querySelector('.column-background-input')?.value || '') ? column.querySelector('.column-background-input').value : '#f8f9fa';
                    const body = [...column.querySelectorAll('.nested-block')].map(item => {
                        const field = selector => item.querySelector(selector)?.value || '';
                        const nestedType = item.dataset.nestedType;
                        if (nestedType === 'heading') return `<h4>${escapeHtml(field('[name$="[data][text]"]'))}</h4>`;
                        if (nestedType === 'image' || nestedType === 'image_box') {
                            const url = field('[name$="[data][url]"]');
                            if (!url) return '';
                            const image = `<img src="${escapeAttr(url)}" alt="${escapeAttr(field('[name$="[data][alt]"]'))}" class="img-fluid rounded mb-2">`;
                            return nestedType === 'image_box' ? `${image}<strong>${escapeHtml(field('[name$="[data][title]"]'))}</strong><div>${escapeHtml(field('[name$="[data][subtitle]"]'))}</div>` : image;
                        }
                        if (nestedType === 'button') return `<p><a class="btn btn-primary" href="${escapeAttr(field('[name$="[data][url]"]') || '#')}">${escapeHtml(field('[name$="[data][text]"]') || 'Buton')}</a></p>`;
                        if (nestedType === 'video') return renderVideoPreview(field('[name$="[data][url]"]'), 'Video', '16by9');
                        return `<p>${escapeHtml(field('[name$="[data][text]"]'))}</p>`;
                    }).join('');
                    return `<div style="flex:0 0 ${width}%;max-width:${width}%;min-width:0"><div class="h-100 rounded" style="background:${bg};padding:20px">${body || '<span class="text-muted">İçerik ekleyin</span>'}</div></div>`;
                }).join('');
                html = `<div class="d-flex gap-3 mb-4">${columnCards}</div>`;
            }

            else if (type === 'video') {
                const videoUrl = block.querySelector('[name$="[data][url]"]')?.value || '';
                const videoTitle = block.querySelector('[name$="[data][title]"]')?.value || 'Video';
                const videoRatio = block.querySelector('[name$="[data][ratio]"]')?.value || '16by9';
                html = renderVideoPreview(videoUrl, videoTitle, videoRatio);
            }

            else if (type === 'image_five') {
                const title = block.querySelector('[name$="[data][title]"]')?.value || '';
                const layout = block.querySelector('[name$="[data][items_layout]"]')?.value === 'row' ? 'row' : 'grid';
                const palette = {
                    light: ['#f8f9fa', '#212529'], white: ['#ffffff', '#212529'], blue: ['#eaf2ff', '#12345a'],
                    purple: ['#f1e8ff', '#34204c'], green: ['#e7f8ee', '#173d28'],
                    sunset: ['linear-gradient(135deg,#fff1e6,#ffe0ec)', '#43243b'],
                    ocean: ['linear-gradient(135deg,#dff6ff,#e4e8ff)', '#163b55']
                };
                const choice = block.querySelector('[name$="[data][card_background]"]')?.value || 'light';
                const custom = block.querySelector('[name$="[data][background_color]"]')?.value || '#f8f9fa';
                const bg = choice === 'custom' ? ( /^#[0-9a-f]{6}$/i.test(custom) ? custom : '#f8f9fa') : (palette[choice] || palette.light)[0];
                const color = choice === 'custom' ? '#212529' : (palette[choice] || palette.light)[1];
                const cards = [...block.querySelectorAll('[data-image-item]')].map(card => {
                    const read = key => card.querySelector(`[data-image-field="${key}"]`)?.value || '';
                    const image = read('image'), alt = read('alt'), caption = read('caption'), href = safeHref(read('link'));
                    if (!image) return '';
                    let content = `<img src="${escapeAttr(image)}" alt="${escapeAttr(alt)}" class="img-fluid w-100" style="height:180px;object-fit:cover">`;
                    if (caption) content += `<div class="p-3 fw-semibold">${escapeHtml(caption)}</div>`;
                    const target = read('target') === '_blank' ? '_blank' : '_self';
                    const cardBody = `<div class="h-100 rounded overflow-hidden shadow-sm" style="background:${bg};color:${color}">${content}</div>`;
                    const itemStyle = layout === 'row' ? 'flex:1 0 180px;min-width:180px' : '';
                    return `<div class="${layout === 'row' ? '' : 'col-12 col-sm-6 col-lg'}" style="${itemStyle}"><div class="mb-2">${href ? `<a href="${escapeAttr(href)}" target="${target}"${target === '_blank' ? ' rel="noopener noreferrer"' : ''} class="text-decoration-none">${cardBody}</a>` : cardBody}</div></div>`;
                }).filter(Boolean).join('');
                html = `<section class="mb-4"><h3 class="h4 mb-3">${escapeHtml(title)}</h3><div class="${layout === 'row' ? 'd-flex flex-nowrap overflow-auto gap-3 pb-2' : 'row g-3'}">${cards || '<div class="col-12 text-muted">Önizleme için görsel ekleyin.</div>'}</div></section>`;
            }

            else if (type === 'logo_carousel') {
                const images = [...block.querySelectorAll('[data-logo-item]')].map(row => {
                    const read = key => row.querySelector(`[data-logo-field="${key}"]`)?.value || '';
                    const url = read('image');
                    if (!url) return '';
                    const image = `<img src="${escapeAttr(url)}" alt="${escapeAttr(read('alt'))}" style="max-width:150px;max-height:72px;object-fit:contain">`;
                    const href = safeHref(read('link'));
                    return `<div class="border rounded p-2 d-flex align-items-center justify-content-center" style="min-width:160px;height:100px">${href ? `<a href="${escapeAttr(href)}" target="${read('target') === '_blank' ? '_blank' : '_self'}">${image}</a>` : image}</div>`;
                }).filter(Boolean).join('');
                const title = block.querySelector('[name$="[data][title]"]')?.value || '';
                html = `<section class="mb-4"><h3 class="h4 mb-3">${escapeHtml(title)}</h3><div class="d-flex gap-3 overflow-auto pb-2">${images || '<span class="text-muted">Önizleme için logo ekleyin.</span>'}</div></section>`;
            }


            else if (type === 'slider') {
                const get = key => block.querySelector(`[name$="[data][${key}]"]`)?.value || '';
                const widthMode = get('width_mode') || 'full';
                const maxWidth = Math.max(320, Math.min(2400, Number(get('max_width')) || 1200));
                const height = Math.max(120, Math.min(1200, Number(get('height_desktop')) || 500));
                const mode = get('mode') || 'slider';
                const slides = [...block.querySelectorAll('[data-slider-slide]')].map(row => {
                    const read = key => row.querySelector(`[data-slider-field="${key}"]`)?.value || '';
                    const kind = read('type') || 'image', caption = read('caption');
                    const fileInput = row.querySelector('[data-slider-field="video_file"]');
                    const selectedFile = fileInput?.files?.[0];
                    let src = safeHref(read('source'));
                    if (selectedFile && fileInput) {
                        const signature = [selectedFile.name, selectedFile.size, selectedFile.lastModified].join(':');
                        if (!fileInput.dataset.previewUrl || fileInput.dataset.previewFile !== signature) {
                            if (fileInput.dataset.previewUrl) URL.revokeObjectURL(fileInput.dataset.previewUrl);
                            fileInput.dataset.previewUrl = URL.createObjectURL(selectedFile);
                            fileInput.dataset.previewFile = signature;
                        }
                        src = fileInput.dataset.previewUrl;
                    }
                    if (!src) return '';
                    const media = kind === 'image'
                        ? `<img src="${escapeAttr(src)}" alt="${escapeAttr(read('alt'))}" style="width:100%;height:${height}px;object-fit:${get('image_fit') === 'contain' ? 'contain' : 'cover'}">`
                        : (kind === 'local_video' ? `<video src="${escapeAttr(src)}" poster="${escapeAttr(read('poster'))}" controls muted playsinline style="width:100%;height:${height}px;object-fit:cover"></video>` : `<div class="d-flex align-items-center justify-content-center bg-dark text-white" style="height:${height}px"><i class="fas fa-play-circle fa-3x me-2"></i>${kind === 'youtube' ? 'YouTube video' : 'Vimeo video'}</div>`);
                    return `<div class="position-relative" style="flex:0 0 ${mode === 'carousel' ? '33.333%' : '100%'}">${media}${caption ? `<div class="position-absolute bottom-0 start-0 end-0 p-3 text-white" style="background:linear-gradient(transparent,rgba(0,0,0,.75))">${escapeHtml(caption)}</div>` : ''}</div>`;
                }).filter(Boolean).join('');
                html = `<section style="max-width:${widthMode === 'boxed' ? maxWidth + 'px' : '100%'};margin:0 auto;overflow:hidden"><div class="d-flex overflow-hidden" style="height:${height}px;background:#111827">${slides || '<div class="w-100 d-flex align-items-center justify-content-center text-white">Önizleme için en az bir slayt medyası ekleyin.</div>'}</div><div class="text-center small text-muted mt-1">${escapeHtml(get('title') || 'MetaSlider')} · ${mode === 'carousel' ? 'Carousel' : 'Slider'} · responsive</div></section>`;
            }

            else if (type === 'icon_list') {
                const title = block.querySelector('[name$="[data][title]"]')?.value || '';
                const layout = block.querySelector('[name$="[data][layout]"]')?.value || 'grid';
                const iconColor = block.querySelector('[name$="[data][icon_color]"]')?.value || '#0d6efd';
                const items = [...block.querySelectorAll('[data-icon-item]')].map(row => {
                    const read = key => row.querySelector(`[data-icon-field="${key}"]`)?.value || '';
                    const icon = read('icon').trim().split(/\s+/).filter(part => /^[a-zA-Z0-9_-]+$/.test(part)).join(' ') || 'fas fa-star';
                    const label = read('label'), href = safeHref(read('link'));
                    if (!label && !read('link')) return '';
                    const item = `<span class="d-inline-flex align-items-center gap-2 ${layout === 'list' ? 'w-100' : ''}"><i class="${escapeAttr(icon)}" style="color:${escapeAttr(iconColor)}"></i><span>${escapeHtml(label)}</span></span>`;
                    const body = href ? `<a href="${escapeAttr(href)}" target="${read('target') === '_blank' ? '_blank' : '_self'}"${read('target') === '_blank' ? ' rel="noopener noreferrer"' : ''} class="text-decoration-none text-reset">${item}</a>` : item;
                    const col = layout === 'inline' ? 'col-auto' : (layout === 'list' ? 'col-12' : 'col-12 col-sm-6 col-lg-4');
                    return `<div class="${col}"><div class="border rounded p-3 h-100 bg-white">${body}</div></div>`;
                }).filter(Boolean).join('');
                html = `<section class="mb-4"><h3 class="h4 mb-3">${escapeHtml(title)}</h3><div class="row g-2">${items || '<div class="col-12 text-muted">Önizleme için ikon satırı ekleyin.</div>'}</div></section>`;
            }

            else if (type === 'button') html = `<a href="${escapeAttr(values.url || '#')}" class="btn btn-${values.style || 'primary'} mb-4">${escapeHtml(values.text || 'Buton')}</a>`;
            else if (type === 'quote') html = `<blockquote class="blockquote border-start border-4 ps-3 mb-4"><p>${escapeHtml(values.text || '')}</p><footer class="blockquote-footer">${escapeHtml(values.author || '')}</footer></blockquote>`;
            else if (type === 'divider') html = `<hr class="mb-4" style="border-top-style:${values.style || 'solid'};border-color:${escapeAttr(values.color || '#ddd')}">`;
            else if (type === 'spacer') html = `<div style="height:${parseInt(values.height || 40, 10)}px"></div>`;
            else if (type === 'features') html = `<h3>${escapeHtml(values.title || '')}</h3><ul class="mb-4">${(values.items || '').split('\n').filter(Boolean).map(x => `<li>${escapeHtml(x)}</li>`).join('')}</ul>`;
            else if (type === 'html') html = `<div class="alert alert-light">Özel HTML önizlemesi güvenlik nedeniyle gösterilmedi.</div>`;
            else html = `<div class="border rounded p-3 mb-4 text-muted">${type} modülü — frontend şablonunda render edilecek.</div>`;
            preview.insertAdjacentHTML('beforeend', html);
        });
        const modal = new bootstrap.Modal(document.getElementById('previewModal'));
        modal.show();
    });

    document.getElementById('pageForm').addEventListener('submit', function (event) {
        if (window.tinymce) tinymce.triggerSave();
        let invalid = false;
        container.querySelectorAll('.module-block').forEach(module => {
            const widths = [...module.querySelectorAll('.column-width-input')];
            if (!widths.length) return;
            const total = widths.reduce((sum, input) => sum + parseFloat(input.value || 0), 0);
            if (Math.abs(total - 100) > 0.01) invalid = true;
        });
        if (invalid) { event.preventDefault(); alert('Her sütun grubunda genişlik toplamı %100 olmalıdır.'); }
    });

    function escapeHtml(value) { return String(value).replace(/[&<>'"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#039;','"':'&quot;'}[c])); }
    function escapeAttr(value) { return escapeHtml(value); }
    function renderVideoPreview(value, title, ratio) {
        const raw = String(value || '').trim();
        if (!raw) return '<div class="border rounded p-3 text-muted">YouTube bağlantısı yapıştırın veya yerel video seçin.</div>';
        const ratioClass = ratio === '4by3' ? 'ratio-4x3' : 'ratio-16x9';
        let normalized = raw;
        if (/^(?:www\.)?(?:youtube\.com|youtu\.be|vimeo\.com)\//i.test(normalized)) normalized = 'https://' + normalized;
        let parsed;
        try { parsed = new URL(normalized, window.location.origin); } catch (_) { return '<div class="border rounded p-3 text-muted">Video adresini kontrol edin.</div>'; }
        const host = parsed.hostname.toLowerCase();
        const safeTitle = escapeAttr(title || 'Video');
        let videoId = '';
        if (['youtu.be','www.youtu.be','youtube.com','www.youtube.com','m.youtube.com','youtube-nocookie.com','www.youtube-nocookie.com'].includes(host)) {
            if (host.endsWith('youtu.be')) videoId = parsed.pathname.split('/').filter(Boolean)[0] || '';
            else videoId = parsed.searchParams.get('v') || (parsed.pathname.match(/^\/(?:embed|shorts|live)\/([^/]+)/) || [])[1] || '';
            if (/^[A-Za-z0-9_-]{6,20}$/.test(videoId)) return `<div class="ratio ${ratioClass} mb-3"><iframe src="https://www.youtube-nocookie.com/embed/${videoId}?autoplay=0&controls=1&playsinline=1&rel=0" title="${safeTitle}" loading="lazy" allowfullscreen></iframe></div>`;
        }
        if (['vimeo.com','www.vimeo.com','player.vimeo.com'].includes(host)) {
            videoId = (parsed.pathname.match(/(?:video\/)?(\d+)/) || [])[1] || '';
            if (videoId) return `<div class="ratio ${ratioClass} mb-3"><iframe src="https://player.vimeo.com/video/${videoId}?autoplay=0&muted=0&controls=1&playsinline=1" title="${safeTitle}" loading="lazy" allowfullscreen></iframe></div>`;
        }
        const directSource = safeHref(raw);
        if (directSource && /\.(mp4|m4v|webm|mov|ogv)(?:[?#]|$)/i.test(directSource)) return `<div class="ratio ${ratioClass} mb-3"><video class="w-100 h-100" controls playsinline preload="metadata" title="${safeTitle}"><source src="${escapeAttr(directSource)}"></video></div>`;
        return `<div class="border rounded p-3 text-muted">Video bağlantısı kaydedildi; yayınlanan sayfada uygun oynatıcıyla gösterilir.<div class="small text-break mt-1">${escapeHtml(raw)}</div></div>`;
    }

    function safeHref(value) {
        const href = String(value || '').trim();
        if (!href) return '';
        if (href.startsWith('/') && !href.startsWith('//')) return href;
        return /^(https?:|mailto:|tel:)/i.test(href) ? href : '';
    }
    refreshState();
})();
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const rawContent = @json($page->content);
    const initialBlocks = Array.isArray(rawContent)
        ? rawContent
        : (rawContent && typeof rawContent === 'object'
            ? Object.values(rawContent)
            : (typeof rawContent === 'string' && rawContent.trim() !== ''
                ? [{ type: 'html', data: rawContent }]
                : []));
    const container = document.getElementById('block-container');
    const emptyState = document.getElementById('empty-state');
    if (!container) return;

    initialBlocks.forEach(function (block) {
        const type = block.type || 'text';
        const template = document.getElementById('tpl-' + type);
        if (!template) return;

        const id = Date.now() + Math.floor(Math.random() * 100000);
        container.insertAdjacentHTML('beforeend', template.innerHTML.replace(/__ID__/g, id));
        const element = container.lastElementChild;
        if (window.pageBuilderInitializeColumnWidths) window.pageBuilderInitializeColumnWidths(element);
        const data = block.data && typeof block.data === 'object' ? block.data : { text: block.data || '' };

        element.querySelectorAll('input, textarea, select').forEach(function (field) {
            if (field.type === 'file' || field.name.endsWith('[type]')) return;
            const match = field.name.match(/\[data\](?:\[([^\]]+)\])?$/);
            const key = match && match[1] ? match[1] : null;
            const value = key ? data[key] : (typeof block.data === 'object' ? data : block.data);
            if (value === undefined || value === null || typeof value === 'object') return;
            field.value = value;
        });
        if (type === 'image_five' && window.pageBuilderSetImageFiveItems) {
            window.pageBuilderSetImageFiveItems(element, id, data.items || []);
        }
        if (type === 'icon_list' && window.pageBuilderSetIconItems) {
            window.pageBuilderSetIconItems(element, id, data.items || []);
        }
        if (type === 'logo_carousel' && window.pageBuilderSetLogoItems) {
            window.pageBuilderSetLogoItems(element, id, data.items || []);
        }
        if (type === 'slider' && window.pageBuilderSetSliderSlides) {
            window.pageBuilderSetSliderSlides(element, id, data.slides || []);
        }
        if (window.pageBuilderInitRichEditors) window.pageBuilderInitRichEditors(element);

        if ((type === 'two_column' || type === 'three_column' || type === 'four_column') && window.pageBuilderAddNestedBlock) {
            const legacyKeys = type === 'two_column' ? ['left', 'right'] : (type === 'three_column' ? ['one', 'two', 'three'] : []);
            const columns = Array.isArray(data.columns) ? data.columns : Object.values(data.columns || {});
            element.querySelectorAll('.nested-column').forEach(function (column, index) {
                const savedColumn = columns[index] || {};
                const widthInput = column.querySelector('.column-width-input');
                if (widthInput && savedColumn.width !== undefined) widthInput.value = savedColumn.width;
                const backgroundInput = column.querySelector('.column-background-input');
                if (backgroundInput && /^#[0-9a-f]{6}$/i.test(savedColumn.background_color || '')) backgroundInput.value = savedColumn.background_color;
                const savedBlocks = Array.isArray(savedColumn.blocks) ? savedColumn.blocks : Object.values(savedColumn.blocks || {});
                if (savedBlocks.length) {
                    savedBlocks.forEach(function (nested) {
                        window.pageBuilderAddNestedBlock(column, nested.type || 'text', nested.data || {});
                    });
                } else if (data[legacyKeys[index]]) {
                    window.pageBuilderAddNestedBlock(column, 'text', { text: data[legacyKeys[index]] });
                }
            });
        }
    });

    const total = container.querySelectorAll('.module-block').length;
    emptyState.style.display = total ? 'none' : 'block';
    document.getElementById('block-count').textContent = total + ' blok';
});
</script>

<script>
    let currentMediaTarget = null;
    let currentMediaKind = 'image';
    let mediaModal = null;

    document.addEventListener('DOMContentLoaded', function() {
        mediaModal = new bootstrap.Modal(document.getElementById('mediaSelectorModal'));
    });

    document.addEventListener('input', function(e) {
        if (!e.target.matches('[data-video-url]') || !e.target.value.trim()) return;
        const scope = e.target.closest('.nested-block') || e.target.closest('.module-block');
        const fileInput = scope?.querySelector('[data-video-file]');
        if (fileInput) fileInput.value = '';
    });

    document.addEventListener('change', function(e) {
        if (!e.target.matches('[data-video-file]') || !e.target.files?.length) return;
        const scope = e.target.closest('.nested-block') || e.target.closest('.module-block');
        const urlInput = scope?.querySelector('[data-video-url]');
        if (urlInput) urlInput.value = '';
    });

    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-select-media');
        if (!btn) return;
        currentMediaTarget = btn.previousElementSibling;
        currentMediaKind = btn.dataset.mediaKind || 'image';
        loadMediaApi();
        mediaModal.show();
    });

    const localPageVideos = @json($pageVideos ?? []);

    function renderMediaItems(items) {
        const grid = document.getElementById('media-selector-grid');
        grid.innerHTML = '';
        let shown = 0;
        items.forEach(media => {
            const url = String(media.full_url || media.url || media.path || '');
            if (!url) return;
            const mime = String(media.mime_type || media.mime || media.mimetype || media.type || media.file_type || '').toLowerCase();
            const filename = String(media.name || media.filename || url.split('/').pop() || '');
            const video = mime.startsWith('video/') || /(?:^|[^a-z])video(?:[^a-z]|$)/.test(mime) || /\.(mp4|m4v|webm|mov|ogv)(?:[?#]|$)/i.test(url) || /\.(mp4|m4v|webm|mov|ogv)$/i.test(filename);
            if ((currentMediaKind === 'video') !== video) return;
            shown++;
            const col = document.createElement('div');
            col.className = 'col-6 col-md-3 col-lg-2';
            const card = document.createElement('button');
            card.type = 'button';
            card.className = 'card border-0 shadow-sm text-center h-100 w-100 p-0';
            card.style.cursor = 'pointer';
            const ratio = document.createElement('div');
            ratio.className = 'ratio ratio-1x1 bg-dark';
            if (video) {
                const player = document.createElement('video');
                player.src = url;
                player.muted = true;
                player.playsInline = true;
                player.preload = 'metadata';
                player.className = 'w-100 h-100 object-fit-contain';
                ratio.appendChild(player);
            } else {
                const image = document.createElement('img');
                image.src = url;
                image.alt = filename;
                image.className = 'w-100 h-100 object-fit-cover rounded-top';
                ratio.appendChild(image);
            }
            const label = document.createElement('div');
            label.className = 'card-body p-1 small text-truncate';
            label.title = filename;
            label.textContent = filename;
            card.append(ratio, label);
            card.addEventListener('click', () => window.selectMedia(url));
            col.appendChild(card);
            grid.appendChild(col);
        });
        if (!shown) {
            grid.innerHTML = currentMediaKind === 'video'
                ? '<div class="col-12 text-center text-muted">Kayıtlı video bulunamadı. Bilgisayarınızdan video yükleyebilir veya YouTube bağlantısı yapıştırabilirsiniz.</div>'
                : '<div class="col-12 text-center text-muted">Kütüphanede görsel bulunamadı.</div>';
        }
    }

    function loadMediaApi() {
        const grid = document.getElementById('media-selector-grid');
        grid.innerHTML = '<div class="col-12 text-center py-5 text-muted"><i class="fas fa-spinner fa-spin fa-2x mb-2"></i><br>Ortam dosyaları yükleniyor...</div>';
        fetch('{{ route("media.api") }}')
            .then(response => response.json())
            .then(payload => renderMediaItems([...localPageVideos, ...(Array.isArray(payload.data) ? payload.data : [])]))
            .catch(() => renderMediaItems(localPageVideos));
    }

    window.selectMedia = function(url) {
        if (currentMediaTarget) {
            currentMediaTarget.value = url;
            currentMediaTarget.dispatchEvent(new Event('input', { bubbles: true }));
            currentMediaTarget.dispatchEvent(new Event('change', { bubbles: true }));
        }
        if (mediaModal) mediaModal.hide();
    };
</script>

@endsection