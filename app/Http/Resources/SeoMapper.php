<?php

namespace App\Http\Resources;

use App\Services\GalleryService;

class SeoMapper
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($seoMataHeader): array
    {
        return [
            "type"              => $seoMataHeader->seoable_type->name,
            "title"             => $seoMataHeader->title,
            "description"       => $seoMataHeader->description,
            "canonical_url"     => $seoMataHeader->canonical_url,
            "index"             => $seoMataHeader->index,
            "no_index"          => $seoMataHeader->no_index,
            "no_follow"         => $seoMataHeader->no_follow,
            "no_archive"        => $seoMataHeader->no_archive,
            "no_image_index"    => $seoMataHeader->no_image_index,
            "no_snippet"        => $seoMataHeader->no_snippet,
            "published_time"    => $seoMataHeader->created_at,
            "updated_time"      => $seoMataHeader->updated_at,
            "modified_time"     => $seoMataHeader->updated_at,
            "socialMetaHeaders" => $seoMataHeader->socialSettings->map(function ($social) {
                return [
                    "type"           => $social->type,
                    "title"          => $social->title,
                    "description"    => $social->description,
                    "canonical_url"  => $social->canonical_url,
                    "galleries"      => $social->galleries->map(function ($gallery) {
                        return [
                            "title"    => $gallery->title,
                            "caption"  => $gallery->caption,
                            "alt_text" => $gallery->alt_text,
                            "width"    => $gallery->width,
                            "height"   => $gallery->height,
                            'image'    => GalleryService::getFullImagePathWithUser($gallery->image, $gallery->user_id),
                        ];
                    }),
                    "published_time" => $social->created_at,
                    "updated_time"   => $social->updated_at,
                    "modified_time"  => $social->updated_at,
                ];
            })
        ];
    }
}
