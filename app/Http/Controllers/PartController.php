<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Part;
use App\Models\PartOrder;
use Illuminate\Http\Request;

class PartController extends Controller
{
    public function index(Request $request)
    {
        $make = trim((string) $request->query('make'));
        $model = trim((string) $request->query('model'));
        $query = trim((string) $request->query('q'));

        $parts = Part::listed()->with('supplier')
            ->when($make !== '', fn ($q) => $q->where(fn ($w) => $w->where('car_make', 'like', "%{$make}%")
                ->orWhere('compatible_models', 'like', "%{$make}%")))
            ->when($model !== '', fn ($q) => $q->where('compatible_models', 'like', "%{$model}%"))
            ->when($query !== '', fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', "%{$query}%")
                ->orWhere('compatible_models', 'like', "%{$query}%")
                ->orWhereHas('supplier', fn ($s) => $s->where('business_name', 'like', "%{$query}%"))))
            ->orderBy('name')
            ->get();

        return view('parts.index', compact('parts', 'make', 'model', 'query'));
    }

    public function show(Part $part)
    {
        abort_unless($part->active, 404);
        $part->load('supplier');

        return view('parts.show', compact('part'));
    }

    public function inquire(Request $request, Part $part)
    {
        abort_unless($part->active, 404);

        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [], ['quantity' => 'الكمية', 'notes' => 'ملاحظات']);

        $order = PartOrder::create([
            'customer_id' => $request->user()->id,
            'part_id' => $part->id,
            'quantity' => $data['quantity'] ?? 1,
            'order_status' => 'requested',
            'notes' => $data['notes'] ?? null,
        ]);

        if ($part->supplier?->user_id) {
            Notification::create([
                'project_id' => 1,
                'user_id' => $part->supplier->user_id,
                'title' => 'استفسار عن قطعة: '.$part->name,
                'body' => 'طلب جديد بكمية '.ar_num($order->quantity).' من '.$request->user()->full_name.'.',
            ]);
        }

        return redirect()->route('my-bookings')
            ->with('status', 'تم إرسال الاستفسار إلى '.$part->supplier->business_name.'. سيصلك تأكيد التوافر.');
    }
}
