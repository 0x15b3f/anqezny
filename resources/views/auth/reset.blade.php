@extends('layouts.app')
@section('title', 'تعيين كلمة مرور جديدة')
@section('page', 'reset')
@section('content')
<section id="reset" class="auth">
<form class="panel form-panel narrow" method="POST" action="{{ route('password.update') }}">
@csrf
<input type="hidden" name="token" value="{{ $token }}">
<span class="kicker">خطوة واحدة</span><h1>تعيين كلمة مرور جديدة</h1>
<label>البريد الإلكتروني<input type="email" name="email" value="{{ old('email', $email) }}" required></label>
@error('email')<small class="field-error">{{ $message }}</small>@enderror
<label>كلمة المرور الجديدة<input type="password" name="password" minlength="8" required autocomplete="new-password"></label>
@error('password')<small class="field-error">{{ $message }}</small>@enderror
<label>تأكيد كلمة المرور<input type="password" name="password_confirmation" required autocomplete="new-password"></label>
<p style="font-size:11px;color:#6b7b86">٨ أحرف على الأقل، وحرف إنجليزي كبير واحد، ورمز خاص واحد مثل @ أو # أو !</p>
<button class="btn primary">حفظ كلمة المرور</button>
<p><a href="{{ route('login') }}">العودة إلى تسجيل الدخول</a></p>
</form>
</section>
@endsection
