@extends('layouts.app')
@section('title', 'استعادة كلمة المرور')
@section('page', 'forgot')
@section('content')
<section id="forgot" class="auth">
<form class="panel form-panel narrow" method="POST" action="{{ route('password.email') }}">
@csrf
<span class="kicker">استعادة الحساب</span><h1>استعادة كلمة المرور</h1>
<p>اكتب البريد الإلكتروني المسجل على حسابك، وسنرسل لك رابطًا لتعيين كلمة مرور جديدة.</p>
<label>البريد الإلكتروني<input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com"></label>
@error('email')<small class="field-error">{{ $message }}</small>@enderror
<button class="btn primary">إرسال رابط الاستعادة</button>
@if(session('dev_link'))
  <div style="margin-top:14px;background:#eef7f6;border:1px solid #cfe9e4;border-radius:12px;padding:12px;font-size:12px;line-height:1.9">
    رابط إعادة تعيين كلمة المرور (يظهر محليًا فقط، ولا يظهر في الإنتاج):
    <a href="{{ session('dev_link') }}" style="display:block;margin-top:6px;direction:ltr;text-align:left;word-break:break-all;font-weight:700">{{ session('dev_link') }}</a>
    <span style="color:#6b7b86;font-size:11px">صلاحية الرابط ٦٠ دقيقة، ويعمل مرة واحدة فقط.</span>
  </div>
@endif
<p><a href="{{ route('login') }}">العودة إلى تسجيل الدخول</a></p>
</form>
</section>
@endsection
