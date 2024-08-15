<?php

namespace Tests\Feature;

use App\Enums\UserType;
use App\Models\OAuthProvider;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;
// use RefreshDatabase;


class OAuthControllerTest extends TestCase
{
    public function test_user_can_be_redirected_to_google()
    {
        $response = $this->get('/oauth/google');

        $response->assertStatus(200);
        $response->assertJsonStructure(['url']);
    }

    public function test_user_can_be_redirected_from_google()
    {
        $user = $this->createMock(SocialiteUser::class);
        $user->method('getId')->willReturn('123');
        $user->method('getEmail')->willReturn('test@example.com');
        $user->method('getName')->willReturn('John Doe');
        $user->method('getAvatar')->willReturn('https://example.com/avatar.jpg');
        $user->method('token')->willReturn('access_token');
        $user->method('refreshToken')->willReturn('refresh_token');

        Socialite::shouldReceive('driver->stateless->user')->andReturn($user);

        $response = $this->get('/oauth/google/callback');

        $response->assertStatus(200);
        $response->assertViewHas('email', 'test@example.com');
    }

    public function test_user_can_be_redirected_from_google_with_existing_provider()
    {
        $user = $this->createMock(SocialiteUser::class);
        $user->method('getId')->willReturn('123');
        $user->method('getEmail')->willReturn('test@example.com');
        $user->method('getName')->willReturn('John Doe');
        $user->method('getAvatar')->willReturn('https://example.com/avatar.jpg');
        $user->method('token')->willReturn('access_token');
        $user->method('refreshToken')->willReturn('refresh_token');

        Socialite::shouldReceive('driver->stateless->user')->andReturn($user);

        $provider = OAuthProvider::factory()->create([
            'provider' => 'google',
            'provider_user_id' => '123',
        ]);

        $response = $this->get('/oauth/google/callback');

        $response->assertStatus(200);
        $response->assertViewHas('email', 'test@example.com');
    }

    public function test_user_can_be_redirected_from_google_with_existing_user()
    {
        $user = $this->createMock(SocialiteUser::class);
        $user->method('getId')->willReturn('123');
        $user->method('getEmail')->willReturn('test@example.com');
        $user->method('getName')->willReturn('John Doe');
        $user->method('getAvatar')->willReturn('https://example.com/avatar.jpg');
        $user->method('token')->willReturn('access_token');
        $user->method('refreshToken')->willReturn('refresh_token');

        Socialite::shouldReceive('driver->stateless->user')->andReturn($user);

        $existingUser = User::factory()->create([
            'email' => 'test@example.com',
        ]);

        $response = $this->get('/oauth/google/callback');

        $response->assertStatus(200);
        $response->assertViewHas('email', 'test@example.com');
    }

    public function test_user_can_be_redirected_from_google_with_new_user()
    {
        $user = $this->createMock(SocialiteUser::class);
        $user->method('getId')->willReturn('123');
        $user->method('getEmail')->willReturn('test@example.com');
        $user->method('getName')->willReturn('John Doe');
        $user->method('getAvatar')->willReturn('https://example.com/avatar.jpg');
        $user->method('token')->willReturn('access_token');
        $user->method('refreshToken')->willReturn('refresh_token');

        Socialite::shouldReceive('driver->stateless->user')->andReturn($user);

        $response = $this->get('/oauth/google/callback');

        $response->assertStatus(200);
        $response->assertViewHas('email', 'test@example.com');
    }

    private function createUser(SocialiteUser $user, string $provider)
    {
        $userNames = collect(explode(' ', $user->getName()));

        $exceptLastName = $userNames->except($userNames->keys()->last());

        $currentUser = User::create([
            'name' => $user->getName(),
            'first_name' => $exceptLastName->implode(' '),
            'last_name' => $userNames->last(),
            'slug' => Str::slug(User::class, $exceptLastName->implode(' ') . ' ' . $userNames->last()),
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

        return $currentUser;
    }
}
