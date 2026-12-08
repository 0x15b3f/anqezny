@extends('layouts.app')
@section('title', 'حجز موعد — '.$provider->business_name)
@section('page', 'booking')
@section('content')
<section id="booking">
<div class="page-head"><span class="kicker">حجز موعد</span><h1>حدد تفاصيل الحجز</h1><p>{{ $provider->business_name }} — {{ $provider->area ?: $provider->governorate }}</p></div>
<form class="panel form-panel" id="bookingForm" method="POST" action="{{ route('centers.book.store', $provider) }}">
@csrf
<label>السيارة
@if($cars->isNotEmpty())
<select name="car" required>@foreach($cars as $car)<option value="{{ $car->label }}">{{ $car->label }}</option>@endforeach</select>
@else
<input name="car" required placeholder="مثال: شيفروليه أوبترا 2019">
<small class="help">يمكنك إضافة سياراتك من <a href="{{ route('profile.edit') }}">ملفك الشخصي</a> لتظهر هنا.</small>
@endif
</label>
@error('car')<small class="field-error">{{ $message }}</small>@enderror
<label>الخدمة المطلوبة
<select name="service_id" required><option value="">اختر الخدمة</option>
@foreach($provider->services as $service)
<option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>{{ $service->service_name }} — {{ ar_num($service->base_price) }} جنيه</option>
@endforeach
</select></label>
@error('service_id')<small class="field-error">{{ $message }}</small>@enderror
<label>التاريخ<input type="date" name="date" value="{{ old('date') }}" min="{{ now()->toDateString() }}" required></label>
@error('date')<small class="field-error">{{ $message }}</small>@enderror
<label>الوقت<input type="time" name="time" value="{{ old('time') }}" required></label>
@error('time')<small class="field-error">{{ $message }}</small>@enderror
<label>ملاحظات<textarea name="notes" placeholder="اكتب أي تفاصيل إضافية">{{ old('notes') }}</textarea></label>
<button class="btn primary">تأكيد طلب الحجز</button>
</form>
</section>
@endsection
