<?php

namespace App\Http\Resources\UserPageBlock;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserPageBlockResource extends JsonResource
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
            'page_id' => $this->page_id,
            'block_layout_id' => $this->block_layout_id,
            'block_layout_count' => $this->blockLayout->block->layouts->count(),
            'order' => $this->order,
            'block_id' => $this->blockLayout->block->id,
            'block_name' => $this->blockLayout->block->name,
            'block_type' => $this->blockLayout->block->type,
            'name' => $this->blockLayout->name,
            'identifier' => $this->blockLayout->identifier,
            'settings' => $this->settings,
            'layout_settings' => [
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
            "style_settings" => [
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
