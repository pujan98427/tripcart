<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\InitTrait;
use Tests\TestCase;

class AgencyTest extends TestCase
{
    use RefreshDatabase, InitTrait;

    public function test_get_agency_profile()
    {
        $user = $this->initUser()["user"];
        $response = $this->actingAs($user)->get('/api/v1/auth/get-agency-profile');
        $response->assertStatus(200);
    }

    public function test_update_agency_profile()
    {
        $init = $this->initUser();
        $user = $init["user"];
        $agency = $init["agency"];
        $payload = [
            "id" => $agency->id,
            'title' => 'Agency Name',
            'address1' => 'Agency Address',
            'address2' => 'Agency Address 2',
            'city' => 'Agency City',
            'state' => 'Agency State',
            'zipcode' => 'Agency Zip',
            'phone_code' => '+977',
            'phone_number' => '0000000000',
            'domain' => 'himalaya-tours',
            'custom_domain' => 'http://tripcart.test',
            'user_id' => $user->id,
        ];
        $response = $this->actingAs($user)->post('/api/v1/auth/update-agency-profile', $payload);
        $response->assertStatus(200);
    }

    public function test_delete_agency_profile()
    {
        $init = $this->initUser();
        $payload = [
            "security_key" => "Agency Title"
        ];
        $response = $this->actingAs($init['user'])->post('/api/v1/auth/delete-agency-account', $payload);
        $response->assertStatus(200);
    }

    public function test_add_agency_user()
    {
        $init = $this->initUser();
        $payload = [
            "agency_id" => $init['agency']->id,
            "first_name" => "John",
            "last_name" => "Doe",
            "email" => "test@mail.com",
            "permissions" => [
                "admin_access" => true,
                "manage_tours" => true,
                "manage_posts" => true,
                "manage_pages" => true,
            ],
        ];
        $response = $this->actingAs($init['user'])->post('/api/v1/auth/add-user', $payload);
        $response->assertStatus(200);
    }

    public function test_update_agency_user()
    {
        $init = $this->initUser();
        $payload = [
            "first_name" => "John",
            "last_name" => "Doe",
            "email" => "test@mail.com",
            "designation" => "Manager",
            "permissions" => [
                "admin_access" => true,
                "manage_tours" => true,
                "manage_posts" => true,
                "manage_pages" => true,
            ],
        ];
        $this->actingAs($init['user'])->post('/api/v1/auth/add-user', $payload);

        $payload["id"] = 2;

        $response = $this->actingAs($init['user'])->post('/api/v1/auth/add-user', $payload);
        $response->assertStatus(200);
    }

    public function test_list_agency_users()
    {
        $init = $this->initUser();

        $payload = [
            "first_name" => "John",
            "last_name" => "Doe",
            "email" => "test@mail.com",
            "designation" => "Manager",
            "permissions" => [
                "admin_access" => true,
                "manage_tours" => true,
                "manage_posts" => true,
                "manage_pages" => true,
            ],
        ];
        $this->actingAs($init['user'])->post('/api/v1/auth/add-user', $payload);

        $response = $this->actingAs($init['user'])->get('/api/v1/auth/list-users');
        $response->assertJsonStructure(
            [
                "data" => [
                    'data' => [
                        '*' => ['id', 'email'],
                    ],
                ]
            ]
        );
        $response->assertStatus(200);
    }

    public function test_get_user_by_id()
    {
        $init = $this->initUser();

        $response = $this->actingAs($init['user'])->get('/api/v1/auth/get-user-by-id', ['id' => 1]);
        $response->assertStatus(200);
    }

    public function test_delete_agency_user()
    {
        $init = $this->initUser();

        $payload = [
            "first_name" => "John",
            "last_name" => "Doe",
            "email" => "test@mail.com",
            "designation" => "Manager",
            "permissions" => [
                "admin_access" => true,
                "manage_tours" => true,
                "manage_posts" => true,
                "manage_pages" => true,
            ],
        ];
        $this->actingAs($init['user'])->post('/api/v1/auth/add-user', $payload);

        $response = $this->actingAs($init['user'])->post('/api/v1/auth/delete-agency-user', [2]);
        $response->assertStatus(200);
    }

    public function test_get_agency_usages()
    {
        $init = $this->initUser();
        $response = $this->actingAs($init['user'])->get('/api/v1/auth/agency-usages');
        $response->assertStatus(200);
    }
}
