<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SeoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'trip' => $this->trip,
            'destination' => $this->destination,
            'activity' => $this->activity,
            'post_category' => $this->post_category,
            'post' => $this->post,
            'page' => $this->blog_page,
            'is_breadcrumb_enabled' => $this->is_breadcrumb_enabled ? true : false,
            'breadcrumb_separator' => $this->breadcrumb_separator,
            'homepage_label' => $this->homepage_label,
            'is_trip_schema_enabled' => $this->is_trip_schema_enabled ? true : false,
            'is_post_schema_enabled' => $this->is_post_schema_enabled ? true : false,
            'is_faq_schema_enabled' => $this->is_faq_schema_enabled ? true : false,
        ];
    }
}
