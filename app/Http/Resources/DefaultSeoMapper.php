<?php

namespace App\Http\Resources;

use App\Enums\PageSocialSeoSettingType;
use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DefaultSeoMapper
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($object): array
    {
        $decodedDescription = $object->description;

        // Only attempt to decode if $object->description is a non-empty string and not a JSON null
        if (
            is_string($object->description) &&
            trim($object->description) !== '' &&
            trim($object->description) !== 'null' &&
            trim($object->description) !== '""'
        ) {
            $decoded = json_decode($object->description);

            if (
                is_object($decoded) &&
                isset($decoded->blocks) &&
                is_array($decoded->blocks) &&
                count($decoded->blocks) > 0 &&
                isset($decoded->blocks[0]->data) &&
                isset($decoded->blocks[0]->data->text)
            ) {
                $decodedDescription = $decoded->blocks[0]->data->text;
            }
        }
        $data = [
            "type"              => 'TRIP',
            "title"             => $object->title?? '',
            "description"       => $decodedDescription ?? '',
            "index"             => false,
            "no_index"          => false,
            "no_follow"         => false,
            "no_archive"        => false,
            "no_image_index"    => false,
            "no_snippet"        => false,
            "published_time"    => $object->created_at ?? null,
            "updated_time"      => $object->updated_at ?? null,
            "modified_time"      => $object->updated_at ?? null,
            "socialMetaHeaders" => $this->getSocialMetaHeaders($object)
        ];

        return $data;
    }

    /**
     * Handle the social settings and manage empty data case.
     *
     * @param $seoMataHeader
     * @return array
     */
    private function getSocialMetaHeaders($object): array
    {
        $facebook_headers = [
            "type"           => PageSocialSeoSettingType::FACEBOOK,
            "title"          => $object->title ?? '',
            "description"    => $decodedDescription ?? '',
            "galleries"      => $this->getGalleryData($object),
            "published_time" => $object->created_at ?? null,
            "updated_time"   => $object->updated_at ?? null,
            "modified_time"  => $object->updated_at ?? null,
        ];

        $twitter_headers = [
           "type"           => PageSocialSeoSettingType::TWITTER,
            "title"          => $object->title ?? '',
            "description"    => $decodedDescription ?? '',
            "galleries"      => $this->getGalleryData($object),
            "published_time" => $object->created_at ?? null,
            "updated_time"   => $object->updated_at ?? null,
            "modified_time"  => $object->updated_at ?? null,
        ];

        return [
            $facebook_headers,
            $twitter_headers
        ];
    }

    /**
     * Handle the gallery data and manage empty data case.
     *
     * @param $social
     * @return array
     */
    private function getGalleryData($object): array
    {
        // If galleries don't exist, return an empty array
        if (!$object->galleries) {
            return [];
        }

        return $object->galleries->map(function ($gallery) {
            return [
                "title"    => $gallery->title ?? '',
                "caption"  => $gallery->caption ?? '',
                "alt_text" => $gallery->alt_text ?? '',
                "width"    => $gallery->width ?? 0,
                "height"   => $gallery->height ?? 0,
                'image'    => GalleryService::getFullStorageImagePath($gallery->full_path),
            ];
        })->toArray();
    }
}
