<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        return view('complaints', [
            'complaints' => $request->user()->complaints()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'complaint_type' => ['required', 'string', 'max:120'],
            'provider_name' => ['nullable', 'string', 'max:180'],
            'reference' => ['nullable', 'string', 'max:60'],
            'details' => ['required', 'string', 'min:15', 'max:1200'],
        ], [
            'details.min' => 'اكتب تفاصيل كافية عن المشكلة (١٥ حرفًا على الأقل).',
        ], [
            'complaint_type' => 'نوع الشكوى', 'provider_name' => 'مقدم الخدمة',
            'reference' => 'رقم الطلب', 'details' => 'تفاصيل الشكوى',
        ]);

        Complaint::create([
            'customer_id' => $request->user()->id,
            'complaint_type' => $data['complaint_type'],
            'provider_name' => $data['provider_name'] ?? null,
            'reference' => $data['reference'] ?? null,
            'details' => $data['details'],
            'status' => 'new',
        ]);

        return back()->with('status', 'تم تسجيل الشكوى. يمكنك متابعة حالتها ورد الإدارة من هذه الصفحة.');
    }
}
