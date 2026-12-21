@extends('layouts.backend.admin')

@section('content')
<header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
    <div class="container-xl px-4">
        <div class="page-header-content">
            <div class="row align-items-center justify-content-between pt-3">
                <div class="col-auto mb-3">
                    <h1 class="page-header-title">
                        <div class="page-header-icon"><i data-feather="layout"></i></div>
                        Gelişmiş Menü Yönetimi
                    </h1>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-xl px-4 mt-4">
    @if(session('success'))
        <div class="alert alert-success alert-solid">{{ session('success') }}</div>
    @endif

    <div class="row">
        <!-- SOL TARAF: Menü Seçimi ve Yeni Link Ekleme -->
        <div class="col-lg-4 mb-4">
            
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-white fw-bold">Düzenlenecek Menüyü Seçin</div>
                <div class="card-body">
                    <form action="{{ route('menus.index') }}" method="GET" class="d-flex">
                        <select name="id" class="form-select me-2" onchange="this.form.submit()">
                            @foreach($menus as $menu)
                                <option value="{{ $menu->id }}" {{ (isset($currentMenu) && $currentMenu->id == $menu->id) ? 'selected' : '' }}>
                                    {{ $menu->name }}
                                </option>
                            @endforeach
                        </select>
                        <button class="btn btn-primary" type="submit">Seç</button>
                    </form>
                </div>
            </div>

            @if(isset($currentMenu))
            <div class="card shadow-sm accordion" id="addMenuAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button bg-light fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAddLink" aria-expanded="true">
                            Özel Bağlantı Ekle
                        </button>
                    </h2>
                    <div id="collapseAddLink" class="accordion-collapse collapse show" data-bs-parent="#addMenuAccordion">
                        <div class="accordion-body">
                            <form action="{{ route('menus.item.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="menu_id" value="{{ $currentMenu->id }}">
                                
                                <div class="mb-3">
                                    <label class="small mb-1">Bağlantı Metni (Gezinme Etiketi)</label>
                                    <input type="text" name="title" class="form-control" placeholder="Örn: Hakkımızda" required>
                                </div>
                                <div class="mb-3">
                                    <label class="small mb-1">URL</label>
                                    <input type="text" name="url" class="form-control" placeholder="https://" required>
                                </div>
                                <div class="mb-3">
                                    <input type="hidden" name="hide_title" value="0">
                                    <input class="form-check-input" type="checkbox" name="hide_title" value="1" id="hideTitleNew">
                                    <label class="form-check-label small" for="hideTitleNew">Metni Gizle (Sadece Görsel/İkon Göster)</label>
                                </div>
                                <button type="submit" class="btn btn-outline-primary btn-sm float-end">Menüye Ekle</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- SAĞ TARAF: Sürükle-Bırak Menü Yapısı -->
        <div class="col-lg-8">
            @if(isset($currentMenu))
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <strong>Menü Yapısı ({{ $currentMenu->name }})</strong>
                    <span class="badge bg-primary-soft text-primary">Sürükle & Bırak ile sırala</span>
                </div>
                <div class="card-body bg-light">
                    
                    <div class="accordion" id="menuStructureAccordion" class="sortable-list">
                        @forelse($currentMenu->items as $item)
                            <!-- 1. SEVİYE: ANA MENÜ -->
                            <div class="accordion-item mb-2 border rounded sortable-item bg-white" data-id="{{ $item->id }}">
                                <h2 class="accordion-header d-flex align-items-center pe-3">
                                    <span class="drag-handle px-3 text-muted" style="cursor: grab;"><i class="fas fa-arrows-alt"></i></span>
                                    <button class="accordion-button collapsed px-2" type="button" data-bs-toggle="collapse" data-bs-target="#menuItem-{{ $item->id }}">
                                        <strong>{{ $item->title }}</strong> <span class="ms-auto small text-muted">Ana Bağlantı</span>
                                    </button>
                                </h2>
                                <div id="menuItem-{{ $item->id }}" class="accordion-collapse collapse" data-bs-parent="#menuStructureAccordion">
                                    <div class="accordion-body border-top bg-white">
                                        <form action="{{ route('menus.item.update', $item->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <div class="row">
                                                <div class="col-md-6 mb-3"><label class="small mb-1">Bağlantı Metni</label><input type="text" name="title" class="form-control" value="{{ $item->title }}" required></div>
                                                <div class="col-md-6 mb-3"><label class="small mb-1">URL</label><input type="text" name="url" class="form-control" value="{{ $item->url }}" required></div>
                                            </div>
                                            <div class="mb-3"><label class="small mb-1">Görsel / İkon HTML</label><textarea name="icon_html" class="form-control font-monospace" rows="2">{{ $item->icon_html }}</textarea></div>
                                            <div class="row">
                                                <div class="col-md-4 mb-3"><label class="small mb-1">CSS Sınıfları</label><input type="text" name="css_class" class="form-control" value="{{ $item->css_class }}"></div>
                                                <div class="col-md-4 mb-3"><label class="small mb-1">Açılış Hedefi</label><select name="target" class="form-select"><option value="_self" {{ $item->target == '_self' ? 'selected' : '' }}>Aynı Sekme</option><option value="_blank" {{ $item->target == '_blank' ? 'selected' : '' }}>Yeni Sekme</option></select></div>
                                                <div class="col-md-4 mb-3">
                                                    <label class="small mb-1">Üst Menüsü</label>
                                                    <select name="parent_id" class="form-select parent-select">
                                                        <option value="">Yok (Ana Linke Çevir)</option>
                                                        @foreach($currentMenu->items as $parentOption)
                                                            @if($parentOption->id != $item->id)
                                                                <option value="{{ $parentOption->id }}" {{ $item->parent_id == $parentOption->id ? 'selected' : '' }}>{{ $parentOption->title }}</option>
                                                                @foreach($parentOption->children as $subOption)
                                                                    @if($subOption->id != $item->id)
                                                                        <option value="{{ $subOption->id }}" {{ $item->parent_id == $subOption->id ? 'selected' : '' }}>-- {{ $subOption->title }}</option>
                                                                    @endif
                                                                @endforeach
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <input type="hidden" name="hide_title" value="0">
                                                <input class="form-check-input" type="checkbox" name="hide_title" value="1" id="hideTitleMain_{{ $item->id }}" {{ $item->hide_title ? 'checked' : '' }}>
                                                <label class="form-check-label small fw-bold text-primary" for="hideTitleMain_{{ $item->id }}">Metni Gizle (Sadece Görsel/İkon Göster)</label>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mt-3">
                                                <a href="#" onclick="event.preventDefault(); document.getElementById('delete-form-{{ $item->id }}').submit();" class="text-danger small text-decoration-none">Kaldır</a>
                                                <button type="submit" class="btn btn-primary btn-sm">Kaydet</button>
                                            </div>
                                        </form>
                                        <form id="delete-form-{{ $item->id }}" action="{{ route('menus.item.destroy', $item->id) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- 2. SEVİYE: ALT MENÜLER -->
                            @foreach($item->children as $child)
                                <div class="accordion-item mb-2 border-start border-4 border-primary rounded ms-5 sortable-item bg-white" data-id="{{ $child->id }}">
                                    <h2 class="accordion-header d-flex align-items-center pe-3">
                                        <span class="drag-handle px-3 text-muted" style="cursor: grab;"><i class="fas fa-arrows-alt"></i></span>
                                        <button class="accordion-button collapsed px-2 py-2" style="background:#f8f9fa;" type="button" data-bs-toggle="collapse" data-bs-target="#menuItem-{{ $child->id }}">
                                            <span>{{ $child->title }}</span> <span class="ms-auto small text-muted">2. Seviye Alt Bağlantı</span>
                                        </button>
                                    </h2>
                                    <div id="menuItem-{{ $child->id }}" class="accordion-collapse collapse" data-bs-parent="#menuStructureAccordion">
                                        <div class="accordion-body border-top bg-white">
                                            <form action="{{ route('menus.item.update', $child->id) }}" method="POST">
                                                @csrf @method('PUT')
                                                <div class="row">
                                                    <div class="col-md-6 mb-3"><label class="small mb-1">Bağlantı Metni</label><input type="text" name="title" class="form-control" value="{{ $child->title }}" required></div>
                                                    <div class="col-md-6 mb-3"><label class="small mb-1">URL</label><input type="text" name="url" class="form-control" value="{{ $child->url }}" required></div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4 mb-3"><label class="small mb-1">CSS Sınıfları</label><input type="text" name="css_class" class="form-control" value="{{ $child->css_class }}"></div>
                                                    <div class="col-md-4 mb-3"><label class="small mb-1">Açılış Hedefi</label><select name="target" class="form-select"><option value="_self" {{ $child->target == '_self' ? 'selected' : '' }}>Aynı Sekme</option><option value="_blank" {{ $child->target == '_blank' ? 'selected' : '' }}>Yeni Sekme</option></select></div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="small mb-1">Üst Menüsü</label>
                                                        <select name="parent_id" class="form-select parent-select">
                                                            <option value="">Yok (Ana Linke Çevir)</option>
                                                            @foreach($currentMenu->items as $parentOption)
                                                                @if($parentOption->id != $child->id)
                                                                    <option value="{{ $parentOption->id }}" {{ $child->parent_id == $parentOption->id ? 'selected' : '' }}>{{ $parentOption->title }}</option>
                                                                    @foreach($parentOption->children as $subOption)
                                                                        @if($subOption->id != $child->id)
                                                                            <option value="{{ $subOption->id }}" {{ $child->parent_id == $subOption->id ? 'selected' : '' }}>-- {{ $subOption->title }}</option>
                                                                        @endif
                                                                    @endforeach
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-between mt-3">
                                                    <a href="#" onclick="event.preventDefault(); document.getElementById('delete-form-{{ $child->id }}').submit();" class="text-danger small">Kaldır</a>
                                                    <button type="submit" class="btn btn-primary btn-sm">Kaydet</button>
                                                </div>
                                            </form>
                                            <form id="delete-form-{{ $child->id }}" action="{{ route('menus.item.destroy', $child->id) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. SEVİYE: ALTININ ALTI MENÜLER (Raporlar vs) -->
                                @foreach($child->children as $grandchild)
                                    <div class="accordion-item mb-2 border-start border-4 border-info rounded ms-5 ps-4 sortable-item bg-white" data-id="{{ $grandchild->id }}">
                                        <h2 class="accordion-header d-flex align-items-center pe-3">
                                            <span class="drag-handle px-3 text-muted" style="cursor: grab;"><i class="fas fa-arrows-alt"></i></span>
                                            <button class="accordion-button collapsed px-2 py-1" style="background:#f1f4f9; font-size:0.9rem;" type="button" data-bs-toggle="collapse" data-bs-target="#menuItem-{{ $grandchild->id }}">
                                                <i class="fas fa-level-up-alt fa-rotate-90 text-muted me-2"></i> <span>{{ $grandchild->title }}</span> <span class="ms-auto small text-muted">3. Seviye Alt Bağlantı</span>
                                            </button>
                                        </h2>
                                        <div id="menuItem-{{ $grandchild->id }}" class="accordion-collapse collapse" data-bs-parent="#menuStructureAccordion">
                                            <div class="accordion-body border-top bg-white">
                                                <form action="{{ route('menus.item.update', $grandchild->id) }}" method="POST">
                                                    @csrf @method('PUT')
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3"><label class="small mb-1">Bağlantı Metni</label><input type="text" name="title" class="form-control" value="{{ $grandchild->title }}" required></div>
                                                        <div class="col-md-6 mb-3"><label class="small mb-1">URL</label><input type="text" name="url" class="form-control" value="{{ $grandchild->url }}" required></div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-4 mb-3"><label class="small mb-1">CSS Sınıfları</label><input type="text" name="css_class" class="form-control" value="{{ $grandchild->css_class }}"></div>
                                                        <div class="col-md-4 mb-3"><label class="small mb-1">Açılış Hedefi</label><select name="target" class="form-select"><option value="_self" {{ $grandchild->target == '_self' ? 'selected' : '' }}>Aynı Sekme</option><option value="_blank" {{ $grandchild->target == '_blank' ? 'selected' : '' }}>Yeni Sekme</option></select></div>
                                                        <div class="col-md-4 mb-3">
                                                            <label class="small mb-1">Üst Menüsü</label>
                                                            <select name="parent_id" class="form-select parent-select">
                                                                <option value="">Yok (Ana Linke Çevir)</option>
                                                                @foreach($currentMenu->items as $parentOption)
                                                                    <option value="{{ $parentOption->id }}" {{ $grandchild->parent_id == $parentOption->id ? 'selected' : '' }}>{{ $parentOption->title }}</option>
                                                                    @foreach($parentOption->children as $subOption)
                                                                        <option value="{{ $subOption->id }}" {{ $grandchild->parent_id == $subOption->id ? 'selected' : '' }}>-- {{ $subOption->title }}</option>
                                                                    @endforeach
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-between mt-3">
                                                        <a href="#" onclick="event.preventDefault(); document.getElementById('delete-form-{{ $grandchild->id }}').submit();" class="text-danger small">Kaldır</a>
                                                        <button type="submit" class="btn btn-primary btn-sm">Kaydet</button>
                                                    </div>
                                                </form>
                                                <form id="delete-form-{{ $grandchild->id }}" action="{{ route('menus.item.destroy', $grandchild->id) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endforeach

                        @empty
                            <div class="text-center text-muted p-4">Bu menüde henüz link bulunmuyor.</div>
                        @endforelse
                    </div>

                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var el = document.getElementById('menuStructureAccordion');
        if (el) {
            Sortable.create(el, {
                handle: '.drag-handle',
                animation: 150,
                ghostClass: 'bg-light',
                onEnd: function (evt) {
                    let items = [];
                    document.querySelectorAll('.sortable-item').forEach((item, index) => {
                        let parentSelect = item.querySelector('.parent-select');
                        items.push({
                            id: item.getAttribute('data-id'),
                            order: index,
                            parent_id: parentSelect ? parentSelect.value : null
                        });
                    });
                    fetch("{{ route('menus.order.update') }}", {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                        body: JSON.stringify({ items: items })
                    });
                }
            });
        }
    });
</script>
@endsection