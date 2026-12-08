@extends('layouts.app')
@section('title', 'التقييمات')
@section('page', 'reviews')
@section('content')
<section id="reviews">
<div class="page-head"><span class="kicker">آراء العملاء</span><h1>تقييمات مقدمي الخدمات</h1><p>متوسط التقييم {{ ar_num($average, 1) }} من ٥ بناءً على {{ ar_num($count) }} تقييم منشور.</p></div>
<div class="detail-layout">
<div class="panel"><h2>أضف تقييمك</h2>
@auth
@if(auth()->user()->isCustomer())
<form id="reviewForm" class="form-panel" method="POST" action="{{ route('reviews.store') }}">
@csrf
<label>مقدم الخدمة<select name="provider_id" required><option value="">اختر مقدم الخدمة</option>
@foreach($providers as $provider)<option value="{{ $provider->id }}" @selected(old('provider_id') == $provider->id)>{{ $provider->business_name }}</option>@endforeach
</select></label>
@error('provider_id')<small class="field-error">{{ $message }}</small>@enderror
<label>التقييم<select name="rating" required>@foreach([5,4,3,2,1] as $r)<option value="{{ $r }}">{{ ar_num($r) }} {{ $r === 1 ? 'نجمة' : 'نجوم' }}</option>@endforeach</select></label>
<label>تعليقك<textarea name="comment" required>{{ old('comment') }}</textarea></label>
@error('comment')<small class="field-error">{{ $message }}</small>@enderror
<button class="btn primary">إرسال التقييم</button>
<small class="muted">يظهر التقييم بعد مراجعة الإدارة.</small>
</form>
@else
<p class="muted">إضافة التقييمات متاحة لحسابات أصحاب السيارات.</p>
@endif
@else
<p class="muted">سجّل الدخول لحساب صاحب سيارة لإضافة تقييم.</p><a class="btn outline" href="{{ route('login') }}">تسجيل الدخول</a>
@endauth
</div>
<div class="panel"><h2>آخر التقييمات</h2>
@forelse($reviews as $review)
<div class="review-item"><b>{{ $review->provider_name }}</b> <span class="stars">{{ str_repeat('★', $review->rating) }}</span><br>{{ $review->comment }}<br><small class="muted">{{ $review->customer?->full_name }} — {{ ar_date($review->created_at) }}</small></div>
@empty
<p class="empty">لا توجد تقييمات منشورة حتى الآن.</p>
@endforelse
</div>
</div>
</section>
@endsection
