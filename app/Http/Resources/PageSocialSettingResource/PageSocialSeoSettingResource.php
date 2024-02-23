<?php

declare(strict_types = 1);

namespace App\Http\Resources\PageSocialSettingResource;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageSocialSeoSettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'type' => $this->type,
            'title' => $this->title,
            'description' => $this->description,
        ];
    }
}
