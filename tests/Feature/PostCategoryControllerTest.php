<?php

namespace Tests\Feature\Post;

use App\Models\PostCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;


class PostCategoryControllerTest extends TestCase
{

    // public function test_can_get_post_categories()
    // {
    //     $response = $this->get('/api/post-categories');

    //     $response->assertStatus(200);
    //     $response->assertJsonStructure([
    //         'data' => [
    //             '*' => [
    //                 'id',
    //                 'name',
    //                 'created_at',
    //                 'updated_at',
    //             ]
    //         ]
    //     ]);
    // }

    // public function test_can_create_post_category()
    // {
    //     $data = [
    //         'name' => 'Test Category',
    //         'description' => 'This is a test category',
    //     ];

    //     $response = $this->post('/api/post-categories', $data);

    //     $response->assertStatus(201);
    //     $response->assertJson([
    //         'label' => 'Test Category',
    //     ]);
    // }

    // public function test_can_get_post_category()
    // {
    //     $postCategory = PostCategory::factory()->create();

    //     $response = $this->get('/api/post-categories/' . $postCategory->slug);

    //     $response->assertStatus(200);
    //     $response->assertJsonStructure([
    //         'postCategory' => [
    //             'id',
    //             'name',
    //             'created_at',
    //             'updated_at',
    //         ]
    //     ]);
    // }

    // public function test_can_update_post_category()
    // {
    //     $postCategory = PostCategory::factory()->create();

    //     $data = [
    //         'name' => 'Updated Category',
    //         'description' => 'This is an updated category',
    //     ];

    //     $response = $this->put('/api/post-categories/' . $postCategory->slug, $data);

    //     $response->assertStatus(200);
    //     $response->assertJson([
    //         'message' => 'Updated successfully',
    //     ]);
    // }

    // public function test_can_delete_post_category()
    // {
    //     $postCategory = PostCategory::factory()->create();

    //     $response = $this->delete('/api/post-categories/' . $postCategory->slug);

    //     $response->assertStatus(204);
    // }
}
