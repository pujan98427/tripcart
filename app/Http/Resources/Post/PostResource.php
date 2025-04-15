<?php

namespace App\Http\Resources\Post;

use App\Services\GalleryService;
use Carbon\Carbon;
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
            'id'               => $this->id,
            'title'            => $this->title,
            'slug'             => $this->slug,
            'focus_keywords'   => $this->focus_keywords,
            'image'            => $firstGallery ? GalleryService::getFullStorageImagePath($firstGallery->full_path) : null,
            'image_id'         => $firstGallery ? $firstGallery->id : null,
            'status'           => (bool)$this->status,
            'published'        => (bool)$this->published,
            'published_on'     => Carbon::parse($this->published_on)->format("d M, Y"),
            'description'      => is_string($this->description) ? json_decode($this->description): $this->description,
            'post_categories'  => $this->postCategories,
            'post_category_id' => $this->postCategories->pluck("id"),
            'author'           => $this->author,
            'author_id'        => $this->author_id,
            'created_at'       => $this->created_at->format("d M, Y"),
            'is_sticky'        => (bool)$this->is_sticky,
        ];
    }
}
