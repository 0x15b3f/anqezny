<?php

namespace App\Http\Controllers;

use App\Models\AssistanceRequest;
use App\Models\Provider;
use Illuminate\Http\Request;

class RescueController extends Controller
{
    public function index(Request $request)
    {
        $last = $request->user()
            ? AssistanceRequest::where('customer_id', $request->user()->id)->latest('id')->first()
            : null;

        return view('rescue', ['last' => $last]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicle' => ['required', 'string', 'max:80'],
            'problem' => ['required', 'string', 'max:120'],
            'details' => ['required', 'string', 'min:10', 'max:1000'],
            'location' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ], [
            'details.min' => 'اكتب وصفًا أوضح للعطل (١٠ أحرف على الأقل).',
        ], [
            'vehicle' => 'السيارة', 'problem' => 'نوع المشكلة', 'details' => 'وصف العطل', 'location' => 'موقع السيارة',
        ]);

        $rescue = AssistanceRequest::create([
            'customer_id' => $request->user()->id,
            'request_number' => AssistanceRequest::nextNumber(),
            'vehicle_type' => $data['vehicle'],
            'issue_description' => $data['problem'].' — '.$data['details'],
            'location_text' => $data['location'],
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'request_status' => 'open',
        ]);

        // إسناد الطلب لأقرب مقدم مساعدة معتمد (الأقل تحميلًا) إن وجد
        $provider = Provider::approved()->where('provider_type', 'rescue')
            ->withCount(['bookings' => fn ($q) => $q->whereIn('booking_status', ['requested', 'accepted', 'in_progress'])])
            ->orderBy('bookings_count')
            ->first();

        if ($provider) {
            $rescue->update(['assigned_provider_id' => $provider->id, 'request_status' => 'assigned']);
        }

        return redirect()->route('my-bookings')
            ->with('status', 'تم تسجيل طلب المساعدة رقم '.$rescue->request_number.' وحالته: '.rescue_status_label($rescue->request_status).'.');
    }
}
