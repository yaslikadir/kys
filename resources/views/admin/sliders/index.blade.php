@extends('layouts.app')
@section('content')
<div class="container"><h1>Slider Yönetimi</h1>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<form method="POST" action="{{ route('admin.sliders.store') }}">@csrf<input name="name" placeholder="Slider adı" required><input name="slug" placeholder="slug"><button>Slider oluştur</button></form>
@foreach($sliders as $slider)
<section style="margin-top:2rem;border:1px solid #ddd;padding:1rem"><h2>{{ $slider->name }} <small>({{ $slider->slides_count }} slide)</small></h2>
<form method="POST" action="{{ route('admin.sliders.slides.store',$slider) }}" enctype="multipart/form-data">@csrf<input type="file" name="image" accept="image/*" required><input name="title" placeholder="Başlık"><input name="alt_text" placeholder="Alt metin"><input name="link_url" type="url" placeholder="Bağlantı URL"><textarea name="caption" placeholder="Açıklama"></textarea><button>Slide ekle</button></form>
<ol data-sortable-slider="{{ $slider->id }}">@foreach($slider->slides as $slide)<li data-slide-id="{{ $slide->id }}"><img src="{{ Storage::disk('public')->url($slide->image_path) }}" width="120" alt=""><strong>{{ $slide->title }}</strong><form method="POST" action="{{ route('admin.sliders.slides.destroy',[$slider,$slide]) }}" style="display:inline">@csrf @method('DELETE')<button>Sil</button></form></li>@endforeach</ol></section>
@endforeach {{ $sliders->links() }}</div>
@endsection
