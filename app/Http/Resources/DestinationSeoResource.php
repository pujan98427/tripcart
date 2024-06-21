<?php

namespace App\Http\Resources;

use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DestinationSeoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "title" => $this->title,
            "description" => $this->description,
            "canonical_url" => $this->canonical_url,
            "index" => $this->index,
            "no_index" => $this->no_index,
            "no_follow" => $this->no_follow,
            "no_archive" => $this->no_archive,
            "no_image_index" => $this->no_image_index,
            "no_snippet" => $this->no_snippet,
            "published_time" => $this->created_at,
            "updated_time" => $this->updated_at,
            "modified_time" => $this->updated_at,
            "socialMetaHeaders" => $this->socialSettings->map(function ($social) {
                return [
                    "type" => $social->type,
                    "title" => $social->title,
                    "description" => $social->description,
                    "canonical_url" => $social->canonical_url,
                    "galleries"=>$social->galleries->map(function($gallery){
                        return [
                            "title"=>$gallery->title,
                            "caption"=>$gallery->caption,
                            "alt_text"=>$gallery->alt_text,
                            "width"=>$gallery->width,
                            "height"=>$gallery->height,
                            "image"=>$gallery->image,
                            "full_path"=>$gallery->full_path
                        ];
                    }),
                    "published_time" => $social->created_at,
                    "updated_time" => $social->updated_at,
                    "modified_time" => $social->updated_at,
                ];
            })
        ];
    }
}
