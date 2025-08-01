<?php

namespace App\Http\Controllers\API\Integrations\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        return response()->json(['message' => 'Hello, world!']);
    }

    public function show($id)
    {
        return response()->json(['message' => 'Hello, world!']);
    }
}
