@extends('layouts.backend.admin')
@section('title', 'Yeni Yazı Kategorisi')
@section('content')
@include('backend.post-categories._form', ['category' => $category])
@endsection
