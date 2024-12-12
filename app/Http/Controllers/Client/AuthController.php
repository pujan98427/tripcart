<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::guard('client')->attempt($credentials)) {
            $user = Auth::guard('client')->user();
            return response()->json([
                'message' => 'You have successfully logged in.',
                'name' => $user->name,
                'url'=>route('client.dashboard')
            ]);
        } else {
            return response()->json([
                'message' => 'These credentials do not match our records.'
            ]);
        }
    }


    public function logout()
    {
        Auth::guard('client')->logout();
        return redirect()->route('client.login');
    }
}
