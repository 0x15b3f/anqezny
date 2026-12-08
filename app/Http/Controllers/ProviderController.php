<?php

namespace App\Http\Controllers;

use App\Models\AssistanceRequest;
use App\Models\Booking;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    public function dashboard(Request $request)
    {
        $provider = $request->user()->provider;
        abort_unless($provider, 403, 'لا يوجد ملف مقدم خدمة مرتبط بحسابك.');

        $isRescue = $provider->provider_type === 'rescue';

        $bookings = $isRescue ? collect() : $provider->bookings()->with(['customer', 'service'])->take(50)->get();

        $rescues = $isRescue
            ? AssistanceRequest::with('customer')
                ->where(fn ($q) => $q->where('assigned_provider_id', $provider->id)->orWhereNull('assigned_provider_id'))
                ->whereNotIn('request_status', ['completed', 'cancelled'])
                ->latest('id')->take(50)->get()
            : collect();

        $services = $provider->allServices()->get();

        return view('provider.dashboard', [
            'provider' => $provider,
            'approved' => $provider->approval_status === 'approved',
            'isRescue' => $isRescue,
            'bookings' => $bookings,
            'rescues' => $rescues,
            'services' => $services,
            'stats' => [
                'new' => $isRescue
                    ? $rescues->whereIn('request_status', ['open', 'assigned'])->count()
                    : $bookings->where('booking_status', 'requested')->count(),
                'active' => $isRescue
                    ? $rescues->whereIn('request_status', ['accepted', 'on_the_way', 'arrived', 'in_progress'])->count()
                    : $bookings->whereIn('booking_status', ['accepted', 'confirmed', 'in_progress'])->count(),
                'done' => $isRescue
                    ? AssistanceRequest::where('assigned_provider_id', $provider->id)->where('request_status', 'completed')->count()
                    : $provider->bookings()->where('booking_status', 'completed')->count(),
                'rating' => $provider->averageRating(),
                'reviews' => $provider->reviews()->count(),
            ],
        ]);
    }

    public function storeService(Request $request)
    {
        $provider = $request->user()->provider;
        abort_unless($provider, 403);

        $data = $request->validate([
            'service_name' => ['required', 'string', 'min:3', 'max:160'],
            'base_price' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [], ['service_name' => 'اسم الخدمة', 'base_price' => 'السعر', 'description' => 'الوصف']);

        $provider->allServices()->create($data + ['active' => true]);

        return back()->with('status', 'تمت إضافة الخدمة «'.$data['service_name'].'».');
    }

    public function bookingStatus(Request $request, Booking $booking)
    {
        $provider = $request->user()->provider;
        abort_unless($provider && $booking->provider_id === $provider->id, 403);

        $data = $request->validate([
            'status' => ['required', 'in:accepted,confirmed,in_progress,completed,rejected,cancelled'],
        ]);

        $booking->update(['booking_status' => $data['status']]);

        return back()->with('status', 'تم تحديث حالة الحجز '.$booking->booking_number.' إلى «'.booking_status_label($data['status']).'».');
    }

    public function rescueStatus(Request $request, AssistanceRequest $rescue)
    {
        $provider = $request->user()->provider;
        abort_unless($provider && $provider->provider_type === 'rescue', 403);
        abort_unless($rescue->assigned_provider_id === null || $rescue->assigned_provider_id === $provider->id, 403);

        $data = $request->validate([
            'status' => ['required', 'in:accepted,on_the_way,arrived,in_progress,completed,cancelled'],
        ]);

        $updates = ['request_status' => $data['status']];
        if ($rescue->assigned_provider_id === null) {
            $updates['assigned_provider_id'] = $provider->id;
            $updates['request_status'] = 'accepted';
            $updates['accepted_at'] = now();
        }
        if ($data['status'] === 'completed') {
            $updates['completed_at'] = now();
        }

        $rescue->update($updates);

        return back()->with('status', 'تم تحديث حالة طلب المساعدة '.$rescue->request_number.'.');
    }
}
