@extends('layouts.backend.admin')
@section('title', 'Ortam Kütüphanesi')

@section('content')
<!-- Dropzone.js CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-photo-video text-primary me-2"></i>Ortam Kütüphanesi</h1>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- SÜRÜKLE BIRAK YÜKLEME ALANI -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form action="{{ route('media.store') }}" class="dropzone border-2 border-dashed rounded-3 bg-light d-flex justify-content-center align-items-center" id="mediaDropzone" style="min-height: 150px; border-color: #cbd5e1 !important;">
            @csrf
            <div class="dz-message text-muted text-center" data-dz-message>
                <i class="fas fa-cloud-upload-alt fa-3x mb-3 text-primary"></i>
                <h5 class="fw-bold text-dark">Dosyaları Yüklemek İçin Buraya Sürükleyin</h5>
                <span class="small">PNG, JPG, PDF, MP4, DOCX vb. tüm dosyalar desteklenir (Max: 50MB)</span>
            </div>
        </form>
    </div>
</div>

<!-- FİLTRELEME VE ARAMA ÇUBUĞU (WordPress Mantığı) -->
<div class="card shadow-sm border-0 mb-4 bg-white">
    <div class="card-body p-2">
        <form action="{{ route('media.index') }}" method="GET" id="filterForm" class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            
            <!-- SOL TARAF: Görünüm İkonları ve Tip Filtresi -->
            <div class="d-flex align-items-center gap-2">
                <!-- WP Tarzı Grid İkonu -->
                <div class="btn-group border rounded-1 d-none d-sm-flex">
                    <button type="button" class="btn btn-sm btn-light active" title="Izgara Görünümü"><i class="fas fa-th-large text-secondary"></i></button>
                    <button type="button" class="btn btn-sm btn-white disabled" title="Liste Görünümü (Yakında)"><i class="fas fa-list text-muted"></i></button>
                </div>
                
                <!-- Dosya Tipi Filtresi (Seçildiği an formu otomatik submit eder) -->
                <select name="type" class="form-select form-select-sm shadow-none border-secondary-subtle" style="width: auto;" onchange="document.getElementById('filterForm').submit()">
                    <option value="">Tüm ortam ögeleri</option>
                    <option value="image" {{ request('type') == 'image' ? 'selected' : '' }}>Görseller</option>
                    <option value="video" {{ request('type') == 'video' ? 'selected' : '' }}>Videolar</option>
                    <option value="document" {{ request('type') == 'document' ? 'selected' : '' }}>Belgeler (PDF, Word, Excel)</option>
                </select>
            </div>

            <!-- SAĞ TARAF: Arama Kutusu -->
            <div class="d-flex align-items-center gap-2">
                <input type="text" name="search" class="form-control form-control-sm shadow-none border-secondary-subtle" placeholder="Ortam ara..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-sm btn-secondary px-3">Ara</button>
                
                <!-- Filtreleri Temizle Butonu (Sadece arama veya filtre aktifse görünür) -->
                @if(request('search') || request('type'))
                    <a href="{{ route('media.index') }}" class="btn btn-sm btn-outline-danger" title="Filtreleri Temizle"><i class="fas fa-times"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- GALERİ (DOSYA LİSTESİ) -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-bold py-3">
        Yüklenen Dosyalar
    </div>
    <div class="card-body bg-light">
        <div class="row g-3">
            @forelse($mediaFiles as $media)
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="card h-100 border-0 shadow-sm file-card position-relative overflow-hidden">
                        
                        <!-- Görsel Önizleme / İkon -->
                        <div class="ratio ratio-1x1 bg-dark text-white d-flex align-items-center justify-content-center">
                            @if(Str::startsWith($media->mime_type, 'image/'))
                                <img src="{{ asset($media->file_path) }}" alt="{{ $media->name }}" style="object-fit: cover; width:100%; height:100%;">
                            @elseif(Str::startsWith($media->mime_type, 'video/'))
                                <i class="fas fa-file-video fa-4x text-info d-flex align-items-center justify-content-center h-100 w-100"></i>
                            @elseif($media->mime_type == 'application/pdf')
                                <i class="fas fa-file-pdf fa-4x text-danger d-flex align-items-center justify-content-center h-100 w-100"></i>
                            @else
                                <i class="fas fa-file-alt fa-4x text-secondary d-flex align-items-center justify-content-center h-100 w-100"></i>
                            @endif
                        </div>

                        <!-- Dosya Bilgileri -->
                        <div class="card-body p-2 text-center" style="font-size: 0.75rem;">
                            <div class="text-truncate fw-bold mb-1" title="{{ $media->name }}">{{ $media->name }}</div>
                            <div class="text-muted mb-2">{{ $media->size }}</div>
                            
                            <div class="d-flex justify-content-between">
                                <!-- Kopyala Butonu -->
                                <button class="btn btn-sm btn-outline-primary py-0 px-2" onclick="copyToClipboard('/{{ ltrim($media->file_path, '/') }}')" title="Sadece Yolu Kopyala">
                                    <i class="fas fa-link"></i>
                                </button>
                                
                                <!-- Sil Butonu -->
                                <form action="{{ route('media.destroy', $media->id) }}" method="POST" onsubmit="return confirm('Bu dosyayı kalıcı olarak silmek istiyor musunuz?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="Sil">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-muted">
                    <i class="fas fa-folder-open fa-3x mb-3"></i>
                    <p>Henüz hiç dosya yüklenmemiş.</p>
                </div>
            @endforelse
        </div>

        <!-- SAYFALAMA (PAGINATION) ALANI -->
        @if($mediaFiles->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $mediaFiles->links('pagination::bootstrap-5') }}
            </div>
        @endif
        
    </div>
</div>

<script>
    // Dropzone Ayarları
    Dropzone.options.mediaDropzone = {
        maxFilesize: 50, // MB
        acceptedFiles: "image/*,application/pdf,video/*,.doc,.docx,.xls,.xlsx,.zip,.rar",
        dictDefaultMessage: "Dosyaları sürükle ve bırak",
        success: function(file, response) {
            // Yükleme tamamlanınca sayfayı yenile ki yeni dosya listeye düşsün
            setTimeout(() => { location.reload(); }, 1000);
        },
        error: function(file, response) {
            alert(response.message ? response.message : 'Dosya yüklenirken bir hata oluştu.');
        }
    };

    // Panoya URL Kopyalama Fonksiyonu
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            alert("Bağlantı kopyalandı:\n" + text);
        }).catch(err => {
            console.error('Kopyalama başarısız', err);
        });
    }
</script>

<style>
    .border-dashed { border-style: dashed !important; }
    .file-card:hover { transform: translateY(-3px); transition: all 0.2s ease; }
    
    /* Sayfalama linklerinin rengini Bootstrap 5 temasıyla uyumlu hale getirme */
    .pagination { margin-bottom: 0; }
    .page-link { color: #4e73df; }
    .page-item.active .page-link { background-color: #4e73df; border-color: #4e73df; }
</style>
@endsection