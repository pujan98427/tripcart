<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FeatureResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'is_redirection_enabled' => 0 ?? null,
            'is_custom_script_enabled' => 0 ?? null,
            'is_custom_css_enabled' => 0 ?? null,
            'redirection' => [
                'from' => '' ?? null,
                'to' => '' ?? null,
                'redirectionType' => '' ?? null,
            ],
            'custom_script' => [
                'header' => '' ?? null,
                'body' => '' ?? null,
                'footer' => '' ?? null,
            ],
            'custom_css' => [
                'css' => '' ?? null,
            ],
        ];
    }
}
