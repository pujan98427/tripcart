<?php

namespace App\Http\Resources;

use App\Models\BlogPage;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeadResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name'          => $this->name,
            'email'         => $this->email,
            'slug'          => $this->slug,
            'page_title'    => $this->pageable->name ?? $this->pageable->title,
            'page_id'       => $this->pageable->id,
            'page_url'      => $this->getPageUrl($this->pageable),
            'date'          => $this->date->format('M d, Y'),
            'other_details' => json_decode($this->other_details),
            'custom_form'   => $this->customForm->title,
        ];
    }

    private function getPageUrl($page): string
    {
       if ($page instanceof Trip) {
           return userAgency()->seo->trip.'/'.$page->slug;
       }else{
           if ($page instanceof BlogPage) {
               if ($page->parent_id) {
                   return $page->parent->slug . '/' . $page->slug;
               }else{
                   return $page->slug;
               }
           }else{
               return $page->slug;
           }
       }
    }
}
