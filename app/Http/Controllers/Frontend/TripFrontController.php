<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class TripFrontController extends Controller
{
    public function tripDetail(Request $request, $domain, $trip_url, $slug)
    {
        Log::info($domain);
        Log::info($trip_url);
        Log::info($slug);
        $domain = $request->route('account');
        $agency = Agency::where('domain', $domain)->first();
        $seo = $agency->user->seo;
        if ($trip_url === $seo->trip) {
            if (Cache::has($slug)) {
                $trip = Cache::get($slug);
                return view('frontend.trip_detail', compact('trip'));
            } elseif ($trip = Trip::whereSlug($slug)->first()) {
                Cache::put($trip->slug, $trip);
                return view('frontend.trip_detail', compact('trip'));
            } else {
                return 404;
            }
        } else {
            return 404;
        }

        return view('frontend.trip_detail');
    }
}
