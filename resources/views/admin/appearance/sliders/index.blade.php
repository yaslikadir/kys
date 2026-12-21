@extends('admin.layouts.app')

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Slider Yönetimi</h2>
        <!-- Yeni Slider Ekleme Butonu (Modalı Açar) -->
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSliderModal">
            <i data-feather="plus"></i> Yeni Slider Ekle
        </button>
    </div>

    <!-- Hata ve Başarı Mesajları -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Slider Listesi -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Başlık</th>
                        <th>Kısa Kod (Shortcode)</th>
                        <th>Durum</th>
                        <th>Slayt Sayısı</th>
                        <th class="text-end">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sliders as $slider)
                    <tr>
                        <td>{{ $slider->id }}</td>
                        <td><strong>{{ $slider->title }}</strong></td>
                        <td><code>{{ $slider->shortcode }}</code></td>
                        <td>
                            @if($slider->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Pasif</span>
                            @endif
                        </td>
                        <td>{{ $slider->slides()->count() }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.appearance.sliders.edit', $slider->id) }}" class="btn btn-sm btn-info text-white">
                                Düzenle / Slayt Ekle
                            </a>
                            <form action="{{ route('admin.appearance.sliders.destroy', $slider->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bu sliderı ve içindeki tüm slaytları silmek istediğinize emin misiniz?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Sil</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Henüz hiç slider eklenmemiş.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Yeni Slider Ekleme Modalı -->
<div class="modal fade" id="addSliderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.appearance.sliders.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Yeni Slider Oluştur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Slider Başlığı</label>
                        <input type="text" name="title" class="form-control" placeholder="Örn: Anasayfa Ana Slider" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kısa Kod (Shortcode)</label>
                        <input type="text" name="shortcode" class="form-control" placeholder="Örn: anasayfa_slider" required>
                        <small class="text-muted">Boşluk bırakmayın, şablonlarda bu kodla çağıracaksınız.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">Oluştur ve Slayt Eklemeye Geç</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection