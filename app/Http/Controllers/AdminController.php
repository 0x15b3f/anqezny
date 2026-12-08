<?php

namespace App\Http\Controllers;

use App\Models\AssistanceRequest;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\Part;
use App\Models\PartOrder;
use App\Models\PartSupplier;
use App\Models\Provider;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'stats' => [
                'users' => User::count(),
                'customers' => User::whereHas('roles', fn ($q) => $q->where('role_code', 'customer'))->count(),
                'providers' => Provider::count(),
                'pendingProviders' => Provider::where('approval_status', 'pending')->count(),
                'bookingsToday' => Booking::whereDate('created_at', today())->count(),
                'bookingsTotal' => Booking::count(),
                'rescuesOpen' => AssistanceRequest::whereNotIn('request_status', ['completed', 'cancelled'])->count(),
                'rescuesTotal' => AssistanceRequest::count(),
                'complaintsOpen' => Complaint::whereNotIn('status', ['resolved', 'rejected'])->count(),
                'reviewsPending' => Review::where('status', 'pending')->count(),
                'parts' => Part::count(),
                'orders' => PartOrder::count(),
            ],
            'pendingProviders' => Provider::with('user')->where('approval_status', 'pending')->latest('id')->get(),
            'providers' => Provider::with('user')->orderBy('business_name')->get(),
            'bookings' => Booking::with(['customer', 'provider', 'service'])->latest('id')->take(20)->get(),
            'rescues' => AssistanceRequest::with(['customer', 'provider'])->latest('id')->take(20)->get(),
            'complaints' => Complaint::with('customer')->latest('id')->get(),
            'reviews' => Review::with(['customer', 'provider'])->latest('id')->take(30)->get(),
            'users' => User::with('roles')->orderBy('full_name')->take(100)->get(),
        ]);
    }

    public function providerStatus(Request $request, Provider $provider)
    {
        $data = $request->validate(['status' => ['required', 'in:approved,rejected,suspended,pending']]);
        $provider->update(['approval_status' => $data['status']]);

        $userStatus = match ($data['status']) {
            'approved' => 'active',
            'rejected' => 'rejected',
            'suspended' => 'suspended',
            default => 'pending',
        };

        $provider->user?->update(['account_status' => $userStatus]);
        DB::table('project_memberships')->where('user_id', $provider->user_id)->update([
            'membership_status' => $userStatus === 'active' ? 'active' : ($userStatus === 'pending' ? 'pending' : $userStatus),
            'approved_by' => $userStatus === 'active' ? auth()->id() : null,
            'approved_at' => $userStatus === 'active' ? now() : null,
        ]);

        if ($provider->provider_type === 'spare_parts') {
            PartSupplier::where('user_id', $provider->user_id)->update(['approval_status' => $data['status']]);
        }

        return back()->with('status', 'تم تحديث حالة '.$provider->business_name.' إلى '.account_status_label($userStatus).'.');
    }

    public function complaintUpdate(Request $request, Complaint $complaint)
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,reviewing,resolved,rejected'],
            'admin_reply' => ['nullable', 'string', 'max:1200'],
        ]);

        $complaint->update([
            'status' => $data['status'],
            'admin_reply' => $data['admin_reply'] ?? $complaint->admin_reply,
            'updated_at' => now(),
        ]);

        return back()->with('status', 'تم تحديث الشكوى رقم '.$complaint->id.' إلى «'.complaint_status_label($data['status']).'».');
    }

    public function reviewStatus(Request $request, Review $review)
    {
        $data = $request->validate(['status' => ['required', 'in:approved,rejected,pending']]);
        $review->update(['status' => $data['status']]);

        return back()->with('status', 'تم تحديث حالة التقييم إلى '.review_status_label($data['status']).'.');
    }

    public function userStatus(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id, 403, 'لا يمكنك تغيير حالة حسابك.');

        $data = $request->validate(['status' => ['required', 'in:active,pending,suspended,rejected']]);
        $user->update(['account_status' => $data['status']]);

        return back()->with('status', 'تم تحديث حالة حساب '.$user->full_name.' إلى '.account_status_label($data['status']).'.');
    }

    public function export(string $type)
    {
        $datasets = [
            'bookings' => ['الحجوزات', Booking::with(['customer', 'provider', 'service'])->get()->map(fn ($b) => [
                'رقم الحجز' => $b->booking_number, 'العميل' => $b->customer?->full_name, 'مقدم الخدمة' => $b->provider?->business_name,
                'الخدمة' => $b->service?->service_name, 'الموعد' => $b->scheduled_at?->format('Y-m-d H:i'),
                'الحالة' => booking_status_label($b->booking_status), 'الإجمالي' => $b->total_amount,
            ])],
            'users' => ['المستخدمون', User::with('roles')->get()->map(fn ($u) => [
                'الاسم' => $u->full_name, 'البريد' => $u->email, 'الهاتف' => $u->phone,
                'الدور' => role_label($u->roleCodes()[0] ?? null), 'الحالة' => account_status_label($u->account_status),
            ])],
            'reviews' => ['التقييمات', Review::with('customer')->get()->map(fn ($r) => [
                'مقدم الخدمة' => $r->provider_name, 'العميل' => $r->customer?->full_name,
                'التقييم' => $r->rating, 'التعليق' => $r->comment, 'الحالة' => review_status_label($r->status),
            ])],
            'complaints' => ['الشكاوى', Complaint::with('customer')->get()->map(fn ($c) => [
                'رقم الشكوى' => $c->id, 'النوع' => $c->complaint_type, 'العميل' => $c->customer?->full_name,
                'الحالة' => complaint_status_label($c->status), 'التفاصيل' => $c->details,
            ])],
        ];

        abort_unless(isset($datasets[$type]), 404);
        [$label, $rows] = $datasets[$type];

        $filename = 'anqezny-'.$type.'-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            if ($rows->isNotEmpty()) {
                fputcsv($out, array_keys($rows->first()));
                foreach ($rows as $row) {
                    fputcsv($out, array_values($row));
                }
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
