<?php

namespace App\Http\Resources\Page;

use App\Http\Resources\PageLayout\PageLayoutResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = auth()->user();
        return [
            'id' => $this->id,
            'name' => $this->name,
            'identifier' => $this->identifier,
            'layouts' => PageLayoutResource::collection($this->layouts),
            'preview_url' => route('agency.' . $this->identifier->value, ['account' => $user->agency->domain])
        ];
    }
}
