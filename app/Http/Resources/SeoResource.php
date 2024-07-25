<?php

namespace App\Http\Resources;

use App\Models\SeoDetail;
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
        $data = [
            'id'                     => $this->id,
            'trip'                   => $this->trip,
            'destination'            => $this->destination,
            'activity'               => $this->activity,
            'post_category'          => $this->post_category,
            'post'                   => $this->post,
            'page'                   => $this->blog_page,
            'is_breadcrumb_enabled'  => $this->is_breadcrumb_enabled ? true : false,
            'breadcrumb_separator'   => $this->breadcrumb_separator,
            'homepage_label'         => $this->homepage_label,
            'is_trip_schema_enabled' => $this->is_trip_schema_enabled ? true : false,
            'is_post_schema_enabled' => $this->is_post_schema_enabled ? true : false,
            'is_faq_schema_enabled'  => $this->is_faq_schema_enabled ? true : false,
        ];


        if (request("seoPageTypeIdentifier")) {
            $seoDetail = SeoDetail::query()
                ->join("seo_page_types", "seo_page_types.id", "=", "seo_details.seo_page_type_id")
                ->where("seo_id", $this->id)
                ->where("seo_page_types.identifier", request("seoPageTypeIdentifier"))
                ->select("seo_details.id", "seo_details.title", "seo_details.description")
                ->first();

            $data['detail_title']       = $seoDetail->title ?? null;
//            $data['detail_description'] = $seoDetail->description ?? null;
            $data['detail_description'] = json_decode($seoDetail->description ?? null, true);
        }

        return $data;
    }
}
