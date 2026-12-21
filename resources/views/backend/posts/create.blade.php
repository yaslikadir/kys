@extends('layouts.backend.admin')
@section('title', 'Yeni Yazı')
@section('content')
@include('backend.posts._form', ['post' => $post, 'categories' => $categories])
@endsection
