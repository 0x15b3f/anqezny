<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\PartOrder;
use App\Models\PartSupplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function dashboard(Request $request)
    {
        $supplier = $this->supplier($request);

        return view('supplier.dashboard', [
            'supplier' => $supplier,
            'approved' => $supplier && $supplier->approval_status === 'approved',
            'parts' => $supplier ? $supplier->parts()->orderBy('name')->get() : collect(),
            'orders' => $supplier
                ? PartOrder::with(['customer', 'part'])->whereHas('part', fn ($q) => $q->where('supplier_id', $supplier->id))->latest('id')->take(50)->get()
                : collect(),
        ]);
    }

    public function storePart(Request $request)
    {
        $supplier = $this->supplier($request);
        abort_unless($supplier, 403, 'لا يوجد ملف مورد مرتبط بحسابك.');

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:160'],
            'compatible_models' => ['required', 'string', 'min:3', 'max:255'],
            'car_make' => ['nullable', 'string', 'max:60'],
            'price' => ['required', 'numeric', 'min:1', 'max:1000000'],
            'availability' => ['required', 'in:available,limited,on_order,out_of_stock'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [], [
            'name' => 'اسم القطعة', 'compatible_models' => 'السيارات المتوافقة',
            'price' => 'السعر', 'availability' => 'حالة التوافر',
        ]);

        $supplier->parts()->create($data + ['active' => true]);

        return back()->with('status', 'تمت إضافة القطعة «'.$data['name'].'» إلى المعروضات.');
    }

    public function partAvailability(Request $request, Part $part)
    {
        $supplier = $this->supplier($request);
        abort_unless($supplier && $part->supplier_id === $supplier->id, 403);

        $data = $request->validate(['availability' => ['required', 'in:available,limited,on_order,out_of_stock']]);
        $part->update(['availability' => $data['availability']]);

        return back()->with('status', 'تم تحديث توافر «'.$part->name.'» إلى '.part_status_label($data['availability']).'.');
    }

    public function orderStatus(Request $request, PartOrder $order)
    {
        $supplier = $this->supplier($request);
        abort_unless($supplier && $order->part->supplier_id === $supplier->id, 403);

        $data = $request->validate(['status' => ['required', 'in:confirmed,unavailable,completed,cancelled']]);
        $order->update(['order_status' => $data['status']]);

        return back()->with('status', 'تم تحديث حالة الطلب إلى '.order_status_label($data['status']).'.');
    }

    private function supplier(Request $request): ?PartSupplier
    {
        $user = $request->user();

        return PartSupplier::where('user_id', $user->id)->first()
            ?? ($user->provider?->provider_type === 'spare_parts'
                ? PartSupplier::firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'business_name' => $user->provider->business_name,
                        'area' => $user->provider->area,
                        'phone' => $user->provider->phone,
                        'approval_status' => $user->provider->approval_status,
                    ]
                )
                : null);
    }
}
