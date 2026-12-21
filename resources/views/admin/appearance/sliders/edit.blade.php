@extends('admin.layouts.app')

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="row">
        <!-- SOL TARAF: Slayt Yönetimi -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Slaytlar</h5>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addSlideModal">
                        <i data-feather="plus"></i> Yeni Slayt Ekle
                    </button>
                </div>
                <div class="card-body">
                    <ul id="slides-container" class="list-group">
                        @foreach($slider->slides as $slide)
                            <li class="list-group-item d-flex justify-content-between align-items-center" data-id="{{ $slide->id }}">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-arrows-alt me-3 text-muted" style="cursor: grab;"></i>
                                    <img src="{{ asset('storage/'.$slide->image_path) }}" width="80" class="me-3 rounded shadow-sm">
                                    <div>
                                        <strong>{{ $slide->title ?? 'İsimsiz Slayt' }}</strong>
                                        <small class="d-block text-muted">{{ $slide->url }}</small>
                                    </div>
                                </div>
                                <button class="btn btn-danger btn-sm delete-slide" data-id="{{ $slide->id }}">Sil</button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <!-- SAĞ TARAF: Slider Ayarları -->
        <div class="col-md-4">
            <form action="{{ route('admin.appearance.sliders.update', $slider->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="card">
                    <div class="card-header"><h5>Slider Ayarları</h5></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label>Başlık</label>
                            <input type="text" name="title" class="form-control" value="{{ $slider->title }}">
                        </div>
                        
                        <div class="mb-3">
                            <label>Geçiş Hızı (ms)</label>
                            <input type="number" name="settings[speed]" class="form-control" value="{{ $slider->settings['speed'] ?? 5000 }}">
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="settings[autoplay]" value="1" {{ isset($slider->settings['autoplay']) && $slider->settings['autoplay'] ? 'checked' : '' }}>
                            <label class="form-check-label">Otomatik Oynat</label>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Ayarları Kaydet</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EKSİK OLAN YENİ SLAYT EKLEME MODALI -->
<div class="modal fade" id="addSlideModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="addSlideForm">
                <div class="modal-header">
                    <h5 class="modal-title">Yeni Slayt Ekle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Slayt Görseli</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Slayt Başlığı (Opsiyonel)</label>
                        <input type="text" name="title" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tıklanınca Gideceği URL (Opsiyonel)</label>
                        <input type="url" name="url" class="form-control" placeholder="https://...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary" id="saveSlideBtn">Yükle ve Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- jQuery UI (Sürükle Bırak için) -->
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
$(document).ready(function() {
    
    // 1. Sürükle Bırak Sıralama (Sortable)
    $('#slides-container').sortable({
        handle: '.fa-arrows-alt',
        update: function(event, ui) {
            let order = $(this).sortable('toArray', {attribute: 'data-id'});
            
            $.ajax({
                url: '{{ route('admin.appearance.sliders.reorder', $slider->id) }}',
                method: 'POST',
                data: {
                    order: order,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    console.log('Sıralama güncellendi.');
                }
            });
        }
    });

    // 2. Slayt Silme İşlemi (AJAX)
    $('.delete-slide').click(function() {
        if(!confirm('Bu slaytı silmek istediğinize emin misiniz?')) return;
        
        let btn = $(this);
        let slideId = btn.data('id');

        $.ajax({
            url: '/admin/appearance/sliders/slides/' + slideId,
            method: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                btn.closest('li').fadeOut(300, function() { $(this).remove(); });
            }
        });
    });

    // 3. Slayt Ekleme İşlemi (Görsel Yükleme AJAX)
    $('#addSlideForm').submit(function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        formData.append('_token', '{{ csrf_token() }}');
        let btn = $('#saveSlideBtn');
        btn.prop('disabled', true).text('Yükleniyor...');

        $.ajax({
            url: '{{ route('admin.appearance.sliders.slides.store', $slider->id) }}',
            type: 'POST',
            data: formData,
            processData: false, // Dosya göndermek için zorunlu
            contentType: false, // Dosya göndermek için zorunlu
            success: function(response) {
                if(response.status === 'success') {
                    location.reload(); // Başarılıysa listeyi güncellemek için sayfayı yenile
                }
            },
            error: function(err) {
                alert('Görsel yüklenirken bir hata oluştu. Boyutunu kontrol edin.');
                btn.prop('disabled', false).text('Yükle ve Kaydet');
            }
        });
    });

});
</script>
@endsection