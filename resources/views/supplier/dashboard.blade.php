@extends('layouts.app')
@section('title', 'بوابة المورد')
@section('page', 'supplier')
@section('content')
<section id="supplier">
<div class="page-head"><span class="kicker">بوابة المورد</span><h1>إدارة قطع الغيار</h1><p>{{ $supplier?->business_name ?: 'لا يوجد ملف مورد' }} — إضافة المنتجات وتحديث الأسعار والتوافر ومراجعة الطلبات.</p></div>
@unless($approved)
<div class="panel" style="margin:0 8% 25px"><h2>الحساب قيد مراجعة الإدارة</h2><p>تظهر المنتجات للعملاء بعد اعتماد الحساب.</p></div>
@endunless
<div class="detail-layout">
<form class="panel form-panel" id="productForm" method="POST" action="{{ route('supplier.parts.store') }}">@csrf
<h2>إضافة قطعة غيار</h2>
<label>اسم القطعة<input id="newPart" name="name" required></label>
@error('name')<small class="field-error">{{ $message }}</small>@enderror
<label>السيارات المتوافقة<input id="newPartCars" name="compatible_models" required placeholder="مثال: شيفروليه أوبترا 2019"></label>
@error('compatible_models')<small class="field-error">{{ $message }}</small>@enderror
<label>الماركة (اختياري)<input name="car_make" placeholder="هيونداي، كيا، نيسان..."></label>
<label>السعر<input type="number" id="newPrice" name="price" required min="1" step="0.01"></label>
@error('price')<small class="field-error">{{ $message }}</small>@enderror
<label>حالة التوافر<select name="availability" required><option value="available">متوفر</option><option value="limited">كمية محدودة</option><option value="on_order">حسب الطلب</option><option value="out_of_stock">غير متوفر</option></select></label>
<button class="btn primary">إضافة المنتج</button>
</form>
<div class="panel"><h2>المنتجات المعروضة</h2>
<div id="supplierProducts">
@forelse($parts as $part)
<div class="row"><span><b>{{ $part->name }}</b><small>{{ $part->compatible_models }} — {{ ar_num($part->price) }} جنيه — {{ part_status_label($part->availability) }}</small></span>
<span class="row-actions">
<form method="POST" action="{{ route('supplier.parts.availability', $part) }}">@csrf<input type="hidden" name="availability" value="available"><button class="btn outline small">متوفر</button></form>
<form method="POST" action="{{ route('supplier.parts.availability', $part) }}">@csrf<input type="hidden" name="availability" value="out_of_stock"><button class="btn ghost small">غير متوفر</button></form>
</span></div>
@empty
<p class="empty">لم تتم إضافة منتجات بعد.</p>
@endforelse
</div>
<h3 style="margin-top:18px">طلبات العملاء</h3>
@forelse($orders as $order)
<div class="row"><span>{{ $order->part?->name }} — {{ $order->customer?->full_name }} — الكمية {{ ar_num($order->quantity) }}<small>{{ ar_datetime($order->created_at) }}</small></span>
<span class="row-actions"><span class="status">{{ order_status_label($order->order_status) }}</span>
<form method="POST" action="{{ route('supplier.orders.status', $order) }}">@csrf<input type="hidden" name="status" value="confirmed"><button class="btn outline small">تأكيد التوافر</button></form>
<form method="POST" action="{{ route('supplier.orders.status', $order) }}">@csrf<input type="hidden" name="status" value="unavailable"><button class="btn ghost small">غير متوفر</button></form>
</span></div>
@empty
<p class="empty">لا توجد طلبات واردة.</p>
@endforelse
</div>
</div>
</section>
@endsection
