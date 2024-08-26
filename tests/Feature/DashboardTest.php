<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    // public function test_unauthenticated_user_cannot_access_dashboard_records(): void
    // {
    //     $response = $this->json('GET','/api/v1/get-dashboard-records');

    //     $response->assertStatus(401);
    // }

    // public function test_authenticated_user_can_access_dashboard_records(): void
    // {
    //     $user = User::factory()->create();
    //     $response = $this->actingAs($user)->json('GET', '/api/v1/get-dashboard-records');

    //     $response->assertStatus(200);
    // }
}
