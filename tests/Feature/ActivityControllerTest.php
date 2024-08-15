<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ActivityControllerTest extends TestCase
{
    use RefreshDatabase;

    public function testDeleteActivityImage()
    {
        $response = $this->post('/api/trip/delete-activity-image', [
            // Add necessary data here
        ]);
        $response->assertStatus(200);
    }

    public function testGetActivitiesForPageBuilder()
    {
        $response = $this->post('/api/trip/activities-page-builder', [
            // Add necessary data here
        ]);
        $response->assertStatus(200);
    }

    public function testDeleteSelectedActivities()
    {
        $response = $this->post('/api/trip/delete-selected-activities', [
            // Add necessary data here
        ]);
        $response->assertStatus(200);
    }
}
