<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\LoginRequest;
use App\Models\Client\ClientUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');
        $user = ClientUser::where(['email'=> $credentials['email'], 'agency_id'=>agency('id')])->first();
        if ($user) {
            if ($user->password === null || empty($user->password)) {
                return response()->json([
                    'message' => 'Your account needs a password. Please reset your password.',
                ]);
            }
            if (Hash::check($credentials['password'], $user->password)) {
                Auth::guard('client')->login($user);
                // Get the intended URL from the session
//                $intendedUrl = session()->pull('url.intended', route('client.dashboard'));
                $intendedUrl = route('client.dashboard');
                return response()->json([
                    'message' => 'You have successfully logged in.',
                    'name' => $user->name,
                    'url' => $intendedUrl,
                ]);
            }
        }
        return response()->json([
            'message' => 'These credentials do not match our records.',
        ]);
    }

    public function logout()
    {
        Auth::guard('client')->logout();
        return redirect()->route('client.account');
    }
}
