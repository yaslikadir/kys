<!-- resources/views/admin/media/index.blade.php -->
@extends('admin.layouts.app')

@section('styles')
<!-- Dropzone CSS -->
<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
<style>
    /* Izgara Görünümü (image_d4f2c2.jpg referansıyla) */
    .media-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px; }
    .media-item { border: 1px solid #ddd; padding: 5px; cursor: pointer; transition: 0.2s; background: #fff; height: 150px; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative;}
    .media-item:hover { border-color: #007bff; box-shadow: 0 0 8px rgba(0,123,255,0.3); }
    .media-item img { max-width: 100%; max-height: 100%; object-fit: contain; }
    .media-item .file-icon { font-size: 3rem; color: #6c757d; }
    
    /* Dropzone Alanı (Gizleme işlemini JS tarafında yapacağız ki tıklama alanı bozulmasın) */
    #dropzone-container { margin-bottom: 20px; }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Ortam Kitaplığı</h2>
        <button id="toggle-dropzone" class="btn btn-outline-primary">Yeni Ekle</button>
    </div>

    <!-- Dropzone Yükleme Alanı -->
    <div id="dropzone-container">
        <form action="{{ route('admin.media.upload') }}" class="dropzone" id="mediaDropzone">
            @csrf
            <!-- dz-message kısmını JS config'den de verebiliriz ama burada durması da iyidir -->
        </form>
    </div>

    <!-- Medya Izgarası -->
    <div class="media-grid" id="media-list">
        @foreach($medias as $media)
            <div class="media-item" data-id="{{ $media->id }}" onclick="openMediaDetails({{ $media->id }})">
                @if(str_starts_with($media->mime_type, 'image/'))
                    <img src="{{ $media->url }}" alt="{{ $media->alt_text }}">
                @else
                    <i data-feather="file" class="file-icon"></i>
                @endif
            </div>
        @endforeach
    </div>
</div>

<!-- Medya Detay Modali (image_d4f325.png referansıyla) -->
<div class="modal fade" id="mediaDetailModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ek dosya bilgileri</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row">
                <!-- Sol Taraf: Görsel Önizleme -->
                <div class="col-md-7 d-flex justify-content-center align-items-start" style="background:#f0f0f1; padding:20px;">
                    <img id="modal-preview-image" src="" style="max-width:100%; max-height:400px; display:none;">
                    <i id="modal-preview-icon" data-feather="file" style="font-size: 8rem; display:none;"></i>
                </div>
                
                <!-- Sağ Taraf: Detaylar ve Form -->
                <div class="col-md-5">
                    <div class="mb-3 border-bottom pb-2" style="font-size: 0.9rem;">
                        <strong>Yükleme tarihi:</strong> <span id="modal-date"></span><br>
                        <strong>Dosya adı:</strong> <span id="modal-filename"></span><br>
                        <strong>Dosya boyutu:</strong> <span id="modal-size"></span><br>
                    </div>

                    <form id="mediaDetailForm">
                        <input type="hidden" id="modal-media-id">
                        
                        <div class="mb-2">
                            <label class="form-label text-muted mb-1">Alternatif metin</label>
                            <input type="text" class="form-control form-control-sm" id="modal-alt" name="alt_text">
                        </div>
                        
                        <div class="mb-2">
                            <label class="form-label text-muted mb-1">Başlık</label>
                            <input type="text" class="form-control form-control-sm" id="modal-title" name="title">
                        </div>

                        <div class="mb-2">
                            <label class="form-label text-muted mb-1">Açıklama</label>
                            <textarea class="form-control form-control-sm" id="modal-desc" name="description" rows="2"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted mb-1">Dosya adresi:</label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control" id="modal-url" readonly>
                                <button class="btn btn-outline-secondary" type="button" onclick="copyUrl()">URL Kopyala</button>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-danger btn-sm" onclick="deleteMedia()">Kalıcı olarak sil</button>
                            <button type="button" class="btn btn-success btn-sm" onclick="saveMediaDetails()">Değişiklikleri Kaydet</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
<script>
    Dropzone.autoDiscover = false;

    $(document).ready(function() {
        
        // Dropzone Konfigürasyonu ve Başlatılması
        let myDropzone = new Dropzone("#mediaDropzone", {
            maxFilesize: 10, // MB
            acceptedFiles: "image/*,application/pdf,.doc,.docx,.xls,.xlsx,.mp4",
            dictDefaultMessage: "Dosyaları yüklemek için buraya sürükleyin veya tıklayın.",
            success: function(file, response) {
                if(response.status === 'success') {
                    // Yüklenen dosyayı anında ızgaraya ekle (sayfa yenilemeden)
                    let isImage = file.type.startsWith('image/');
                    let mediaHtml = `
                        <div class="media-item" data-id="${response.media.id}" onclick="openMediaDetails(${response.media.id})">
                            ${isImage ? `<img src="${response.url}" alt="">` : `<i data-feather="file" class="file-icon"></i>`}
                        </div>
                    `;
                    $('#media-list').prepend(mediaHtml);
                    
                    // Feather ikonlarını tekrar render et (ikon eklendiyse görünsün diye)
                    if (typeof feather !== 'undefined') {
                        feather.replace(); 
                    }
                }
            }
        });

        // Tıklama alanının bozulmaması için Dropzone ayağa kalktıktan SONRA divi gizliyoruz
        $('#dropzone-container').hide();

        // Yeni Ekle Butonu Dropzone'u Açar/Kapatır
        $('#toggle-dropzone').click(function() {
            $('#dropzone-container').slideToggle();
        });
    });

    // Medya Detay Modali Açma İşlemi
    function openMediaDetails(id) {
        $.get('/admin/media/' + id + '/details', function(data) {
            $('#modal-media-id').val(data.id);
            $('#modal-date').text(data.formatted_date);
            $('#modal-filename').text(data.file_name);
            $('#modal-size').text(data.formatted_size);
            $('#modal-url').val(data.full_url);
            
            $('#modal-alt').val(data.alt_text || '');
            $('#modal-title').val(data.title || '');
            $('#modal-desc').val(data.description || '');

            if(data.mime_type.startsWith('image/')) {
                $('#modal-preview-image').attr('src', data.full_url).show();
                $('#modal-preview-icon').hide();
            } else {
                $('#modal-preview-image').hide();
                $('#modal-preview-icon').show();
            }

            let modal = new bootstrap.Modal(document.getElementById('mediaDetailModal'));
            modal.show();
        });
    }

    // Detayları Kaydet (AJAX)
    function saveMediaDetails() {
        let id = $('#modal-media-id').val();
        let data = $('#mediaDetailForm').serialize() + '&_method=PUT&_token={{ csrf_token() }}';
        
        $.post('/admin/media/' + id, data, function(response) {
            if(response.status === 'success') {
                alert('Bilgiler güncellendi.'); // İsteğe bağlı olarak SweetAlert veya Toastr kullanabilirsin
            }
        });
    }

    // Dosyayı Sil (AJAX)
    function deleteMedia() {
        if(!confirm('Bu dosyayı kalıcı olarak silmek istediğinize emin misiniz?')) return;
        
        let id = $('#modal-media-id').val();
        $.post('/admin/media/' + id, { _method: 'DELETE', _token: '{{ csrf_token() }}' }, function(response) {
            if(response.status === 'success') {
                $(`.media-item[data-id="${id}"]`).remove();
                $('#mediaDetailModal').modal('hide');
            }
        });
    }

    // Panoya Kopyala Pratik Butonu
    function copyUrl() {
        let copyText = document.getElementById("modal-url");
        copyText.select();
        document.execCommand("copy");
        alert("URL panoya kopyalandı!");
    }
</script>
@endsection