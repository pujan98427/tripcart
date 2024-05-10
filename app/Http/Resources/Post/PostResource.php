<?php

namespace App\Http\Resources\Post;

use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $firstGallery = $this->galleries()->first();

        return [
            'id'              => $this->id,
            'title'           => $this->title,
            'slug'            => $this->slug,
            'image'           => $firstGallery ? GalleryService::getFullImagePath($firstGallery->image) : null,
            'image_id'        => $firstGallery ? $firstGallery->id : null,
            'status'          => (bool)$this->status,
            'published'       => (bool)$this->published,
            'published_on'    => $this->published_on,
//            'published_on'    => $this->published_on->format("jS m Y"),
            'description'     => $this->description ? json_decode($this->description, false, 512, JSON_THROW_ON_ERROR) : null,
            'post_categories' => $this->postCategories,
            'author'          => $this->author,
            'created_at'      => $this->created_at->format("d M, Y"),
        ];
    }
}
