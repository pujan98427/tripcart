<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $domain = $request->route('account');
        // the code to check if the domain exist or not if exist redirect to site else redirect to our main site
        // if ($domain) {
        //
        // }
        return view('organization.home', compact('domain'));
    }
}
