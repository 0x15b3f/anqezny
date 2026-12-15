@extends('layouts.app')
@section('title', 'إنقاذ الطريق')
@section('page', 'rescue')
@push('head')
<link rel="stylesheet" href="{{ asset('assets/vendor/leaflet/leaflet.css') }}">
@endpush
@push('scripts')
<script src="{{ asset('assets/vendor/leaflet/leaflet.js') }}"></script>
<script src="{{ asset('assets/js/map-picker.js') }}"></script>
@endpush
@section('content')
<section id="rescue">
<div class="page-head"><span class="kicker">مساعدة الطريق</span><h1>عربيتك عطلت؟ ابدأ طلب المساعدة</h1><p>حدد المشكلة والموقع لمساعدة مقدم الخدمة على فهم احتياجك.</p></div>
<div class="detail-layout">
@auth
@if(auth()->user()->isCustomer())
<form class="panel form-panel" id="rescueForm" method="POST" action="{{ route('rescue.store') }}">
@csrf
<h2>طلب مساعدة جديد</h2>
<label>السيارة<input name="vehicle" value="{{ old('vehicle') }}" required placeholder="مثال: شيفروليه أوبترا 2019"></label>
@error('vehicle')<small class="field-error">{{ $message }}</small>@enderror
<label>نوع المشكلة<select name="problem" id="problem" required><option value="">اختر نوع المشكلة</option>
@foreach(['بطارية','إطار / بنشر','عطل ميكانيكي','ونش / نقل السيارة','نفاد الوقود','مشكلة أخرى'] as $problem)
<option value="{{ $problem }}" @selected(old('problem') === $problem)>{{ $problem }}</option>
@endforeach
</select></label>
@error('problem')<small class="field-error">{{ $message }}</small>@enderror
<label>وصف العطل<textarea name="details" id="problemText" required placeholder="اشرح ما حدث والأعراض الظاهرة">{{ old('details') }}</textarea></label>
@error('details')<small class="field-error">{{ $message }}</small>@enderror
<label>موقع السيارة<input name="location" id="rescueLocation" value="{{ old('location') }}" required placeholder="العنوان أو المنطقة"></label>
@error('location')<small class="field-error">{{ $message }}</small>@enderror
<div class="map-block">
<div class="map-head"><b>موقعك على الخريطة</b><small>اضغط «تحديد موقعي الحالي» ليأخذ المتصفح إحداثيات GPS من جهازك، أو اضغط على الخريطة نفسها لتحريك الدبوس يدويًا.</small></div>
<div id="rescueMap" class="map-canvas" data-icon-path="{{ asset('assets/vendor/leaflet/images') }}/"></div>
<div class="map-foot">
<button type="button" class="btn outline" id="getLocation">◎ تحديد موقعي الحالي</button>
<span class="coords" id="locationCoords">{{ old('latitude') && old('longitude') ? old('latitude').', '.old('longitude') : 'لم يتم تحديد الموقع بعد' }}</span>
</div>
<small class="map-hint" id="locationStatus" role="status" aria-live="polite">الإحداثيات تُرسل مع الطلب، فيصل مقدم المساعدة إلى مكانك بدقة بدل الاعتماد على وصف العنوان.</small>
</div>
<input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
<input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">
<button class="btn primary">إرسال طلب المساعدة</button>
<small class="muted">يُسند الطلب تلقائيًا إلى مقدم مساعدة معتمد، وتتابع حالته من صفحة حجوزاتي.</small>
</form>
@else
<div class="panel form-panel"><h2>طلب المساعدة لأصحاب السيارات</h2><p class="muted">هذا الحساب مقدم خدمة. طلبات المساعدة الواردة تظهر في لوحة مقدم الخدمة.</p><a class="btn outline" href="{{ route('provider.dashboard') }}">لوحة مقدم الخدمة</a></div>
@endif
@else
<div class="panel form-panel"><h2>سجّل الدخول أولًا</h2><p class="muted">تحتاج حساب صاحب سيارة لتسجيل طلب مساعدة ومتابعته.</p><a class="btn primary" href="{{ route('login') }}">تسجيل الدخول</a> <a class="btn outline" href="{{ route('register') }}">إنشاء حساب</a></div>
@endauth
<aside class="panel safety-note"><div class="rescue-illustration">🚘</div><h2>سلامتك أولًا</h2><p>شغّل إشارات الانتظار، ابتعد عن حركة المرور، ولا تحاول إصلاح عطل خطر بنفسك.</p>
<div class="request-state"><b>حالة آخر طلب</b><span>{{ $last ? $last->request_number.' — '.rescue_status_label($last->request_status) : 'لا يوجد طلب' }}</span></div>
@if($last)<p class="muted" style="color:#c5cdd2;margin-top:10px">{{ $last->issue_description }}</p>@endif
</aside>
</div>
</section>
@endsection
