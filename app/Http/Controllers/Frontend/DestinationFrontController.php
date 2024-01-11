<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Agency;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\TripDestination;
use Illuminate\Support\Facades\Cache;

class DestinationFrontController extends Controller
{
    public function index(Request $request, $domain, $destination_url)
    {
        $domain = $domain;
        $agency = Agency::where('domain', $domain)->first();
        $seo = $agency->user->seo;
        if ($destination_url === $seo->destination) {
            $destinations = TripDestination::where('user_id', $agency->user->id)->whereNull('parent_id')->get();
            return view('frontend.destinations.index', compact('destinations'));
        } else {
            return 404;
        }
    }
    public function show(Request $request, $domain, $destination_url, $destintation_slug)
    {
        $domain = $domain;
        $agency = Agency::where('domain', $domain)->first();
        $seo = $agency->user->seo;
        if ($destination_url === $seo->destination) {
            if (Cache::has($destintation_slug)) {
                $destination = Cache::get($destintation_slug);
                return view('frontend.destinations.show', compact('destination'));
            } elseif ($destination = TripDestination::whereSlug($destintation_slug)->first()) {
                Cache::put($destination->slug, $destination);
                return view('frontend.destinations.show', compact('destination'));
            } else {
                return 404;
            }
        } else {
            return 404;
        }
    }
}
