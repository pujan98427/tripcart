<?php

namespace App\Http\Resources\Post;

use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostCategoryResource extends JsonResource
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
            'id'          => $this->id,
            'parent_id'   => $this->parentPostCategory ? $this->parentPostCategory->id : null,
            'title'       => $this->title,
            'slug'        => $this->slug,
            'image'       => $firstGallery ? GalleryService::getFullStorageImagePath($firstGallery->full_path) : null,
            'image_id'    => $firstGallery ? $firstGallery->id : null,
            'status'      => (bool)$this->status,
            'posts_count' => $this->posts_count,
            'description' => json_decode($this->description, true),
            'created_at'  => $this->created_at,
            'parent_slug' => $this->parentPostCategory->slug ?? "",
            'children'    => PostCategoryResource::collection($this->childPostCategories),
        ];
    }
}
