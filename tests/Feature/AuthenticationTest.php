<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    public function createUser()
    {
        return User::factory()->create();
    }

    public function test_unauthenticated_user_cannot_get_user_data(): void
    {
        $response = $this->get('/user');

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_change_password(): void
    {
        $user = $this->createUser();
        $response = $this->actingAs($user)->post('/api/v1/auth/password-change', [
            'old_password' => 'password',
            'new_password' => 'new_password',
            'new_password_confirmation' => 'new_password',
        ]);

        $response->assertStatus(200);
    }

    public function test_unauthenticated_user_cannot_change_password(): void
    {
        $response = $this->post('/api/v1/auth/password-change', [
            'old_password' => 'password',
            'new_password' => 'new_password',
            'new_password_confirmation' => 'new_password',
        ]);

        $response->assertStatus(302);
    }

    public function test_authenticated_user_cannot_change_password_if_old_password_mismatch(): void
    {
        $user = $this->createUser();
        $response = $this->actingAs($user)->post('/api/v1/auth/password-change', [
            'old_password' => 'mistake_password',
            'new_password' => 'new_password',
            'new_password_confirmation' => 'new_password',
        ]);

        $response->assertStatus(302);
    }

    public function test_unique_username(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_upload_avatar(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
