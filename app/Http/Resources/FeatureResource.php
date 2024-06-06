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
        $redirections = [];

        foreach ($this->redirections as $redirect) {
            $redirections[] = [
                'from' => $redirect->from,
                'to' => $redirect->to,
                'type' => json_decode($redirect->type),
            ];
        }
        return [
            'is_redirection_enabled' => $this->is_redirection_enabled ?? false,
            'is_custom_script_enabled' => $this->is_custom_script_enabled ?? false,
            'is_custom_css_enabled' => $this->is_custom_css_enabled ?? false,
            'redirection' => $redirections ?? null,
            'custom_script' => [
                'header' => json_decode($this->custom_scripts_header) ?? null,
                'body' => json_decode($this->custom_scripts_body) ?? null,
                'footer' => json_decode($this->custom_scripts_footer) ?? null,
            ],
            'custom_css' => [
                'css' => json_decode($this->custom_css) ?? null,
            ],
        ];
    }
}
