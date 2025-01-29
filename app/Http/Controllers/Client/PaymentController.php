<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function pay(Request $request)
    {
        dd($request->all());
        $navigations = agency()->navigationMenuProvider();
        return view('client.pages.dashboard', compact('navigations'));
    }
}
