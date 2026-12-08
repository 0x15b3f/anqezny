@extends('layouts.app')
@section('title', 'قطع الغيار')
@section('page', 'parts')
@section('content')
<section id="parts">
<div class="page-head"><span class="kicker">قطع الغيار</span><h1>ابحث عن قطعة سيارتك</h1><p>حدد بيانات السيارة والقطعة لمراجعة البدائل المتاحة.</p></div>
<form class="filters" method="GET" action="{{ route('parts') }}">
<label>ماركة السيارة<select name="make"><option value="">اختر الماركة</option>
@foreach(['هيونداي','كيا','تويوتا','نيسان','شيفروليه','فيات'] as $brand)
<option value="{{ $brand }}" @selected($make === $brand)>{{ $brand }}</option>
@endforeach
</select></label>
<label>الموديل<input name="model" value="{{ $model }}" placeholder="مثال: نيسان صني أو هيونداي إلنترا"></label>
<label>اسم القطعة<input name="q" value="{{ $query }}" placeholder="مثال: تيل فرامل"></label>
<button class="btn primary">بحث عن قطع</button>
</form>
<div class="results-heading"><b>القطع المتاحة</b><small>{{ ar_num($parts->count()) }} قطعة — أسعار وتوافر محدث من الموردين</small></div>
<div id="partResults" class="cards">
@forelse($parts as $part)
<article class="result">
<div class="car-thumb"><img src="{{ asset('assets/img/car-'.(($part->id % 3) + 1).'.jpg') }}" alt="سيارة مصرية متوافقة مع القطعة" loading="lazy" onerror="this.style.display='none'"></div>
<h3>{{ $part->name }}</h3>
<p>السيارات المتوافقة: {{ $part->compatible_models }}<br>المورد: {{ $part->supplier?->business_name }}<br>الحالة: {{ part_status_label($part->availability) }}</p>
<b>{{ ar_num($part->price) }} جنيه</b><br>
<a class="btn outline" href="{{ route('parts.show', $part) }}">تفاصيل واستفسار ←</a>
</article>
@empty
<p class="panel">لا توجد قطع مطابقة لبحثك.</p>
@endforelse
</div>
</section>
@endsection
