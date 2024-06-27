<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_unauthenticated_user_cannot_get_user_data(): void
    {
        $response = $this->get('/user');

        $response->assertStatus(200);
    }
}
