@extends('layouts.app')
@section('title', 'الملف الشخصي')
@section('page', 'profile')
@section('content')
<section id="profile">
<div class="page-head"><span class="kicker">حسابي</span><h1>الملف الشخصي</h1><p id="accountStatus">{{ role_label(auth()->user()->roleCodes()[0] ?? null) }} — {{ account_status_label(auth()->user()->account_status) }}.</p></div>
<div class="detail-layout">
<form class="panel form-panel" id="profileForm" method="POST" action="{{ route('profile.update') }}">
@csrf
<label>الاسم<input name="full_name" value="{{ old('full_name', $user->full_name) }}" required></label>
@error('full_name')<small class="field-error">{{ $message }}</small>@enderror
<label>البريد الإلكتروني<input type="email" value="{{ $user->email }}" readonly></label>
<label>رقم الهاتف<input name="phone" value="{{ old('phone', $user->phone) }}" required></label>
@error('phone')<small class="field-error">{{ $message }}</small>@enderror
<button class="btn primary">حفظ التعديلات</button>
</form>
<div class="panel">
<h2>سياراتي</h2>
<div id="myCars">
@forelse($cars as $car)<p>{{ $car->label }}</p>@empty<p class="empty">لم تضف سيارة بعد.</p>@endforelse
</div>
<form method="POST" action="{{ route('profile.cars') }}" class="form-panel">@csrf
<label>إضافة سيارة<input id="carName" name="label" required placeholder="مثال: نيسان صني 2020 أو هيونداي إلنترا 2018"></label>
@error('label')<small class="field-error">{{ $message }}</small>@enderror
<button class="btn outline">إضافة السيارة</button>
</form>
@if($provider)
<h3 style="margin-top:18px">ملف مقدم الخدمة</h3>
<p>{{ $provider->business_name }} — {{ provider_type_label($provider->provider_type) }} — {{ account_status_label($provider->user->account_status) }}</p>
<a class="btn outline" href="{{ $provider->provider_type === 'spare_parts' ? route('supplier.dashboard') : route('provider.dashboard') }}">لوحة {{ $provider->provider_type === 'spare_parts' ? 'المورد' : 'مقدم الخدمة' }}</a>
@endif
</div>
</div>
</section>
@endsection
