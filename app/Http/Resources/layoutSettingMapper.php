<?php

namespace App\Http\Resources;

use Illuminate\Support\Collection;

class LayoutSettingMapper
{
    protected $layoutSettings;

    public function __construct($layoutSettings)
    {
        $this->layoutSettings = $layoutSettings;
    }

    /**
     * Transform the resource into an array.
     *
     * @return array
     */
    public function toArray()
    {
        return array_values($this->layoutSettings->map(function ($layoutSetting) {
            return $this->mapLayoutSetting($layoutSetting);
        })->toArray());
    }

    /**
     * Map a single layout setting to its structured array representation.
     *
     * @param mixed $layoutSetting
     * @return array
     */
    protected function mapLayoutSetting($layoutSetting)
    {
        $options = [];

        if ($layoutSetting->value === "image" && isset($layoutSetting->options->image)) {
            $image = $layoutSetting->options->image->value;

            $options = [
                'path' => optional($image)->path,
                'size' => optional($image)->size,
                'title' => optional($image)->title,
                'width' => optional($image)->width,
                'height' => optional($image)->height,
                'caption' => optional($image)->caption,
                'alt_text' => optional($image)->alt_text,
            ];
        } elseif ($layoutSetting->type === "social_network" && isset($layoutSetting->url)) {
            $options = collect($layoutSetting->url)->map(function ($url) {
                return [
                    'title' => $url->text,
                    'slug' => $url->name,
                    'url' => $url->value,
                ];
            })->toArray();
        }

        return [
            'title' => $layoutSetting->text,
            'slug' => $layoutSetting->name,
            'options' => $options,
        ];
    }
}
