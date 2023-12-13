<?php

namespace App\Http\Controllers;

use App\Response\ApiResponse;
use App\Http\Requests\PasswordUpdateRequest;
use App\Http\Resources\InitialUserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function authUser(Request $request): JsonResource
    {
        return new InitialUserResource($request->user());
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
