@extends('layouts.app')
@section('title', $provider->business_name)
@section('page', 'center-detail')
@push('head')
<link rel="stylesheet" href="{{ asset('assets/vendor/leaflet/leaflet.css') }}">
@endpush
@push('scripts')
<script src="{{ asset('assets/vendor/leaflet/leaflet.js') }}"></script>
<script src="{{ asset('assets/js/location.js') }}"></script>
@endpush
@section('content')
<section id="center-detail">
<div class="page-head"><span class="kicker">ملف مقدم الخدمة</span><h1>{{ $provider->business_name }}</h1><p>{{ provider_type_label($provider->provider_type) }} — {{ $provider->area ?: $provider->governorate }}</p></div>
<div class="detail-layout">
<div class="panel">
<h2>نبذة عن المركز</h2>
<p>{{ $provider->services->map(fn ($s) => $s->service_name)->join('، ') ?: 'خدمات صيانة وإصلاح للسيارات' }} — {{ $provider->address ?: $provider->governorate }} — هاتف {{ $provider->phone ?: 'غير مسجل' }} — تبدأ الأسعار من {{ $provider->minPrice() ? ar_num($provider->minPrice()).' جنيه' : 'حسب الخدمة' }}.</p>
<div class="detail-tags">@foreach($provider->services as $service)<span>{{ $service->service_name }}</span>@endforeach</div>
<h3>موقع المركز</h3>
@if($provider->hasLocation())
<div class="map-block">
<div class="map-head"><b>{{ $provider->area ?: $provider->governorate }} — {{ $provider->address ?: 'العنوان غير مسجل' }}</b><small>{{ $provider->locationPrecisionLabel() }}. الإحداثيات مرجعها خريطة OpenStreetMap المفتوحة.</small></div>
<div id="providerMap" class="map-canvas" data-lat="{{ $provider->latitude }}" data-lng="{{ $provider->longitude }}" data-name="{{ $provider->business_name }}" data-icon-path="{{ asset('assets/vendor/leaflet/images') }}/"></div>
<div class="map-foot">
<span class="coords" id="providerCoords">{{ gps_point($provider->latitude, $provider->longitude) }}</span>
<a class="map-link" href="{{ $provider->mapUrl() }}" target="_blank" rel="noopener">افتح الموقع على الخريطة</a>
<a class="map-link" href="{{ $provider->directionsUrl() }}" target="_blank" rel="noopener">الاتجاهات إلى المركز</a>
</div>
</div>
@else
<p class="muted">لم يُسجَّل موقع GPS لهذا المركز بعد، لذلك لا يظهر على الخريطة. اتصل بالمركز على {{ $provider->phone ?: 'الرقم غير المسجل' }} لتأكيد العنوان قبل التوجه إليه.</p>
@endif
<h3>مواعيد العمل</h3><p>يوميًا من ١٠ صباحًا إلى ١٠ مساءً — يُرجى تأكيد الموعد مع المركز عند الحجز.</p>
@auth
@if(auth()->user()->isCustomer())
<a class="btn primary" href="{{ route('centers.book', $provider) }}">طلب حجز موعد</a>
@else
<p class="muted">الحجز متاح لحسابات أصحاب السيارات.</p>
@endif
@else
<a class="btn primary" href="{{ route('login') }}">سجّل الدخول لطلب حجز</a>
@endauth
</div>
<aside class="panel">
<h3>التقييم</h3>
<div class="score">★ {{ $provider->averageRating() ? ar_num($provider->averageRating(), 1) : '—' }} / ٥</div>
<p class="muted">{{ ar_num($provider->reviews->count()) }} تقييم منشور من عملاء المنصة.</p>
<a class="btn outline" href="{{ route('reviews') }}">عرض التقييمات</a>
@if($provider->reviews->isNotEmpty())
<div style="margin-top:14px">
@foreach($provider->reviews->take(3) as $review)
<div class="review-item"><b>{{ $review->customer?->full_name }}</b> <span class="stars">{{ str_repeat('★', $review->rating) }}</span><br>{{ $review->comment }}</div>
@endforeach
</div>
@endif
</aside>
</div>
</section>
@endsection

