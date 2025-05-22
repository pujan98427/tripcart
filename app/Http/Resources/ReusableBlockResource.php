<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReusableBlockResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'title'        => $this->title,
            'slug'         => $this->slug,
            'published'    => (bool) $this->published,
            'sync_content' => (bool) $this->sync_content,
            'content'      => is_string($this->content) ? json_decode($this->content) : $this->content,
            'created_at'   => $this->created_at->format("d M, Y"),
        ];
    }
}
