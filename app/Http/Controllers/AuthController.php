<?php

namespace App\Http\Controllers;

use App\Response\ApiResponse;
use App\Http\Requests\PasswordUpdateRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function authUser(Request $request): array
    {
        $user = $request->user();

        return [
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'email' => $user->email,
            'email_verified_at' => $user->email_verified_at
        ];
    }

    public function changePassword(PasswordUpdateRequest $request): JsonResponse
    {
        $user = User::where('id', auth()->id())->first();

        if (!$user) {
            return ApiResponse::error([], 'The user with the email address not found');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return ApiResponse::noContent();
    }
}
