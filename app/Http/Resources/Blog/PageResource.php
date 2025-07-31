<?php

namespace App\Http\Resources\Blog;

use App\Services\BlogPage\PageService;
use App\Services\GalleryService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request, $parentSlug = null): array
    {
        $firstGallery = $this->galleries()->first();

        if(!$parentSlug && $this->parent_id){
            $parentSlugs = PageService::getSlugFromParents($this->resource);
            $parentSlug = collect($parentSlugs)->map(function ($parent) {
                return is_object($parent) ? $parent->slug : (is_array($parent) ? $parent['slug'] : null);
            })->filter()->implode('/');
        }

        return [
            'id'           => $this->id,
            'author'       => $this->author,
            'title'        => $this->title,
            'slug'         => $this->slug,
            'focus_keywords'         => $this->focus_keywords,
            'image'        => $firstGallery ? GalleryService::getFullStorageImagePath($firstGallery->full_path) : null,
            'image_id'     => $firstGallery ? $firstGallery->id : null,
            'status'       => (bool)$this->status,
            'published'    => (bool)$this->published,
            'published_on' => Carbon::parse($this->published_on)->format("d M, Y"),
            'description'  => is_string($this->description) ? json_decode($this->description): $this->description,
            'parent_id'    => $this->parent_id,
            'parent_slug'  => $parentSlug ?? "",
            'created_at'   => $this->created_at->format("d M, Y"),
        ];
    }
}
