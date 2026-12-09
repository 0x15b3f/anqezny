@extends('layouts.app')
@section('title', 'تسجيل الدخول')
@section('page', 'login')
@section('content')
<section id="login" class="auth">
<form class="panel form-panel narrow" id="loginForm" method="POST" action="{{ route('login') }}">
@csrf
<span class="kicker">مرحبًا بعودتك</span><h1>تسجيل الدخول</h1>
<label>البريد الإلكتروني<input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com"></label>
@error('email')<small class="field-error">{{ $message }}</small>@enderror
<label>كلمة المرور<input type="password" name="password" required autocomplete="current-password"></label>
@error('password')<small class="field-error">{{ $message }}</small>@enderror
<label class="row" style="border:0;padding:0;font-size:11px"><span><input type="checkbox" name="remember" value="1" style="width:auto"> تذكرني</span></label>
<button class="btn primary">دخول</button>
<p>ليس لديك حساب؟ <a href="{{ route('register') }}">إنشاء حساب</a></p>
<p><a href="{{ route('password.request') }}">نسيت كلمة المرور؟ استعدها من هنا</a></p>
</form>
</section>
@endsection
