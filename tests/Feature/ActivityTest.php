<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\InitTrait;

class ActivityTest extends TestCase
{
    use RefreshDatabase, InitTrait;

    public function test_activity_listing()
    {
        $user = $this->initUser()["user"];
        $response = $this->actingAs($user)->get('/api/v1/trip/activities');
        $response->assertStatus(200);
    }


    public function test_create_activity()
    {
        $user = $this->initUser()["user"];
        $payload = [
            "name" => "Activity Name",
            "slug" => "activity-name",
            "description" => "Activity Description",
            "is_active" => true,
        ];

        $response = $this->actingAs($user)->post('/api/v1/trip/activities', $payload);
        $response->assertStatus(200);
    }

    public function test_update_activity()
    {
        $user = $this->initUser()["user"];
        $payload = [
            "name" => "Activity Name",
            "slug" => "activity-name",
            "description" => "Activity Description",
            "is_active" => true,
        ];
        $this->actingAs($user)->post('/api/v1/trip/activities', $payload);

        $payload = [
            "name" => "Activity Name Updated",
            "slug" => "activity-name",
            "description" => "Activity Description Updated",
            "is_active" => false,
        ];
        $response = $this->actingAs($user)->put('/api/v1/trip/activities/activity-name', $payload);
        $response->assertStatus(200);
    }

    public function test_delete_activity()
    {
        $user = $this->initUser()["user"];
        $payload = [
            "name" => "Activity Name",
            "slug" => "activity-name",
            "description" => "Activity Description",
            "is_active" => true,
        ];
        $this->actingAs($user)->post('/api/v1/trip/activities', $payload);

        $response = $this->actingAs($user)->delete('/api/v1/trip/activities/activity-name');
        $response->assertStatus(200);
    }

    public function test_delete_multiple_activities()
    {
        $user = $this->initUser()["user"];
        $payload = [
            "name" => "Activity Name",
            "slug" => "activity-name",
            "description" => "Activity Description",
            "is_active" => true,
        ];
        $this->actingAs($user)->post('/api/v1/trip/activities', $payload);

        $payload['slug'] = "activity-name-2";
        $this->actingAs($user)->post('/api/v1/trip/activities', $payload);

        $response = $this->actingAs($user)->post('/api/v1/trip/delete-selected-activities', [
            "activity_slugs" => ["activity-name", "activity-name-2"],
        ]);
        $response->assertStatus(200);
    }
}
