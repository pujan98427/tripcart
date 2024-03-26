<?php

namespace App\Http\Resources\Block;

use App\Http\Resources\BlockLayout\BlockLayoutResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlockResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'name' => $this->name,
            'layouts' => BlockLayoutResource::collection($this->layouts),
            'layout_settings'=>[
                "selection_option" => [
                    [
                        "text" => "Banner Type",
                        "options" => [
                            "image" => ["text" => "Image", "value" => null],
                            "video" => ["text" => "Video", "value" => null]
                        ]
                    ]
                ],
                "text" => [
                    ["text" => "Title", "value" => null],
                    ["text" => "Button Label", "value" => null],
                    ["text" => "Button URL", "value" => null]
                ],
                "description" => [
                    ["text" => "Description", "value" => null]
                ],
                "toggle_switch" => [
                    [
                        "text" => "Show Trip Search",
                        "value" => null,
                        "description" => "Enable this option to show the trip search"
                    ]
                ]
            ],
            "style_settings"=>[
                "selection_option" => [
                    [
                        "text" => "Alignment",
                        "name" => "alignment",
                        "value" => null,
                        "options" => [
                            "left" => ["text" => "Left", "value" => null],
                            "center" => ["text" => "Center", "value" => null],
                            "right" => ["text" => "Right", "value" => null]
                        ]
                    ]
                ],
                "slider" => [
                    [
                        "text" => "Font Size",
                        "options" => [
                            "title" => ["text" => "Title", "value" => null],
                            "description" => ["text" => "Description", "value" => null]
                        ]
                    ]
                ]
            ]
        ];
    }
}
