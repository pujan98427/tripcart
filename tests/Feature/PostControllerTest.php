<?php

namespace Tests\Feature\Post;

use App\Http\Controllers\Post\PostController;
use App\Http\Requests\Post\PostRequest;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;


class PostControllerTest extends TestCase
{

    // public function test_index_returns_collection_of_posts()
    // {
    //     $this->withoutExceptionHandling();

    //     // Create some posts
    //     Post::factory()->count(3)->create();

    //     $response = $this->get('/posts');

    //     $response->assertStatus(200);
    //     $response->assertJsonCount(3, 'data');
    // }

    // public function test_store_creates_new_post()
    // {
    //     $this->withoutExceptionHandling();

    //     $postData = [
    //         'title' => 'Test Post',
    //         'content' => 'This is a test post.',
    //     ];

    //     $response = $this->post('/posts', $postData);

    //     $response->assertStatus(201);
    //     $response->assertJson([
    //         'message' => 'Created successfully',
    //     ]);

    //     $this->assertDatabaseHas('posts', [
    //         'title' => 'Test Post',
    //         'content' => 'This is a test post.',
    //     ]);
    // }

    // public function test_show_returns_specific_post()
    // {
    //     $this->withoutExceptionHandling();

    //     $post = Post::factory()->create();

    //     $response = $this->get('/posts/' . $post->id);

    //     $response->assertStatus(200);
    //     $response->assertJson([
    //         'data' => [
    //             'id' => $post->id,
    //             'title' => $post->title,
    //             'content' => $post->content,
    //         ],
    //     ]);
    // }

    // public function test_update_updates_existing_post()
    // {
    //     $this->withoutExceptionHandling();

    //     $post = Post::factory()->create();

    //     $postData = [
    //         'title' => 'Updated Post',
    //         'content' => 'This is an updated post.',
    //     ];

    //     $response = $this->put('/posts/' . $post->id, $postData);

    //     $response->assertStatus(200);
    //     $response->assertJson([
    //         'message' => 'Post updated successfully',
    //     ]);

    //     $this->assertDatabaseHas('posts', [
    //         'id' => $post->id,
    //         'title' => 'Updated Post',
    //         'content' => 'This is an updated post.',
    //     ]);
    // }

    // public function test_destroy_deletes_existing_post()
    // {
    //     $this->withoutExceptionHandling();

    //     $post = Post::factory()->create();

    //     $response = $this->delete('/posts/' . $post->id);

    //     $response->assertStatus(204);

    //     $this->assertDatabaseMissing('posts', [
    //         'id' => $post->id,
    //     ]);
    // }

    // public function test_deletePostImage_removes_image_association_from_post()
    // {
    //     $this->withoutExceptionHandling();

    //     $post = Post::factory()->create();
    //     $imageId = 1;

    //     $response = $this->delete('/posts/' . $post->id . '/images/' . $imageId);

    //     $response->assertStatus(204);

    //     // Assert that the image association is removed from the post
    //     $this->assertDatabaseMissing('galleryables', [
    //         'galleryable_id' => $post->id,
    //         'galleryable_type' => Post::class,
    //         'gallery_id' => $imageId,
    //     ]);
    // }

    // public function test_deleteSelectedPosts_deletes_selected_posts()
    // {
    //     $this->withoutExceptionHandling();

    //     $posts = Post::factory()->count(3)->create();
    //     $postSlugs = $posts->pluck('slug')->toArray();

    //     $response = $this->delete('/posts', ['post_slugs' => $postSlugs]);

    //     $response->assertStatus(204);

    //     // Assert that the selected posts are deleted
    //     $this->assertDatabaseMissing('posts', [
    //         'slug' => $postSlugs[0],
    //     ]);
    //     $this->assertDatabaseMissing('posts', [
    //         'slug' => $postSlugs[1],
    //     ]);
    //     $this->assertDatabaseMissing('posts', [
    //         'slug' => $postSlugs[2],
    //     ]);
    // }

    // public function test_clone_clones_existing_post()
    // {
    //     $this->withoutExceptionHandling();

    //     $post = Post::factory()->create();

    //     $response = $this->post('/posts/' . $post->id . '/clone');

    //     $response->assertStatus(200);
    //     $response->assertJson([
    //         'message' => 'Cloned successfully!!!',
    //     ]);

    //     // Assert that a new post is created with the same attributes as the original post
    //     $this->assertDatabaseHas('posts', [
    //         'title' => $post->title . ' Copy',
    //         'slug' => Str::slug(Post::class, $post->title),
    //         'published' => false,
    //     ]);
    // }

    // public function test_getParentData_returns_parent_data()
    // {
    //     $this->withoutExceptionHandling();

    //     $response = $this->get('/posts/parent-data');

    //     $response->assertStatus(200);
    //     $response->assertJsonStructure([
    //         'data' => [
    //             'postCategories',
    //             'authors',
    //             'author_id',
    //             'fileUploadUrl',
    //         ],
    //     ]);
    // }

    // public function test_getPostsList_returns_list_of_published_posts()
    // {
    //     $this->withoutExceptionHandling();

    //     // Create some published posts
    //     Post::factory()->count(3)->create(['published' => true]);

    //     $response = $this->get('/posts/list');

    //     $response->assertStatus(200);
    //     $response->assertJsonStructure([
    //         'data' => [
    //             'posts',
    //         ],
    //     ]);
    //     $response->assertJsonCount(3, 'data.posts');
    // }

    // public function test_getPostsForPageBuilder_returns_posts_for_page_builder()
    // {
    //     $this->withoutExceptionHandling();

    //     // Create some published posts
    //     Post::factory()->count(3)->create(['published' => true]);

    //     $response = $this->get('/posts/page-builder');

    //     $response->assertStatus(200);
    //     $response->assertJsonStructure([
    //         'posts',
    //     ]);
    //     $response->assertJsonCount(3, 'posts');
    // }
}
