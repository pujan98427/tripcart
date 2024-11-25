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
        $data = [
            "type"              => $seoMataHeader->seoable_type->name ?? '',
            "title"             => $seoMataHeader->title ?? '',
            "description"       => $seoMataHeader->description ?? '',
            "canonical_url"     => $seoMataHeader->canonical_url ?? '',
            "index"             => $seoMataHeader->index ?? false,
            "no_index"          => $seoMataHeader->no_index ?? false,
            "no_follow"         => $seoMataHeader->no_follow ?? false,
            "no_archive"        => $seoMataHeader->no_archive ?? false,
            "no_image_index"    => $seoMataHeader->no_image_index ?? false,
            "no_snippet"        => $seoMataHeader->no_snippet ?? false,
            "published_time"    => $seoMataHeader->created_at ?? null,
            "updated_time"      => $seoMataHeader->updated_at ?? null,
            "modified_time"     => $seoMataHeader->updated_at ?? null,
            "socialMetaHeaders" => $this->getSocialMetaHeaders($seoMataHeader)
        ];

        return $data;
    }

    /**
     * Handle the social settings and manage empty data case.
     *
     * @param $seoMataHeader
     * @return array
     */
    private function getSocialMetaHeaders($seoMataHeader): array
    {
        // Check if social settings exist
        if (!$seoMataHeader->socialSettings) {
            return []; // Return an empty array if no socialSettings
        }

        return $seoMataHeader->socialSettings->map(function ($social) {
            return [
                "type"           => $social->type ?? '',
                "title"          => $social->title ?? '',
                "description"    => $social->description ?? '',
                "canonical_url"  => $social->canonical_url ?? '',
                "galleries"      => $this->getGalleryData($social),
                "published_time" => $social->created_at ?? null,
                "updated_time"   => $social->updated_at ?? null,
                "modified_time"  => $social->updated_at ?? null,
            ];
        })->toArray();
    }

    /**
     * Handle the gallery data and manage empty data case.
     *
     * @param $social
     * @return array
     */
    private function getGalleryData($social): array
    {
        // If galleries don't exist, return an empty array
        if (!$social->galleries) {
            return [];
        }

        return $social->galleries->map(function ($gallery) {
            return [
                "title"    => $gallery->title ?? '',
                "caption"  => $gallery->caption ?? '',
                "alt_text" => $gallery->alt_text ?? '',
                "width"    => $gallery->width ?? 0,
                "height"   => $gallery->height ?? 0,
                'image'    => GalleryService::getFullImagePathWithUser($gallery->image, $gallery->user_id),
            ];
        })->toArray();
    }
}
