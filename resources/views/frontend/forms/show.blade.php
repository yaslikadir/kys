@extends('layouts.frontend.app')
@section('title', $form->page_title ?: $form->name)
@section('content')
@include('frontend.forms._styles')
<style>
.public-managed-form{--blog-green:#145c38;max-width:920px;margin:52px auto 76px;padding:0 18px;color:#1f2933}
.public-managed-form .mf-card{background:#fff;border:1px solid #dce5df;border-radius:18px;box-shadow:0 12px 36px rgba(20,50,35,.08);overflow:hidden}
.public-managed-form .mf-head{padding:30px 34px;background:linear-gradient(125deg,#f2f8f4,#fff);border-bottom:1px solid #dce5df}
.public-managed-form h1{font-size:clamp(1.65rem,3vw,2.35rem);font-weight:750;line-height:1.18;margin:0 0 10px;color:#153d2b}
.public-managed-form .mf-desc{margin:0;color:#52625a;line-height:1.7;white-space:pre-line}
.public-managed-form .mf-body{padding:30px 34px}
@media(max-width:640px){.public-managed-form{margin:28px auto 48px;padding:0 12px}.public-managed-form .mf-head,.public-managed-form .mf-body{padding:22px 18px}}
</style>
<div class="public-managed-form"><div class="mf-card">
<header class="mf-head"><h1>{{ $form->page_title ?: $form->name }}</h1>@if($form->description)<p class="mf-desc">{{ $form->description }}</p>@endif</header>
<div class="mf-body">@include('frontend.forms._fields', ['form' => $form])</div>
</div></div>
@endsection
