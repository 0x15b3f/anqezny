<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MyRequestsController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('my-bookings', [
            'bookings' => $user->bookings()->with(['provider', 'service'])->get(),
            'orders' => $user->partOrders()->with('part.supplier')->get(),
            'rescues' => $user->assistanceRequests()->with('provider')->get(),
            'tab' => $request->query('tab', 'bookings'),
        ]);
    }
}
