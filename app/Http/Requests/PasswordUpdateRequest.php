<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PasswordUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'old_password' => ['required', 'current_password:web'],
            'new_password' => ['required', 'confirmed'],
            'new_password_confirmation' => ['required']
        ];
    }
    public function messages(): array
    {
        return [
            'old_password.required' => 'The old password is required.',
            'old_password.current_password' => 'The current password does not match.',
            'new_password.required' => 'The new password is required.',
            'password_confirmation.required' => 'The confirmation password is required.',
            'password_confirmation.confirmed' => 'The confirmation password does not match with the new password.'
        ];
    }
}
