@extends('layouts.app')
@section('title', 'إنشاء حساب')
@section('page', 'register')
@section('content')
<section id="register" class="auth">
<form class="panel form-panel narrow" id="registerForm" method="POST" action="{{ route('register') }}">
@csrf
<span class="kicker">انضم إلى أنقذني</span><h1>إنشاء حساب جديد</h1>
<label>الاسم بالكامل<input name="full_name" value="{{ old('full_name') }}" required></label>
@error('full_name')<small class="field-error">{{ $message }}</small>@enderror
<label>البريد الإلكتروني<input type="email" name="email" value="{{ old('email') }}" required></label>
@error('email')<small class="field-error">{{ $message }}</small>@enderror
<label>رقم الهاتف<input type="tel" name="phone" value="{{ old('phone') }}" pattern="01[0125][0-9]{8}" required placeholder="01012345678" inputmode="numeric" maxlength="11" title="أدخل رقمًا مصريًا مكونًا من 11 رقمًا ويبدأ بـ 010 أو 011 أو 012 أو 015"></label>
@error('phone')<small class="field-error">{{ $message }}</small>@enderror
<label>نوع الحساب<select id="account_type" name="account_type" required>
<option value="">اختر نوع الحساب</option>
<option value="customer" @selected(old('account_type')==='customer')>صاحب سيارة</option>
<option value="center" @selected(old('account_type')==='center')>مركز صيانة</option>
<option value="workshop" @selected(old('account_type')==='workshop')>ورشة إصلاح</option>
<option value="supplier" @selected(old('account_type')==='supplier')>مورد قطع غيار</option>
<option value="rescue" @selected(old('account_type')==='rescue')>مقدم خدمة طوارئ</option>
</select></label>
@error('account_type')<small class="field-error">{{ $message }}</small>@enderror
<div data-provider-field class="hidden" style="display:grid;gap:13px">
<label>اسم النشاط التجاري<input name="business_name" value="{{ old('business_name') }}" placeholder="اسم المركز أو الورشة أو المتجر"></label>
@error('business_name')<small class="field-error">{{ $message }}</small>@enderror
<label>المنطقة<input name="area" value="{{ old('area') }}" placeholder="مثال: المنصورة، طلخا"></label>
</div>
<label>كلمة المرور<input id="password" type="password" name="password" minlength="8" required placeholder="8 أحرف على الأقل" autocomplete="new-password"></label>
<small class="muted">يجب أن تحتوي على 8 أحرف على الأقل، وحرف إنجليزي كبير ورمز خاص.</small>
@error('password')<small class="field-error">{{ $message }}</small>@enderror
<label>تأكيد كلمة المرور<input id="confirmPassword" type="password" name="password_confirmation" minlength="8" required autocomplete="new-password" placeholder="أعد كتابة كلمة المرور"></label>
<button class="btn primary">إنشاء الحساب</button>
<p class="muted">حسابات أصحاب السيارات تتفعّل فورًا، وحسابات مقدمي الخدمات تُراجعها الإدارة قبل الظهور في المنصة.</p>
</form>
</section>
@endsection
