@extends('layouts.backend.admin')
@section('title', 'Kategoriyi Düzenle')
@section('content')
@include('backend.post-categories._form', ['category' => $category])
@endsection
