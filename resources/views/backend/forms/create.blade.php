@extends('layouts.backend.admin')
@section('title', 'Yeni Form')
@section('content')
@include('backend.forms._form', ['form' => $form])
@endsection
