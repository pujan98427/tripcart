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
            'is_redirection_enabled' => $this->is_redirection_enabled,
            'is_custom_script_enabled' => $this->is_custom_script_enabled,
            'is_custom_css_enabled' => $this->is_custom_css_enabled,
            'redirection' => $this->redirections,
            'custom_script' => [
                'header' => $this->custom_scripts_header,
                'body' => $this->custom_scripts_body,
                'footer' => $this->custom_scripts_footer,
            ],
            'custom_css' => [
                'css' => $this->custom_css,
            ],
        ];
    }
}
