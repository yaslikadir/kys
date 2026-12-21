@extends('layouts.backend.admin')
@section('title', 'Formu Düzenle')
@section('content')
@include('backend.forms._form', ['form' => $form])
@endsection
