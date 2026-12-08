@extends('layouts.app')
@section('title', 'الشكاوى')
@section('page', 'complaints')
@section('content')
<section id="complaints">
<div class="page-head"><span class="kicker">خدمة العملاء</span><h1>الشكاوى ومتابعتها</h1><p>سجل شكوى بخصوص خدمة أو مقدم خدمة، وتابع رد الإدارة وحالة المعالجة.</p></div>
<div class="detail-layout">
<form class="panel form-panel" id="complaintForm" method="POST" action="{{ route('complaints.store') }}">
@csrf
<h2>تقديم شكوى جديدة</h2>
<label>نوع الشكوى<select name="complaint_type" required><option value="">اختر نوع الشكوى</option>
@foreach(['مشكلة في حجز صيانة','مشكلة في مقدم الخدمة','مشكلة في قطعة غيار أو مورد','مشكلة في طلب المساعدة على الطريق','مشكلة في الحساب أو استخدام المنصة','أخرى'] as $type)
<option value="{{ $type }}" @selected(old('complaint_type') === $type)>{{ $type }}</option>
@endforeach
</select></label>
@error('complaint_type')<small class="field-error">{{ $message }}</small>@enderror
<label>اسم مقدم الخدمة (إن وجد)<input name="provider_name" value="{{ old('provider_name') }}" placeholder="اسم المركز أو الورشة أو المورد"></label>
<label>رقم الطلب أو الحجز (اختياري)<input name="reference" value="{{ old('reference') }}" placeholder="رقم الحجز أو الطلب إن وجد"></label>
<label>تفاصيل الشكوى<textarea name="details" required minlength="15" maxlength="1200" placeholder="اشرح المشكلة بالتفصيل، ومتى حدثت، وما الذي تتوقع معالجته...">{{ old('details') }}</textarea></label>
@error('details')<small class="field-error">{{ $message }}</small>@enderror
<button class="btn primary">إرسال الشكوى</button>
<small class="muted">تُسجل الشكوى في قاعدة المنصة وتراجعها الإدارة، ويظهر ردها هنا.</small>
</form>
<div class="panel"><h2>شكاواي</h2>
<div id="myComplaints">
@forelse($complaints as $complaint)
<article class="complaint-card">
<div class="complaint-head"><b>{{ $complaint->complaint_type }}</b><span class="status">{{ complaint_status_label($complaint->status) }}</span></div>
<p>{{ $complaint->details }}</p>
<small>رقم الشكوى: {{ $complaint->id }} — {{ ar_datetime($complaint->created_at) }}</small>
@if($complaint->provider_name)<p>مقدم الخدمة: {{ $complaint->provider_name }}</p>@endif
@if($complaint->reference)<p>رقم الطلب: {{ $complaint->reference }}</p>@endif
@if($complaint->admin_reply)<div class="admin-reply"><b>رد الإدارة</b><p>{{ $complaint->admin_reply }}</p></div>@endif
</article>
@empty
<p class="empty">لم تقدم أي شكاوى حتى الآن.</p>
@endforelse
</div>
</div>
</div>
</section>
@endsection
