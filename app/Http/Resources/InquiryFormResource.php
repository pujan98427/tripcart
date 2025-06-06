<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InquiryFormResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'button_label'=> $this->button_label,
            'title'=> $this->CustomForm->title,
            'slug'=> $this->CustomForm->slug,
            'button_label_mobile'=> $this->button_label_mobile,
            'selectedInquiryButton'=> $this->selected_inquiry_button,
            'inquiryButtonLinkNewTab'=> $this->inquiry_button_link_new_tab,
            'buttonLink'=> $this->button_link,
        ];
    }
}
