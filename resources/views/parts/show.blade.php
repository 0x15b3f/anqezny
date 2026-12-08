@extends('layouts.app')
@section('title', $part->name)
@section('page', 'part-detail')
@section('content')
<section id="part-detail">
<div class="page-head"><span class="kicker">تفاصيل القطعة</span><h1>{{ $part->name }}</h1></div>
<div class="detail-layout">
<div class="panel">
<div class="part-art">⚙️</div>
<h2>{{ $part->name }}</h2>
<p>متوافقة مع: {{ $part->compatible_models }} — {{ part_status_label($part->availability) }}{{ $part->description ? ' — '.$part->description : '' }}</p>
<h2>{{ ar_num($part->price) }} جنيه</h2>
@auth
@if(auth()->user()->isCustomer())
<form method="POST" action="{{ route('parts.inquire', $part) }}" class="form-panel" style="max-width:320px">
@csrf
<label>الكمية<input type="number" name="quantity" value="1" min="1" max="99" required></label>
<label>ملاحظات (اختياري)<textarea name="notes" placeholder="أي تفاصيل عن سيارتك أو الاستفسار"></textarea></label>
<button class="btn primary">إرسال استفسار للمورد</button>
</form>
@else
<p class="muted">الاستفسار متاح لحسابات أصحاب السيارات.</p>
@endif
@else
<a class="btn primary" href="{{ route('login') }}">سجّل الدخول لإرسال استفسار</a>
@endauth
</div>
<aside class="panel"><h3>بيانات المورد</h3><p>{{ $part->supplier?->business_name }} — {{ $part->supplier?->phone ?: 'بدون هاتف مسجل' }}</p><p class="muted">التوافر والسعر يخضعان لتأكيد المورد.</p></aside>
</div>
</section>
@endsection
