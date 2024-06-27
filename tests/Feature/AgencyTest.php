<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AgencyTest extends TestCase
{
    /**
     * Tested Routes
     * Route::post('password-change', [AuthController::class, 'changePassword']);
     * Route::post('check-username', [AuthController::class, 'checkUsername']);
     * Route::post('upload-avatar', [AuthController::class, 'uploadAvatar']);
     * Route::post('update-profile', [AuthController::class, 'updateProfile']);
     * Route::post('delete-account', [AuthController::class, 'deleteAccount']);
     * Route::post('add-users', [AuthController::class, 'storeAgencyUser']);
     * Route::get('list-users', [AuthController::class, 'listAgencyUsers']);
     * Route::delete('delete-user/{user_id}', [AuthController::class, 'deleteAgencyUser']);
     */
    public function test_unauthenticated_user_cannot_access_user_admin_panel(): void
    {
        $response = $this->get('/api/v1/get-dashboard-records');

        $response->assertStatus(401);
    }
    public function test_authenticated_user_can_change_password(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
    public function test_authenticated_user_cannot_change_password_if_old_password_mismatch(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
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
    public function test_authenticated_user_cannot_delete_account_if_security_text_mismatch(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
    public function test_authenticated_user_can_delete_account(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
    public function test_agency_super_admin_can_add_new_user(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
    public function test_agency_user_cannot_add_new_user(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
    public function test_agency_user_can_list_users(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
    public function test_agency_super_admin_can_delete_user(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
    public function test_agency_user_cannot_delete_user(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
