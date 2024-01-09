<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class TripFrontController extends Controller
{
    public function tripDetail()
    {
        return view('frontend.trip_detail');
    }
}
