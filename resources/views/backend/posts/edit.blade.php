@extends('layouts.backend.admin')
@section('title', 'Yazıyı Düzenle')
@section('content')
@include('backend.posts._form', ['post' => $post, 'categories' => $categories])
@endsection
