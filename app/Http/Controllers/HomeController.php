<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\Provider;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'providersCount' => Provider::approved()->garage()->count(),
            'partsCount' => Part::listed()->count(),
            'reviewsCount' => Review::approved()->count(),
            'rating' => round((float) Review::approved()->avg('rating'), 1),
        ]);
    }
}
