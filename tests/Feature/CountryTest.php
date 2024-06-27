<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CountryTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_countries_listing(): void
    {
        $response = $this->get('/countries');

        $response->assertStatus(200);
    }

    public function test_timezone_listing()
    {
        $response = $this->get('/timezones');

        $response->assertStatus(200);
    }
}
