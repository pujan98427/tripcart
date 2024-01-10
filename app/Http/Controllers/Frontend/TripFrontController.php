<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use Illuminate\Support\Facades\Cache;

class TripFrontController extends Controller
{
    public function tripDetail($slug)
    {
        // if (Cache::has($slug)) {
        //     $trip = Cache::get($slug);
        //     return view('frontend.trip_detail', compact('trip'));
        // } elseif ($trip = Trip::whereSlug($slug)->first()) {
        //     Cache::put($trip->slug, $trip);
        //     return view('frontend.trip_detail', compact('trip'));
        // } else {
        //     return 404;
        // }
        return view('frontend.trip_detail');
    }
}
