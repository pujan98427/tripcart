<?php

declare(strict_types=1);

namespace App\Http\Resources\Form;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Crypt;

class CustomFormResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'slug' => $this->slug,
            'is_active' => $this->is_active,
            'button_label' => $this->button_label??"Submit",
            'form_fields' => $this->fields->map(function ($field) {
                return [
                    "label" => $field->label, "slug" => $field->slug, "type" => ['type'=>$field->type?ucfirst($field->type):'',"id"=>$field->type], "placeholder" => $field->placeholder, "hint" => $field->hint, "options" => $field->options, "description" => $field->description, "is_required" => $field->is_required, "is_active" => $field->is_active
                ];
            }),
            "form_settings"=> ["admin_notification_to_address"=> implode(',', json_decode(optional($this->settings)->admin_notification_to_address, true)), "admin_notification_subject"=> optional($this->settings)->admin_notification_subject, "from_name"=> optional($this->settings)->from_name, "from_address"=> optional($this->settings)->from_address, "reply_to"=> optional($this->settings)->reply_to, "email_subject"=> optional($this->settings)->email_subject, "email_message"=> optional($this->settings)->email_message, "confirmation_message"=> optional($this->settings)->confirmation_message ]
        ];
    }
}
