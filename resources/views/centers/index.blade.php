@extends('layouts.app')
@section('title', 'مراكز الصيانة')
@section('page', 'centers')
@section('content')
<section id="centers">
<div class="page-head"><span class="kicker">الصيانة والإصلاح</span><h1>مراكز الصيانة وورش الإصلاح</h1><p>اعثر على مقدم الخدمة المناسب وقارن بين الخيارات.</p></div>
<form class="filters" method="GET" action="{{ route('centers') }}">
<label>نوع الخدمة<select name="type"><option value="">كل الخدمات</option>
@foreach(['ميكانيكا','كهرباء','إطارات','زيوت وفلاتر','فرامل','عفشة','بطاريات','تكييف'] as $service)
<option value="{{ $service }}" @selected($type === $service)>{{ $service }}</option>
@endforeach
</select></label>
<label>المنطقة<input name="area" value="{{ $area }}" placeholder="المنصورة، طلخا، ميت غمر..."></label>
<label>نوع السيارة<input name="car" value="{{ $car }}" placeholder="مثال: شيفروليه أوبترا 2019"></label>
<button class="btn primary">بحث</button>
<input type="hidden" name="lat" id="nearbyLat" value="{{ $hasLocation ? $lat : '' }}">
<input type="hidden" name="lng" id="nearbyLng" value="{{ $hasLocation ? $lng : '' }}">
<button type="button" class="btn outline" id="nearbyBtn">◎ الأقرب إليّ</button>
</form>
<small class="nearby-status" id="nearbyStatus" role="status" aria-live="polite">@if($hasLocation)مرتبة حسب قربها من موقعك الحالي — الموقع تقريبي بحدود دقة جهازك.@else اضغط «الأقرب إليّ» ليستخدم المتصفح موقعك الحالي ويرتب المراكز من الأقرب إلى الأبعد.@endif</small>
@if($hasLocation)
<p class="nearby-note">موقعك الحالي: <span class="coords">{{ gps_point($lat, $lng) }}</span><a class="map-link" href="{{ osm_url($lat, $lng) }}" target="_blank" rel="noopener">افتح موقعي على الخريطة</a><a class="map-link" href="{{ route('centers', array_filter(['type' => $type, 'area' => $area, 'car' => $car])) }}">إلغاء الترتيب حسب القرب</a></p>
@endif
<div class="map-view" id="centersMapView">
<div class="map-view-head"><b>الخريطة</b><small>@if($hasLocation)كل مركز معروض على الخريطة، وموقعك الحالي بالبرتقالي، والترتيب من الأقرب إليك.@else كل المراكز المعتمدة على الخريطة. اضغط «الأقرب إليّ» لترتيبها حسب موقعك الحالي.@endif</small></div>
<div class="map-view-grid">
<div class="map-block">
<div id="centersMap" class="map-canvas map-canvas-wide" data-icon-path="{{ asset('assets/vendor/leaflet/images') }}/" data-city-lat="31.0375660" data-city-lng="31.3864900"@if($hasLocation) data-user-lat="{{ $lat }}" data-user-lng="{{ $lng }}"@endif></div>
<small class="map-hint">خريطة OpenStreetMap المفتوحة — مواقع المراكز تقريبية على مستوى الحي أو الشارع.</small>
</div>
<ol class="nearby-list" id="nearbyList">
@foreach($providers as $provider)
<li><a href="{{ route('centers.show', $provider) }}">{{ $provider->business_name }}</a><small>{{ $provider->area ?: $provider->governorate }}@if($provider->distance_km !== null) — يبعد {{ ar_num($provider->distance_km, 1) }} كم @endif</small></li>
@endforeach
</ol>
</div>
<script type="application/json" id="centersMapData">@json($mapPoints)</script>
</div>
<div class="results-heading"><b>مقدمو الخدمة</b><small>{{ ar_num($providers->count()) }} نتيجة — بيانات حقيقية من قاعدة المنصة</small></div>
<div id="centerResults" class="cards">
@forelse($providers as $provider)
<article class="result">
<div class="car-thumb"><img src="{{ asset('assets/img/car-'.(($provider->id % 3) + 1).'.jpg') }}" alt="سيارة من السوق المصري" loading="lazy" onerror="this.style.display='none'"></div>
<div>📍 {{ $provider->area ?: $provider->governorate }}　<span class="rating">★ {{ $provider->averageRating() ? ar_num($provider->averageRating(), 1) : 'جديد' }}</span>@if($provider->distance_km !== null)<span class="distance">يبعد {{ ar_num($provider->distance_km, 1) }} كم</span>@endif</div>
<h3>{{ $provider->business_name }}</h3>
<p>{{ implode(' • ', $provider->serviceNames()) ?: 'خدمات صيانة' }}<br>{{ $provider->address ?: $provider->governorate }}<br>☎ {{ $provider->phone ?: 'غير مسجل' }}</p>
@if($provider->hasLocation())
<p class="result-location"><span class="coords">{{ gps_point($provider->latitude, $provider->longitude) }}</span><a class="map-link" href="{{ $provider->mapUrl() }}" target="_blank" rel="noopener">الموقع على الخريطة</a></p>
@else
<p class="result-location"><span class="muted">لم يُسجَّل موقع GPS لهذا المركز بعد.</span></p>
@endif
<b>يبدأ من {{ $provider->minPrice() ? ar_num($provider->minPrice()) : '—' }} جنيه</b><br>
<a class="btn outline" href="{{ route('centers.show', $provider) }}">التفاصيل والحجز ←</a>
</article>
@empty
<p class="panel">لا توجد نتائج مطابقة. جرّب تعديل عوامل البحث.</p>
@endforelse
</div>
</section>
@endsection
@push('head')
<link rel="stylesheet" href="{{ asset('assets/vendor/leaflet/leaflet.css') }}">
@endpush
@push('scripts')
<script src="{{ asset('assets/vendor/leaflet/leaflet.js') }}"></script>
<script src="{{ asset('assets/js/location.js') }}"></script>
@endpush
