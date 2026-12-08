<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile', [
            'user' => $request->user(),
            'cars' => $request->user()->cars,
            'provider' => $request->user()->provider,
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'full_name' => ['required', 'string', 'min:3', 'max:120', 'regex:/^[\p{Arabic}\s]+$/u'],
            'phone' => ['required', 'regex:/^01[0125][0-9]{8}$/'],
        ], [
            'full_name.regex' => 'اكتب الاسم بالحروف العربية.',
            'phone.regex' => 'أدخل رقمًا مصريًا صحيحًا (11 رقمًا يبدأ بـ 010/011/012/015).',
        ], ['full_name' => 'الاسم', 'phone' => 'رقم الهاتف']);

        $user->update($data);

        return back()->with('status', 'تم حفظ بيانات الحساب.');
    }

    public function storeCar(Request $request)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'min:3', 'max:120'],
        ], [], ['label' => 'اسم السيارة']);

        $request->user()->cars()->create([
            'label' => $data['label'],
            'make' => explode(' ', trim($data['label']))[0] ?? null,
        ]);

        return back()->with('status', 'تمت إضافة السيارة إلى ملفك.');
    }
}
