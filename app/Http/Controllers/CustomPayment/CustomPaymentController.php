<?php

namespace App\Http\Controllers\CustomPayment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomPaymentController extends Controller
{
    public function payment($paymentFlag)
    {
        return view('frontend.custom-payments', compact(['paymentFlag']));
    }
}
