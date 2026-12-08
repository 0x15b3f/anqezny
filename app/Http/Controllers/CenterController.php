<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Notification;
use App\Models\Provider;
use Illuminate\Http\Request;

class CenterController extends Controller
{
    public function index(Request $request)
    {
        $type = trim((string) $request->query('type'));
        $area = trim((string) $request->query('area'));
        $car = trim((string) $request->query('car'));

        $providers = Provider::approved()->garage()
            ->with(['services', 'reviews'])
            ->when($type !== '', fn ($q) => $q->whereHas('services', fn ($s) => $s->where('service_name', 'like', "%{$type}%")
                ->orWhere('description', 'like', "%{$type}%")))
            ->when($area !== '', fn ($q) => $q->where(fn ($w) => $w->where('area', 'like', "%{$area}%")
                ->orWhere('address', 'like', "%{$area}%")
                ->orWhere('business_name', 'like', "%{$area}%")))
            ->when($car !== '', fn ($q) => $q->where(fn ($w) => $w->where('business_name', 'like', "%{$car}%")
                ->orWhereHas('services', fn ($s) => $s->where('description', 'like', "%{$car}%")))
            )
            ->orderByDesc('id')
            ->get();

        return view('centers.index', compact('providers', 'type', 'area', 'car'));
    }

    public function show(Provider $center)
    {
        abort_unless($center->approval_status === 'approved' && in_array($center->provider_type, ['service_center', 'workshop'], true), 404);

        $center->load(['services', 'reviews.customer']);

        return view('centers.show', ['provider' => $center]);
    }

    public function bookingForm(Provider $center)
    {
        abort_unless($center->approval_status === 'approved', 404);
        $center->load('services');
        $cars = auth()->user()->cars;

        return view('centers.book', ['provider' => $center, 'cars' => $cars]);
    }

    public function storeBooking(Request $request, Provider $center)
    {
        abort_unless($center->approval_status === 'approved', 404);

        $data = $request->validate([
            'car' => ['required', 'string', 'max:120'],
            'service_id' => ['required', 'exists:anqezny_services,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'service_id.exists' => 'اختر خدمة من خدمات هذا المركز.',
            'date.after_or_equal' => 'لا يمكن حجز موعد في تاريخ سابق.',
        ], [
            'car' => 'السيارة', 'service_id' => 'الخدمة المطلوبة', 'date' => 'التاريخ',
            'time' => 'الوقت', 'notes' => 'ملاحظات',
        ]);

        $service = $center->services()->whereKey($data['service_id'])->firstOrFail();
        $scheduled = $data['date'].' '.$data['time'].':00';

        $booking = Booking::create([
            'customer_id' => $request->user()->id,
            'provider_id' => $center->id,
            'service_id' => $service->id,
            'booking_number' => Booking::nextNumber(),
            'scheduled_at' => $scheduled,
            'booking_status' => 'requested',
            'customer_notes' => trim(($data['car'] ?? '').' — '.($data['notes'] ?? ''), ' —'),
            'total_amount' => $service->base_price,
        ]);

        Notification::create([
            'project_id' => 1,
            'user_id' => $center->user_id,
            'title' => 'حجز جديد '.$booking->booking_number,
            'body' => 'طلب حجز خدمة «'.$service->service_name.'» يوم '.ar_date($scheduled).' الساعة '.$data['time'].'.',
        ]);

        return redirect()->route('my-bookings')
            ->with('status', 'تم إرسال طلب الحجز رقم '.$booking->booking_number.' إلى '.$center->business_name.'.');
    }
}
