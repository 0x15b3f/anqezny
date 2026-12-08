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
</form>
<div class="results-heading"><b>مقدمو الخدمة</b><small>{{ ar_num($providers->count()) }} نتيجة — بيانات حقيقية من قاعدة المنصة</small></div>
<div id="centerResults" class="cards">
@forelse($providers as $provider)
<article class="result">
<div class="car-thumb"><img src="{{ asset('assets/img/car-'.(($provider->id % 3) + 1).'.jpg') }}" alt="سيارة من السوق المصري" loading="lazy" onerror="this.style.display='none'"></div>
<div>📍 {{ $provider->area ?: $provider->governorate }}　<span class="rating">★ {{ $provider->averageRating() ? ar_num($provider->averageRating(), 1) : 'جديد' }}</span></div>
<h3>{{ $provider->business_name }}</h3>
<p>{{ implode(' • ', $provider->serviceNames()) ?: 'خدمات صيانة' }}<br>{{ $provider->address ?: $provider->governorate }}<br>☎ {{ $provider->phone ?: 'غير مسجل' }}</p>
<b>يبدأ من {{ $provider->minPrice() ? ar_num($provider->minPrice()) : '—' }} جنيه</b><br>
<a class="btn outline" href="{{ route('centers.show', $provider) }}">التفاصيل والحجز ←</a>
</article>
@empty
<p class="panel">لا توجد نتائج مطابقة. جرّب تعديل عوامل البحث.</p>
@endforelse
</div>
</section>
@endsection
