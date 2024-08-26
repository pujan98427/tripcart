<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CountryTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_countries_listing(): void
    {
        $response = $this->json('GET', '/countries');

        $response->assertStatus(200);
    }

    public function test_timezone_listing()
    {
        $response = $this->json('GET', '/timezones');

        $response->assertStatus(200);
    }
}
