@php
    $isEditing = $post->exists;
    $selectedCategories = old('categories', $isEditing ? $post->categories->pluck('id')->all() : []);
    $publishedValue = old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\\TH:i') : '');
@endphp
<script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js" referrerpolicy="origin"></script>
<form action="{{ $isEditing ? route('posts.update', $post) : route('posts.store') }}" method="POST" enctype="multipart/form-data" id="postForm">
    @csrf
    @if($isEditing) @method('PUT') @endif
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div><h1 class="h3 mb-1 text-gray-800"><i class="fas fa-{{ $isEditing ? 'pen-to-square' : 'file-circle-plus' }} text-primary me-2"></i>{{ $isEditing ? 'Yazıyı Düzenle' : 'Yeni Yazı' }}</h1><div class="small text-muted">Haber ve blog içeriğinizi oluşturun, kategorilere ayırın ve yayınlayın.</div></div>
        <div class="d-flex gap-2"><a href="{{ route('posts.index') }}" class="btn btn-light"><i class="fas fa-arrow-left me-1"></i>Yazı Listesi</a><button type="submit" class="btn btn-success fw-bold"><i class="fas fa-save me-1"></i>{{ $isEditing ? 'Değişiklikleri Kaydet' : 'Yazıyı Kaydet' }}</button></div>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><strong>Formda kontrol edilmesi gereken alanlar var.</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card shadow-sm border-0 mb-4"><div class="card-body p-4">
                <div class="mb-3"><label class="form-label fw-bold" for="post-title">Başlık <span class="text-danger">*</span></label><input id="post-title" name="title" class="form-control form-control-lg @error('title') is-invalid @enderror" value="{{ old('title', $post->title) }}" maxlength="255" required placeholder="Yazı başlığı"><div class="invalid-feedback">@error('title'){{ $message }}@enderror</div></div>
                <div class="mb-3"><label class="form-label fw-bold" for="post-slug">Kalıcı bağlantı (slug)</label><div class="input-group"><span class="input-group-text">{{ url('/yazilar') }}/</span><input id="post-slug" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $post->slug) }}" maxlength="190" placeholder="yazi-basligi"></div><div class="form-text">Boş bırakılırsa başlıktan oluşturulur. Aynı slug varsa benzersiz hale getirilir.</div></div>
                <div class="mb-3"><label class="form-label fw-bold" for="post-excerpt">Kısa özet</label><textarea id="post-excerpt" name="excerpt" class="form-control" rows="3" maxlength="3000" placeholder="Yazı listelerinde ve sosyal paylaşım kartlarında gösterilecek kısa açıklama">{{ old('excerpt', $post->excerpt) }}</textarea></div>
                <div class="mb-0"><label class="form-label fw-bold" for="post-content">İçerik <span class="text-danger">*</span></label><textarea id="post-content" name="content" class="form-control rich-text @error('content') is-invalid @enderror" rows="20" required>{{ old('content', $post->content) }}</textarea><div class="form-text">Biçimlendirme araç çubuğunu kullanın. Yayın sayfasında güvenli HTML etiketleri filtrelenir.</div></div>
            </div></div>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white fw-bold"><i class="fas fa-language text-success me-2"></i>Diğer Dil İçerikleri</div>
                <div class="card-body p-4">
                    <div class="alert alert-light border small">Türkçe içerik yukarıdaki ana alanlardan kaydedilir. Diğer dilleri aynı ekranda aşağıdan doldurabilirsiniz. Boş bırakılan dil, Türkçe içeriğe düşer.</div>
                    <ul class="nav nav-tabs mb-3" role="tablist">
                        @foreach(['en' => 'English', 'de' => 'Deutsch'] as $locale => $label)
                            <li class="nav-item" role="presentation"><button class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#post-locale-{{ $locale }}" type="button">{{ $label }}</button></li>
                        @endforeach
                    </ul>
                    <div class="tab-content">
                        @foreach(['en' => 'English', 'de' => 'Deutsch'] as $locale => $label)
                            @php $translation = $translations[$locale] ?? null; @endphp
                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="post-locale-{{ $locale }}">
                                <div class="mb-3"><label class="form-label fw-bold">{{ $label }} başlık</label><input name="translations[{{ $locale }}][title]" class="form-control" value="{{ old('translations.'.$locale.'.title', $translation?->title) }}" maxlength="255"></div>
                                <div class="mb-3"><label class="form-label">{{ $label }} kalıcı bağlantı</label><input name="translations[{{ $locale }}][slug]" class="form-control" value="{{ old('translations.'.$locale.'.slug', $translation?->slug) }}" maxlength="190" placeholder="İngilizce veya Almanca kısa adres"></div>
                                <div class="mb-3"><label class="form-label">{{ $label }} kısa özet</label><textarea name="translations[{{ $locale }}][excerpt]" class="form-control" rows="3" maxlength="3000">{{ old('translations.'.$locale.'.excerpt', $translation?->excerpt) }}</textarea></div>
                                <div class="mb-3"><label class="form-label">{{ $label }} içerik</label><textarea name="translations[{{ $locale }}][content]" class="form-control translation-rich-text" rows="12">{{ old('translations.'.$locale.'.content', $translation?->content) }}</textarea></div>
                                <div class="row g-3"><div class="col-md-6"><label class="form-label">SEO başlığı</label><input name="translations[{{ $locale }}][meta_title]" class="form-control" value="{{ old('translations.'.$locale.'.meta_title', $translation?->meta_title) }}" maxlength="255"></div><div class="col-md-6"><label class="form-label">SEO açıklaması</label><textarea name="translations[{{ $locale }}][meta_description]" class="form-control" rows="2" maxlength="160">{{ old('translations.'.$locale.'.meta_description', $translation?->meta_description) }}</textarea></div></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="card shadow-sm border-0 mb-4"><div class="card-header bg-white fw-bold"><i class="fas fa-search text-success me-2"></i>SEO Ayarları</div><div class="card-body p-4">
                <div class="mb-3"><label class="form-label" for="meta-title">Meta başlık</label><input id="meta-title" name="meta_title" class="form-control" maxlength="255" value="{{ old('meta_title', $post->meta_title) }}"><div class="form-text">Boş bırakılırsa yazı başlığı kullanılır.</div></div>
                <div><label class="form-label" for="meta-description">Meta açıklama</label><textarea id="meta-description" name="meta_description" class="form-control" rows="3" maxlength="160">{{ old('meta_description', $post->meta_description) }}</textarea><div class="form-text text-end"><span id="meta-count">{{ strlen(old('meta_description', $post->meta_description ?? '')) }}</span>/160</div></div>
            </div></div>
        </div>
        <div class="col-xl-4">
            <div class="card shadow-sm border-0 mb-4"><div class="card-header bg-white fw-bold"><i class="fas fa-paper-plane text-primary me-2"></i>Yayın ayarları</div><div class="card-body">
                <div class="mb-3"><label class="form-label fw-bold" for="post-status">Durum</label><select id="post-status" name="status" class="form-select"><option value="draft" @selected(old('status', $post->status ?: 'draft')==='draft')>Taslak</option><option value="published" @selected(old('status', $post->status ?: 'draft')==='published')>Yayında / zamanla</option></select></div>
                <div class="mb-2"><label class="form-label fw-bold" for="published-at">Yayın tarihi</label><input id="published-at" type="datetime-local" name="published_at" class="form-control" value="{{ $publishedValue }}"><div class="form-text">Yayın durumundayken ileri tarih seçerseniz yazı o tarihe kadar görünmez. Boşsa hemen yayınlanır.</div></div>
            </div></div>
            <div class="card shadow-sm border-0 mb-4"><div class="card-header bg-white fw-bold"><i class="fas fa-folder-tree text-warning me-2"></i>Kategoriler</div><div class="card-body">
                @forelse($categories as $category)<div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="categories[]" value="{{ $category->id }}" id="category-{{ $category->id }}" @checked(in_array($category->id, array_map('intval', (array)$selectedCategories), true))><label class="form-check-label" for="category-{{ $category->id }}">{{ $category->name }}</label></div>@empty<div class="small text-muted">Henüz kategori yok.</div>@endforelse
                <a href="{{ route('post-categories.create') }}" class="btn btn-sm btn-outline-secondary mt-2"><i class="fas fa-plus me-1"></i>Kategori oluştur</a>
            </div></div>
            <div class="card shadow-sm border-0 mb-4"><div class="card-header bg-white fw-bold"><i class="fas fa-image text-info me-2"></i>Öne çıkan görsel</div><div class="card-body">
                <input type="file" name="featured_image" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif"><div class="form-text">JPG, PNG, WebP veya GIF; en fazla 5 MB.</div>
                @if($post->featured_image)<div class="mt-3"><img src="{{ asset($post->featured_image) }}" class="img-fluid rounded border" alt="Mevcut öne çıkan görsel"><label class="form-check mt-2"><input type="checkbox" class="form-check-input" name="remove_featured_image" value="1"><span class="form-check-label">Mevcut görseli kaldır</span></label></div>@endif
            </div></div>
        </div>
    </div>
</form>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const title = document.getElementById('post-title');
    const slug = document.getElementById('post-slug');
    let slugEdited = Boolean(slug.value);
    slug.addEventListener('input', () => { slugEdited = true; });
    title.addEventListener('input', function () {
        if (slugEdited) return;
        slug.value = title.value.normalize('NFKD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/ı/g, 'i').replace(/ğ/g, 'g').replace(/ü/g, 'u').replace(/ş/g, 's').replace(/ö/g, 'o').replace(/ç/g, 'c').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    });
    const meta = document.getElementById('meta-description'), counter = document.getElementById('meta-count');
    meta.addEventListener('input', () => counter.textContent = meta.value.length);
    if (window.tinymce) {
        tinymce.init({
            target: document.getElementById('post-content'), height: 520,
            menubar: 'file edit view insert format tools table help',
            plugins: 'advlist autolink lists link image table code fullscreen searchreplace wordcount',
            toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image table | code fullscreen',
            branding: false, promotion: false, language: 'tr',
            language_url: 'https://cdn.jsdelivr.net/npm/tinymce-i18n@26.9.14/langs7/tr.js',
            images_upload_handler: function (blobInfo) {
                const data = new FormData();
                data.append('image', blobInfo.blob(), blobInfo.filename());
                const token = document.querySelector('#postForm input[name="_token"]').value;
                return fetch('{{ route('posts.media.upload') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }, body: data })
                    .then(async function (response) { const result = await response.json(); if (!response.ok) throw new Error(result.message || 'Görsel yüklenemedi.'); return result.location; });
            },
            setup: function (editor) { editor.on('change keyup', function () { editor.save(); }); }
        });
        document.querySelectorAll('.translation-rich-text').forEach(function (textarea) {
            tinymce.init({
                target: textarea, height: 360, menubar: 'file edit view insert format tools table help',
                plugins: 'advlist autolink lists link image table code fullscreen searchreplace wordcount',
                toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image table | code fullscreen',
                branding: false, promotion: false, language: 'tr',
                language_url: 'https://cdn.jsdelivr.net/npm/tinymce-i18n@26.9.14/langs7/tr.js',
                setup: function (editor) { editor.on('change keyup', function () { editor.save(); }); }
            });
        });
    }
    document.getElementById('postForm').addEventListener('submit', function () { if (window.tinymce) tinymce.triggerSave(); });
});
</script>
