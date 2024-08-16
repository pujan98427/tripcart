<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AgencyTest extends TestCase
{
    // use RefreshDatabase, WithFaker;

    // public function test_authenticated_user_can_see_agency_profile()
    // {
    //     $user = User::factory()->create();
    //     $agency = Agency::factory()->create(['user_id' => $user->id]);

    //     $response = $this->actingAs($user)->get('/api/v1/auth/get-agency-profile');
    //     $response->assertStatus(200);
    //     $response->assertJson([
    //         'id' => $agency->id,
    //         'user_id' => $user->id,
    //         // Add other fields you expect in the response
    //     ]);
    // }

    // public function test_unauthenticated_user_cannot_see_agency_profile()
    // {
    //     $response = $this->get('/api/v1/auth/get-agency-profile');
    //     $response->assertStatus(401); // Unauthorized
    // }

    // public function test_authenticated_user_can_update_agency_profile()
    // {
    //     $user = User::factory()->create();
    //     $agency = Agency::factory()->create(['user_id' => $user->id]);

    //     $updateData = [
    //         'name' => $this->faker->company,
    //         'address' => $this->faker->address,
    //         // Add other fields you want to update
    //     ];

    //     $response = $this->actingAs($user)->put('/api/v1/auth/update-agency-profile', $updateData);
    //     $response->assertStatus(200);
    //     $this->assertDatabaseHas('agencies', $updateData);
    // }

    // public function test_unauthenticated_user_cannot_update_agency_profile()
    // {
    //     $updateData = [
    //         'name' => $this->faker->company,
    //         'address' => $this->faker->address,
    //         // Add other fields you want to update
    //     ];

    //     $response = $this->put('/api/v1/auth/update-agency-profile', $updateData);
    //     $response->assertStatus(401); // Unauthorized
    // }
}
