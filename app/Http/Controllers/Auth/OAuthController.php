<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserType;
use App\Events\UserRegistered;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\OAuthProvider;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessBrevoJob;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Contracts\User as SocialiteUser;

class OAuthController extends Controller
{
    public function __construct()
    {
        config([
            'services.google.redirect' => route('google.callback'),
        ]);
    }
    public function toGoogle()
    {
        return response()->json([
            'url' => Socialite::driver('google')->stateless()->redirect()->getTargetUrl()
        ], 200);
    }


    public function fromGoogle()
    {
        try {
            $user = Socialite::driver('google')->stateless()->user();
            $newUserInstance = $this->findUpdateOrCreateUser($user, 'google');
            if (!$newUserInstance) {
                throw new \Exception("User not found");
            }
            Auth::loginUsingId($newUserInstance->id);
            $user = User::query()->where('id', auth()->id())->first();
            if (!$user->is_active) {
                Auth::logout();
                return view('oauth.reject');
            }
            return view('oauth.resolve', [
                'email' => $newUserInstance->email,
            ]);
        } catch (\Exception $e) {
            Log::warning("Socialite user create error: " . $e->getMessage());
            return view('oauth.reject');
        }
    }
    /**
     * It searches for existing user.
     * If found then updates the credentials.
     * If not found then creates the user.
     *
     * @param SocialiteUser $user
     * @param string $provider
     * @return \App\Models\User
     */
    private function findUpdateOrCreateUser(SocialiteUser $user, string $provider)
    {
        $authProvider = OAuthProvider::whereProvider($provider)
            ->whereProviderUserId($user->getId())
            ->first();

        if ($authProvider) {
            $authProvider->update([
                'access_token' => $user->token,
                'refresh_token' => $user->refreshToken
            ]);

            return $authProvider->user;
        }

        $persistedUser = User::whereEmail($user->getEmail())->first();
        if ($persistedUser) {
            $persistedUser->authProviders()->create([
                'provider' => $provider,
                'provider_user_id' => $user->getId(),
                'access_token' => $user->token,
                'refresh_token' => $user->refreshToken
            ]);

            return $persistedUser;
        }

        return $this->createUser($user, $provider);
    }

    /**
     * It created new user
     *
     * @param SocialiteUser $user
     * @param string $provider
     * @return \App\Models\User
     */
    private function createUser(SocialiteUser $user, string $provider)
    {
        $userNames = collect(explode(' ', $user->getName()));

        $exceptLastName = $userNames->except($userNames->keys()->last());

        $currentUser = User::create([
            'name' => $user->getName(),
            'first_name' => $exceptLastName->implode(' '),
            'last_name' => $userNames->last(),
            'slug' => Str::slugify(User::class, $exceptLastName->implode(' ') . ' ' . $userNames->last()),
            'avatar' => $user->getAvatar(),
            'email' => $user->getEmail(),
            'user_type' => UserType::TRAVELADMIN->value,
            'email_verified_at' => now(),
            'password' => Hash::make(config('travel-sass.default_password'))
        ]);

        $currentUser->authProviders()->create([
            'provider' => $provider,
            'provider_user_id' => $user->getId(),
            'access_token' => $user->token,
            'refresh_token' => $user->refreshToken
        ]);

        // $currentUser->createAsStripeCustomer();
        event(new UserRegistered($currentUser));
        ProcessBrevoJob::dispatch(config('travel-sass.trip_cart_user_list_id'), $currentUser->email, $currentUser->first_name, $currentUser->last_name);
        return $currentUser;
    }
}
