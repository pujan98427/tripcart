<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $domain = $request->route('account');
        // the code to check if the domain exist or not if exist redirect to site else redirect to our main site
        if ($subdomain = Agency::with('defaultOfManyMenu')->whereDomain($domain)->first()) {
            $navigations = $subdomain->navigationMenuProvider();
            return view('organization.home', compact('domain', 'navigations'));
        } else {
            return Redirect::to(env('APP_URL'));
        }
    }
}
