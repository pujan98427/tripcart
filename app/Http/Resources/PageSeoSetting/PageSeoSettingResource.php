<?php

declare(strict_types=1);

namespace App\Http\Resources\PageSeoSetting;

use App\Models\BlogPage;
use App\Models\Post;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageSeoSettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'title'          => $this->title,
            'description'    => $this->description,
            'canonical_url'  => $this->canonical_url,
            'index'          => $this->index,
            'no_index'       => $this->no_index,
            'no_follow'      => $this->no_follow,
            'no_archive'     => $this->no_archive,
            'no_image_index' => $this->no_image_index,
            'no_snippet'     => $this->no_snippet,
            'reserved_focus_keywords' => $this->reservedFocusKeywords()
        ];
    }

    public function reservedFocusKeywords()
    {
        $pagesFocusKeywords = BlogPage::filterByUserAgency()->whereNotNull('focus_keywords')
            ->where('focus_keywords', '!=', '[]')
            ->pluck('focus_keywords')
            ->flatMap(function ($keywords) {
                return $keywords;
            })
            ->toArray();

        $postsFocusKeywords = Post::filterByUserAgency()->whereNotNull('focus_keywords')
            ->where('focus_keywords', '!=', '[]')
            ->pluck('focus_keywords')
            ->flatMap(function ($keywords) {
                return $keywords;
            })
            ->toArray();

        $tripFocusKeywords = Trip::filterByUserAgency()->whereNotNull('focus_keywords')
            ->where('focus_keywords', '!=', '[]')
            ->pluck('focus_keywords')
            ->flatMap(function ($keywords) {
                return $keywords;
            })
            ->toArray();
        $allFocusKeywords = array_merge($pagesFocusKeywords, $postsFocusKeywords, $tripFocusKeywords);
        return $allFocusKeywords;
    }
}
