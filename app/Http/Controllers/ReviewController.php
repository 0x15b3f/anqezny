<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        return view('reviews', [
            'reviews' => Review::approved()->with('customer')->latest('id')->take(20)->get(),
            'providers' => Provider::approved()->garage()->orderBy('business_name')->get(),
            'average' => round((float) Review::approved()->avg('rating'), 1),
            'count' => Review::approved()->count(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'provider_id' => ['required', 'exists:anqezny_providers,id'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'min:5', 'max:600'],
        ], [
            'comment.min' => 'اكتب تعليقًا أوضح (٥ أحرف على الأقل).',
        ], ['provider_id' => 'مقدم الخدمة', 'rating' => 'التقييم', 'comment' => 'التعليق']);

        $provider = Provider::findOrFail($data['provider_id']);

        Review::create([
            'customer_id' => $request->user()->id,
            'provider_id' => $provider->id,
            'provider_name' => $provider->business_name,
            'rating' => $data['rating'],
            'comment' => $data['comment'],
            'status' => 'pending',
        ]);

        return back()->with('status', 'تم إرسال تقييمك، وسيظهر بعد مراجعة الإدارة.');
    }
}
