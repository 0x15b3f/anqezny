@extends('layouts.app')
@section('title', 'حجوزاتي وطلباتي')
@section('page', 'my-bookings')
@section('content')
<section id="my-bookings">
<div class="page-head"><span class="kicker">حسابي</span><h1>حجوزاتي وطلباتي</h1><p>متابعة حالة حجوزات الصيانة والطلبات.</p></div>
<div class="tabs">
<button class="{{ $tab === 'bookings' ? 'active' : '' }}" data-tab="myBookings" type="button">الحجوزات</button>
<button class="{{ $tab === 'orders' ? 'active' : '' }}" data-tab="myOrders" type="button">طلبات قطع الغيار</button>
<button class="{{ $tab === 'rescues' ? 'active' : '' }}" data-tab="myRescues" type="button">طلبات الإنقاذ</button>
</div>
<div id="myBookings" class="panel tab-content {{ $tab === 'bookings' ? '' : 'hidden' }}">
@forelse($bookings as $booking)
<div class="row"><span><b>{{ $booking->booking_number }}</b> — {{ $booking->service?->service_name }} لدى {{ $booking->provider?->business_name }}<small>{{ $booking->customer_notes }} — {{ ar_datetime($booking->scheduled_at) }}</small></span><span class="status">{{ booking_status_label($booking->booking_status) }}</span></div>
@empty
<p class="empty">لا توجد حجوزات مسجلة حاليًا. <a href="{{ route('centers') }}">ابحث عن مركز صيانة</a>.</p>
@endforelse
</div>
<div id="myOrders" class="panel tab-content {{ $tab === 'orders' ? '' : 'hidden' }}">
@forelse($orders as $order)
<div class="row"><span><b>{{ $order->part?->name }}</b> — الكمية {{ ar_num($order->quantity) }} — {{ $order->part?->supplier?->business_name }}<small>{{ ar_num($order->part?->price) }} جنيه للقطعة — {{ ar_datetime($order->created_at) }}</small></span><span class="status">{{ order_status_label($order->order_status) }}</span></div>
@empty
<p class="empty">لا توجد طلبات قطع غيار مسجلة. <a href="{{ route('parts') }}">ابحث عن قطعة</a>.</p>
@endforelse
</div>
<div id="myRescues" class="panel tab-content {{ $tab === 'rescues' ? '' : 'hidden' }}">
@forelse($rescues as $rescue)
<div class="row"><span><b>{{ $rescue->request_number }}</b> — {{ $rescue->issue_description }}<small>{{ $rescue->location_text }} — {{ ar_datetime($rescue->created_at) }}{{ $rescue->provider ? ' — '.$rescue->provider->business_name : '' }}</small>@if(gps_point($rescue->latitude, $rescue->longitude))<span class="gps-line"><span class="coords">{{ gps_point($rescue->latitude, $rescue->longitude) }}</span><a class="map-link" href="{{ osm_url($rescue->latitude, $rescue->longitude) }}" target="_blank" rel="noopener">موقعي على الخريطة ↗</a></span>@endif</span><span class="status">{{ rescue_status_label($rescue->request_status) }}</span></div>
@empty
<p class="empty">لا توجد طلبات مساعدة مسجلة. <a href="{{ route('rescue') }}">اطلب مساعدة على الطريق</a>.</p>
@endforelse
</div>
</section>
@endsection
