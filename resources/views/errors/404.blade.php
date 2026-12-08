@extends('layouts.app')
@section('title', 'الصفحة غير موجودة')
@section('page', '404')
@section('content')
<section class="auth">
<div class="panel form-panel narrow" style="text-align:center">
<div style="font-size:64px">🚧</div>
<h1>الصفحة غير موجودة</h1>
<p class="muted">الرابط الذي تحاول فتحه غير متاح أو تم نقل الصفحة.</p>
<div class="actions"><a class="btn primary" href="{{ route('home') }}">العودة للرئيسية</a> <a class="btn outline" href="{{ route('centers') }}">مراكز الصيانة</a></div>
</div>
</section>
@endsection
