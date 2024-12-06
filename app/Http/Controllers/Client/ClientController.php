<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function clientAccount(){
        dd('clientAccount');
        $this->login();
    }

    public function login(){
        return view();
    }
}
