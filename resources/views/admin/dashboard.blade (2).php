@extends('layouts.app')
@section('title', 'لوحة الإدارة')
@section('page', 'admin')
@section('content')
<section id="admin">
<div class="page-head"><span class="kicker">إدارة المنصة</span><h1>لوحة الإدارة</h1><p>متابعة المستخدمين ومقدمي الخدمات والعمليات والتقارير.</p></div>
<div class="dash-grid five">
<article class="dash"><b>المستخدمون</b><strong>{{ ar_num($stats['users']) }}</strong><small>{{ ar_num($stats['customers']) }} صاحب سيارة</small></article>
<article class="dash"><b>مقدمو الخدمات</b><strong>{{ ar_num($stats['providers']) }}</strong><small>{{ ar_num($stats['pendingProviders']) }} قيد المراجعة</small></article>
<article class="dash"><b>حجوزات اليوم</b><strong>{{ ar_num($stats['bookingsToday']) }}</strong><small>{{ ar_num($stats['bookingsTotal']) }} إجمالي</small></article>
<article class="dash"><b>طلبات الطريق المفتوحة</b><strong>{{ ar_num($stats['rescuesOpen']) }}</strong><small>{{ ar_num($stats['rescuesTotal']) }} إجمالي</small></article>
<article class="dash"><b>شكاوى مفتوحة</b><strong>{{ ar_num($stats['complaintsOpen']) }}</strong><small>{{ ar_num($stats['reviewsPending']) }} تقييم بانتظار النشر</small></article>
</div>
<div class="detail-layout">
<div class="panel">
<h2>مراجعة حسابات مقدمي الخدمات</h2>
@forelse($pendingProviders as $provider)
<div class="row"><span><b>{{ $provider->business_name }}</b><small>{{ $provider->user?->full_name }} — {{ $provider->user?->email }} — {{ provider_type_label($provider->provider_type) }} — {{ $provider->area ?: $provider->governorate }}</small></span>
<span class="row-actions">
<form method="POST" action="{{ route('admin.providers.status', $provider) }}">@csrf<input type="hidden" name="status" value="approved"><button class="btn outline small">اعتماد</button></form>
<form method="POST" action="{{ route('admin.providers.status', $provider) }}">@csrf<input type="hidden" name="status" value="rejected"><button class="btn ghost small">رفض</button></form>
</span></div>
@empty
<p class="empty">لا توجد حسابات بانتظار المراجعة.</p>
@endforelse
<h2 style="margin-top:18px">كل مقدمي الخدمات</h2>
<table class="simple"><thead><tr><th>النشاط</th><th>النوع</th><th>الحالة</th><th>إجراء</th></tr></thead><tbody>
@foreach($providers as $provider)
<tr><td>{{ $provider->business_name }}</td><td>{{ provider_type_label($provider->provider_type) }}</td><td>{{ account_status_label($provider->user?->account_status) }}</td>
<td><form method="POST" action="{{ route('admin.providers.status', $provider) }}">@csrf<input type="hidden" name="status" value="suspended"><button class="btn ghost small">إيقاف</button></form></td></tr>
@endforeach
</tbody></table>
</div>
<div class="panel">
<h2>التقارير</h2>
<div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:14px">
<a class="btn outline small" href="{{ route('admin.export', 'bookings') }}">تصدير الحجوزات</a>
<a class="btn outline small" href="{{ route('admin.export', 'users') }}">تصدير المستخدمين</a>
<a class="btn outline small" href="{{ route('admin.export', 'reviews') }}">تصدير التقييمات</a>
<a class="btn outline small" href="{{ route('admin.export', 'complaints') }}">تصدير الشكاوى</a>
</div>
<h2>متابعة الحجوزات</h2>
@forelse($bookings as $booking)
<div class="row"><span>{{ $booking->provider?->business_name }} — {{ $booking->service?->service_name }} — {{ $booking->customer?->full_name }}</span><span class="status">{{ booking_status_label($booking->booking_status) }}</span></div>
@empty
<p class="empty">لا توجد حجوزات.</p>
@endforelse
<h2 style="margin-top:18px">طلبات المساعدة</h2>
@forelse($rescues as $rescue)
<div class="row"><span>{{ $rescue->request_number }} — {{ $rescue->issue_description }} — {{ $rescue->location_text }}@if(gps_point($rescue->latitude, $rescue->longitude))<span class="gps-line"><span class="coords">{{ gps_point($rescue->latitude, $rescue->longitude) }}</span><a class="map-link" href="{{ osm_url($rescue->latitude, $rescue->longitude) }}" target="_blank" rel="noopener">افتح الموقع على الخريطة ↗</a></span>@endif</span><span class="status">{{ rescue_status_label($rescue->request_status) }}</span></div>
@empty
<p class="empty">لا توجد طلبات مساعدة.</p>
@endforelse
<h2 style="margin-top:18px">مراجعة التقييمات</h2>
@forelse($reviews as $review)
<div class="row"><span>{{ $review->provider_name }} — {{ str_repeat('★', $review->rating) }}<small>{{ $review->comment }} — {{ $review->customer?->full_name }}</small></span>
<span class="row-actions"><span class="status">{{ review_status_label($review->status) }}</span>
<form method="POST" action="{{ route('admin.reviews.status', $review) }}">@csrf<input type="hidden" name="status" value="approved"><button class="btn outline small">نشر</button></form>
<form method="POST" action="{{ route('admin.reviews.status', $review) }}">@csrf<input type="hidden" name="status" value="rejected"><button class="btn ghost small">رفض</button></form>
</span></div>
@empty
<p class="empty">لا توجد تقييمات.</p>
@endforelse
</div>
</div>
<div class="panel" style="margin:0 8% 50px">
<h2>إدارة الشكاوى</h2>
@forelse($complaints as $complaint)
<article class="complaint-card">
<div class="complaint-head"><b>{{ $complaint->complaint_type }} — #{{ $complaint->id }}</b><span class="status">{{ complaint_status_label($complaint->status) }}</span></div>
<p>صاحب الشكوى: {{ $complaint->customer?->full_name }} ({{ $complaint->customer?->email }})</p>
@if($complaint->provider_name)<p>مقدم الخدمة: {{ $complaint->provider_name }}</p>@endif
@if($complaint->reference)<p>رقم الطلب/الحجز: {{ $complaint->reference }}</p>@endif
<p>{{ $complaint->details }}</p>
<small>تاريخ التقديم: {{ ar_datetime($complaint->created_at) }}</small>
<form method="POST" action="{{ route('admin.complaints.update', $complaint) }}" class="form-panel" style="margin-top:8px">@csrf
<label class="reply-label">رد الإدارة<textarea name="admin_reply" placeholder="اكتب ردًا أو توضيحًا لصاحب الشكوى">{{ $complaint->admin_reply }}</textarea></label>
<label>الحالة<select name="status"><option value="new" @selected($complaint->status==='new')>جديدة</option><option value="reviewing" @selected($complaint->status==='reviewing')>قيد المراجعة</option><option value="resolved" @selected($complaint->status==='resolved')>تمت المعالجة</option><option value="rejected" @selected($complaint->status==='rejected')>إغلاق الشكوى</option></select></label>
<button class="btn primary small">حفظ</button>
</form>
</article>
@empty
<p class="empty">لا توجد شكاوى واردة حتى الآن.</p>
@endforelse
</div>
</section>
@endsection
