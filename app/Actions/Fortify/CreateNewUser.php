<?php

namespace App\Actions\Fortify;

use App\Enums\UserType;
use App\Jobs\ProcessBrevoJob;
use App\Models\User;
use App\Services\InitialResourceCreatorService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
        ])->validate();

        $user = User::create([
            'first_name' => $input['first_name'],
            'last_name' => $input['last_name'],
            'slug' => Str::slugify(User::class, $input['first_name'] . ' ' . $input['last_name']),
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'user_type' => UserType::TRAVELADMIN->value
        ]);
        // $user->createAsStripeCustomer();
        InitialResourceCreatorService::initialResourceCreate($user);
        ProcessBrevoJob::dispatch(config('travel-sass.trip_cart_user_list_id'), $user->email, $user->first_name, $user->last_name);
        return $user;
    }
}
