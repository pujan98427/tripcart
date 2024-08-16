<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Socialite\Facades\Socialite;
use Tests\InitTrait;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase, InitTrait;

    public function test_user_can_register()
    {
        $payload = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'jonn' . time() . '@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ];

        $response = $this->json('POST', '/register', $payload);

        $response->assertStatus(200);
    }

    public function test_password_check_on_register()
    {
        $payload = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'jonn' . time() . '@example.com',
            'password' => 'password',
            'password_confirmation' => 'password1',
        ];

        $response = $this->json('POST', '/register', $payload);

        $response->assertStatus(422);
    }

    public function test_admin_can_login()
    {
        $user = $this->initUser()["user"];

        $response = $this->json('POST', '/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertStatus(200);
    }

    public function test_admin_cannot_login_with_wrong_credentials()
    {
        $user = $this->initUser()["user"];

        $response = $this->json('POST', '/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(422);
    }

    public function test_unauthenticated_user_cannot_get_user_data(): void
    {
        $response = $this->json('GET', '/api/v1/user');

        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_get_user_data(): void
    {
        $user = $this->initUser()["user"];
        $response = $this->actingAs($user)->json('GET', '/api/v1/user');

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_change_password(): void
    {
        $user = $this->initUser()["user"];
        $response = $this->actingAs($user)->json('POST', '/api/v1/auth/password-change', [
            'old_password' => 'password',
            'new_password' => 'new_password',
            'new_password_confirmation' => 'new_password',
        ]);

        $response->assertStatus(200);
    }

    public function test_unauthenticated_user_cannot_change_password(): void
    {
        $response = $this->json('POST', '/api/v1/auth/password-change', [
            'old_password' => 'password',
            'new_password' => 'new_password',
            'new_password_confirmation' => 'new_password',
        ]);

        $response->assertStatus(401);
    }

    public function test_authenticated_user_cannot_change_password_if_old_password_mismatch(): void
    {
        $user = $this->initUser()["user"];
        $response = $this->actingAs($user)->json('POST', '/api/v1/auth/password-change', [
            'old_password' => 'mistake_password',
            'new_password' => 'new_password',
            'new_password_confirmation' => 'new_password',
        ]);

        $response->assertStatus(422);
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = $this->initUser()["user"];
        $response = $this->actingAs($user)->json('POST', '/logout');

        $response->assertStatus(204);
    }

    public function test_unauthenticated_user_cannot_logout(): void
    {
        $response = $this->json('POST', '/logout');

        $response->assertStatus(401);
    }

    public function test_check_unique_username()
    {
        $user = $this->initUser()["user"];
        $response = $this->actingAs($user)->json('POST', '/api/v1/auth/check-username', [
            'username' => $user->username,
        ]);
        $response->assertStatus(422);
    }

    public function test_check_unique_subdomain()
    {
        $user = $this->initUser()["user"];
        $response = $this->actingAs($user)->json('POST', '/api/v1/auth/check-subdomain', [
            'subdomain' => $user->subdomain,
        ]);

        $response->assertStatus(422);
    }

    public function test_authenticated_user_can_update_profile()
    {
        $user = $this->initUser()["user"];
        $response = $this->actingAs($user)->json('POST', '/api/v1/auth/update-profile', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'jonn' . time() . '@example.com',
            'username' => 'johndoe',
            'subdomain' => 'johndoe',
        ]);

        $response->assertStatus(200);
    }

    public function test_get_current_country()
    {
        $user = $this->initUser()["user"];
        $response = $this->actingAs($user)->json('GET', '/api/v1/auth/current-country');
        $response->assertStatus(200);
    }

    /**
     * oAuth tests
     */
    public function test_user_can_be_redirected_to_google()
    {
        $response = $this->get('/api/v1/oauth/google');

        $response->assertStatus(200);
    }

    public function test_google_callback()
    {
        $response = $this->get('/api/v1/oauth/google/callback');

        $response->assertStatus(200);
    }
}
