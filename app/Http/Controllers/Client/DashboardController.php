<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the client account view.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $navigations = agency()->navigationMenuProvider();
        return view('client.pages.dashboard', compact('navigations'));
    }
}
