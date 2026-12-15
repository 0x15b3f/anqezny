@extends('layouts.app')
@section('title', 'لوحة مقدم الخدمة')
@section('page', 'provider')
@section('content')
<section id="provider">
<div class="page-head"><span class="kicker">بوابة مقدم الخدمة</span><h1>{{ $provider->business_name }}</h1><p>{{ provider_type_label($provider->provider_type) }} — {{ $provider->area ?: $provider->governorate }} — {{ account_status_label($provider->user->account_status) }}</p></div>
@unless($approved)
<div class="panel" style="margin:0 8% 25px"><h2>الحساب قيد مراجعة الإدارة</h2><p>ستظهر الطلبات والخدمات بعد اعتماد الحساب. يمكنك تحديث بياناتك من صفحة <a href="{{ route('profile.edit') }}">الملف الشخصي</a>.</p></div>
@endunless
<div class="dash-grid">
<article class="dash"><b>{{ $isRescue ? 'طلبات مساعدة جديدة' : 'طلبات جديدة' }}</b><strong>{{ ar_num($stats['new']) }}</strong><small>تحتاج إلى مراجعة</small></article>
<article class="dash"><b>قيد التنفيذ</b><strong>{{ ar_num($stats['active']) }}</strong><small>مقبولة أو جارية</small></article>
<article class="dash"><b>مكتملة</b><strong>{{ ar_num($stats['done']) }}</strong><small>تم تنفيذها</small></article>
<article class="dash"><b>التقييم</b><strong>{{ $stats['rating'] ? ar_num($stats['rating'], 1) : '—' }}</strong><small>{{ ar_num($stats['reviews']) }} تقييم منشور</small></article>
</div>
<div class="detail-layout">
<div class="panel">
<h2>{{ $isRescue ? 'طلبات المساعدة الواردة' : 'طلبات العملاء' }}</h2>
@if(! $approved)
<p class="empty">تظهر الطلبات بعد اعتماد الحساب.</p>
@elseif($isRescue)
@forelse($rescues as $rescue)
<div class="row"><span><b>{{ $rescue->request_number }}</b> — {{ $rescue->issue_description }}<small>{{ $rescue->vehicle_type }} — {{ $rescue->location_text }} — {{ $rescue->customer?->full_name }}</small>@if(gps_point($rescue->latitude, $rescue->longitude))<span class="gps-line"><span class="coords">{{ gps_point($rescue->latitude, $rescue->longitude) }}</span><a class="map-link" href="{{ osm_url($rescue->latitude, $rescue->longitude) }}" target="_blank" rel="noopener">افتح الموقع على الخريطة ↗</a></span>@endif</span>
<span class="row-actions"><span class="status">{{ rescue_status_label($rescue->request_status) }}</span>
<form method="POST" action="{{ route('provider.rescues.status', $rescue) }}">@csrf<input type="hidden" name="status" value="accepted"><button class="btn outline small">قبول</button></form>
<form method="POST" action="{{ route('provider.rescues.status', $rescue) }}">@csrf<input type="hidden" name="status" value="on_the_way"><button class="btn outline small">في الطريق</button></form>
<form method="POST" action="{{ route('provider.rescues.status', $rescue) }}">@csrf<input type="hidden" name="status" value="completed"><button class="btn primary small">تم التنفيذ</button></form>
</span></div>
@empty
<p class="empty">لا توجد طلبات مساعدة واردة.</p>
@endforelse
@else
@forelse($bookings as $booking)
<div class="row"><span><b>{{ $booking->booking_number }}</b> — {{ $booking->service?->service_name }} — {{ $booking->customer?->full_name }}<small>{{ $booking->customer_notes }} — {{ ar_datetime($booking->scheduled_at) }}</small></span>
<span class="row-actions"><span class="status">{{ booking_status_label($booking->booking_status) }}</span>
<form method="POST" action="{{ route('provider.bookings.status', $booking) }}">@csrf<input type="hidden" name="status" value="accepted"><button class="btn outline small">قبول</button></form>
<form method="POST" action="{{ route('provider.bookings.status', $booking) }}">@csrf<input type="hidden" name="status" value="completed"><button class="btn primary small">تم التنفيذ</button></form>
<form method="POST" action="{{ route('provider.bookings.status', $booking) }}">@csrf<input type="hidden" name="status" value="rejected"><button class="btn ghost small">رفض</button></form>
</span></div>
@empty
<p class="empty">لا توجد حجوزات واردة حتى الآن.</p>
@endforelse
@endif
</div>
<div class="panel">
<h2>إدارة الخدمات</h2>
@unless($isRescue)
<form id="serviceForm" class="form-panel" method="POST" action="{{ route('provider.services.store') }}">@csrf
<label>اسم الخدمة<input name="service_name" required placeholder="مثال: صيانة دورية"></label>
@error('service_name')<small class="field-error">{{ $message }}</small>@enderror
<label>السعر التقريبي<input type="number" name="base_price" min="0" step="0.01" required></label>
@error('base_price')<small class="field-error">{{ $message }}</small>@enderror
<label>وصف مختصر (اختياري)<input name="description" placeholder="ما تشمله الخدمة"></label>
<button class="btn primary">إضافة خدمة</button>
</form>
<div id="providerServices">
@forelse($services as $service)
<div class="row"><span>{{ $service->service_name }}<small>{{ $service->description }}</small></span><b>{{ ar_num($service->base_price) }} جنيه</b></div>
@empty
<p class="empty">لم تتم إضافة خدمات بعد.</p>
@endforelse
</div>
@endunless
@if($isRescue)
<p class="muted">حساب مساعدة على الطريق لا يعرض خدمات بأسعار؛ تُسند الطلبات حسب تفرغ مقدم الخدمة.</p>
@endif
</div>
</div>
</section>
@endsection
