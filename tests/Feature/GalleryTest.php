<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\InitTrait;

class GalleryTest extends TestCase
{
    use RefreshDatabase, InitTrait;

    public function testGetUploadedImages()
    {
        $user = $this->initUser()["user"];
        $response = $this->actingAs($user)->get('/api/v1/gallery/get-uploaded-images');
        $response->assertStatus(200);
    }

    public function testGetUploadedImagesForGallery()
    {
        $user = $this->initUser()["user"];
        $response = $this->actingAs($user)->get('/api/v1/gallery/get-uploaded-images-for-gallery');
        $response->assertStatus(200);
    }

    public function testUploadImage()
    {
        $user = $this->initUser()["user"];
        $payload = [
            "images" => [
                UploadedFile::fake()->image('testImage1.jpg'),
                UploadedFile::fake()->image('testImage2.jpg'),
                UploadedFile::fake()->image('testImage3.jpg'),
            ],
        ];
        $response = $this->actingAs($user)->post('/api/v1/gallery/upload-image', $payload);
        $response->assertStatus(200);
    }

    private function uploadGalleryImage()
    {
        $user = $this->initUser()["user"];

        /**
         * Create gallery image
         */
        $payload = [
            "images" => [
                UploadedFile::fake()->image('testImage1.jpg'),
                UploadedFile::fake()->image('testImage2.jpg'),
                UploadedFile::fake()->image('testImage3.jpg'),
            ],
        ];
        $this->actingAs($user)->post('/api/v1/gallery/upload-image', $payload);

        return $user;
    }

    public function testDeleteImage()
    {
        $user = $this->uploadGalleryImage();

        $imageIds = [1, 2, 3];
        $response = $this->actingAs($user)->post("/api/v1/gallery/delete-selected-images", [
            'image_ids' => $imageIds
        ]);
        $response->assertStatus(200);
    }

    public function testDeleteGalleryableImage()
    {
        $user = $this->uploadGalleryImage();
        $imageId = 1;
        $response = $this->actingAs($user)->delete("/api/v1/gallery/delete-image/{$imageId}");
        $response->assertStatus(200);
    }

    public function testUpdateImageInfo()
    {
        $user = $this->uploadGalleryImage();
        $imageId = 1;
        $payload = [
            "alt_text" => "filipe-freitas-JpmSUlulScY-unsplash-min",
            "caption" => null,
            "created_at" => "23 August, 2024",
            "title" => "filipe-freitas-JpmSUlulScY-unsplash-min",
        ];
        $response = $this->actingAs($user)->put("/api/v1/gallery/update-image-info/{$imageId}", $payload);
        $response->assertStatus(200);
    }
}
