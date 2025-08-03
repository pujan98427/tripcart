<?php

namespace App\Http\Resources\API\Integrations\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TourResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $tripDefaultPrice = $this->prices->where('is_default', 1)->first();
        $galleries = $this->getGalleryImages($this);
        $multiPackagePricing = [];
        $groupDiscounts = [];

        if ($this->package_type === 'single') {
            if ($this->prices && $this->prices->count() > 0) {
                foreach ($this->prices as $price) {
                    if ($price->groupDiscounts->count() > 0 && $price->TripPriceCategory) {
                        $categoryLabel = $price->TripPriceCategory->label;
                        $groupDiscounts[$categoryLabel] = $price->groupDiscounts
                            ->filter(fn($groupDiscount) => $groupDiscount->is_active)
                            ->map(function ($groupDiscount) {
                                return [
                                    'min_person' => $groupDiscount->min_person,
                                    'max_person' => $groupDiscount->max_person,
                                    'price'      => $groupDiscount->price,
                                    'group_name' => $groupDiscount->group_name,
                                ];
                            })->values();
                    }
                }
            }
        } else {
            if ($this->prices && $this->prices->count() > 0) {
                foreach ($this->prices as $price) {
                    if ($price->groupDiscounts->count() > 0 && $price->tripPackage && $price->tripPriceCategory) {
                        $packageSlug = $price->tripPackage->slug;
                        $categoryLabel = $price->tripPriceCategory->label;

                        if (!isset($groupDiscounts[$packageSlug])) {
                            $groupDiscounts[$packageSlug] = [];
                        }

                        $groupDiscounts[$packageSlug][$categoryLabel] = $price->groupDiscounts
                            ->filter(fn($groupDiscount) => $groupDiscount->is_active)
                            ->map(function ($groupDiscount) {
                                return [
                                    'min_person' => $groupDiscount->min_person,
                                    'max_person' => $groupDiscount->max_person,
                                    'price'      => $groupDiscount->price,
                                    'group_name' => $groupDiscount->group_name,
                                ];
                            })->values();

                        if (
                            $price && $price->trip_price_category_id &&
                            $tripDefaultPrice && $tripDefaultPrice->trip_price_category_id &&
                            $price->trip_price_category_id == $tripDefaultPrice->trip_price_category_id
                        ) {
                            $multiPackagePricing[$packageSlug] = [
                                'starting_price'      => $price->crossed_price ?? $price->selling_price,
                                'discount_price'      => $price->selling_price,
                                'discount_percentage' => $price->crossed_price && $price->selling_price
                                    ? round(($price->crossed_price - $price->selling_price) / $price->crossed_price * 100)
                                    : 0
                            ];
                        }
                    }
                }
            }
        }

        $trip_group_size_titles = $this->prices->first() ? $this->prices->first()->groupSizeTitles() : [];
        $includeExcludes = $this->include_excludes ? [
            'includes_title' => $this->include_excludes->includes_title ?? ($this->listHasItems($this->include_excludes->includes_list) ? 'Includes' : null),
            'includes_list'  => $this->inclusion_type == 'custom' ? $this->include_excludes->includes_list : $this->predefinedInclusions(),
            'excludes_title' => $this->include_excludes->excludes_title ?? ($this->listHasItems($this->include_excludes->excludes_list) ? 'Excludes' : null),
            'excludes_list'  => $this->exclude_type == 'custom' ? $this->include_excludes->excludes_list : $this->predefinedExclusions(),
        ] : null;
        $hasIncludeExcludes = $includeExcludes && ($this->listHasItems($includeExcludes['includes_list']) || $this->listHasItems($includeExcludes['excludes_list']));

        return [
            'slug'               => $this->slug,
            'name'               => $this->name,
            'type'               => $this->type,
            'duration_type'      => $this->duration_type,
            'duration_value_day' => $this->duration_value_day,
            'hours'              => $this->hours,
            'minutes'            => $this->minutes,
            'title'              => $this->name,
            'description' => $this->description ? editorNodeToJson($this->description) : null,
            'excerpt'            => $this->excerpt,
            'age_range'          => $this->age_range,
            'itinerary_title'    => $this->itinerary_title,
            'itineraries'        => $this->itineraries->map(function ($item) {
                $infos = null;
                if ($item->infos) {
                    $infos = $item->infos->map(function ($info) {
                        return [
                            'name'  => $info->itineraryInfo->name,
                            'slug'  => $info->itineraryInfo->slug,
                            'icon'  => $info->itineraryInfo->icon,
                            'value' => $info->value
                        ];
                    });
                }
                return [
                    'title'         => $item->title,
                    'day'           => $item->day,
                    'description'   => $item->description ? editorNodeToJson($item->description) : null,
                    'images'        => $item->galleries ? $item->galleries->map(function ($gallery) {
                        return [
                            'image'         => $gallery->image ? $this->getFullStorageImagePath($gallery->full_path) : null,
                            'image_title'   => $gallery->title,
                            'image_caption' => $gallery->caption,
                            'image_width'   => $gallery->width,
                            'image_height'  => $gallery->height
                        ];
                    }) : null,
                    'accommodation' => $item->accommodation,
                    'meals'         => $item->meals ? $item->meals->pluck('name') : null,
                    'infos'         => $infos
                ];
            }),
            'pricing' => [
                'starting_price'      => $tripDefaultPrice ? ($tripDefaultPrice->crossed_price ?? $tripDefaultPrice->selling_price) : null,
                'discount_price'      => $tripDefaultPrice ? $tripDefaultPrice->selling_price : null,
                'discount_percentage' => $tripDefaultPrice && $tripDefaultPrice->crossed_price && $tripDefaultPrice->selling_price
                    ? round(($tripDefaultPrice->crossed_price - $tripDefaultPrice->selling_price) / $tripDefaultPrice->crossed_price * 100)
                    : 0,
                'categoryLabel' => $tripDefaultPrice ? $tripDefaultPrice->TripPriceCategory->label : null,
            ],
            'multiPackagePricing' => $multiPackagePricing ?? [],
            'hasIncludeExcludes'  => $hasIncludeExcludes,
            'includeExcludes'     => $includeExcludes,
            'faq_section_title'   => $this->faq_section_title,
            'faqs'                => $this->faqFormat($this->faqs),
            'other_info'          => $this->other_info,
            'galleries' => collect($galleries)->map(function ($gallery) {
                return [
                    'image'            => $gallery['image'] ?? null,
                    'image_title'      => $gallery['image_title'] ?? null,
                    'image_caption'    => $gallery['image_caption'] ?? null,
                    'image_width'      => $gallery['image_width'] ?? null,
                    'image_height'     => $gallery['image_height'] ?? null,
                    'thumbnail_image'  => $gallery['thumbnail_image'] ?? null,
                    'mobile_thumbnail' => $gallery['mobile_thumbnail'] ?? null,
                ];
            }),
            'groupDiscounts'      => $groupDiscounts,
            'cutOfDetail'         => $this->cutOfDetail && $this->cutOfDetail->cutoff_time?[
                'cutoff_time' => $this->cutOfDetail->cutoff_time,
                'cutoff_type' => $this->cutOfDetail->cutoff_type,
            ]:null,
            'difficulty_level'    => $this->difficultyLevel?[
                'title' => $this->difficultyLevel->title,
                'slug' => $this->difficultyLevel->slug,
                'icon' => $this->difficultyLevel->icon,
                'description' => $this->difficultyLevel->description,
            ]:null,
            'group_size_titles'   => $trip_group_size_titles,
            'custom_booking_link' => $this->customBookingLink?[
                'enabled' => $this->customBookingLink->enabled,
                'type' => $this->customBookingLink->type,
                'open_in_new_tab' => $this->customBookingLink->open_in_new_tab,
                'html_code' => $this->customBookingLink->html_code,
            ] : null,
            'rating_reviews'      => $this->ratingReviews,
            'show_review'         => $this->show_review,
            'tour_label'          => $this->tour_label,
            'altitude_chart_desc' => $this->altitude_chart_desc,
            'customCategory'      => $this->customCategory->groupBy('customTourCategory.title'),
        ];
    }

    protected function getGalleryImages($trip)
    {
        $trip_gallery = $trip->galleries->map(function ($item) {
            $thumbnail_image = null;
            if (data_get($item, 'pivot.thumbnail_path')) {
                $thumbnail_image = $item->pivot->thumbnail_path;
            } else {
                if ($item->image) {
                    $thumbnail_image = $item->full_path;
                }
            }

            $mobileThumbnail = null;
            if ($item->mobile_thumbnail) {
                $mobileThumbnail = $item->mobile_thumbnail;
            }
            return [
                'id'               => $item->id,
                'image'            => $item->image ? $item->full_path : null,
                'image_title'      => $item->title,
                'image_caption'    => $item->caption,
                'image_width'      => $item->width,
                'image_height'     => $item->height,
                'thumbnail_image'  => $thumbnail_image,
                'mobile_thumbnail' => $mobileThumbnail,
            ];
        });
        $itinerary_gallery = collect([]);
        foreach ($trip->itineraries as $itinerary) {
            foreach ($itinerary->galleries as $gallery) {
                $thumbnail_image = null;
                if (data_get($gallery, 'pivot.thumbnail_path')) {
                    $thumbnail_image = $gallery->pivot->thumbnail_path;
                } else {
                    if ($gallery->image) {
                        $thumbnail_image = $gallery->full_path;
                    }
                }
                $mobileThumbnail = null;
                if ($gallery->mobile_thumbnail) {
                    $mobileThumbnail = $gallery->mobile_thumbnail;
                }
                $itinerary_gallery->push([
                    'id'            => $gallery->id,
                    'image'         => $gallery->image ? $gallery->full_path : null,
                    'image_title'   => $gallery->title,
                    'image_caption' => $gallery->caption,
                    'image_width'   => $gallery->width,
                    'image_height'  => $gallery->height,
                    'thumbnail_image'  => $thumbnail_image,
                    'mobile_thumbnail' => $mobileThumbnail,
                ]);
            }
        }
        if (count($trip_gallery)) {
            $galleries = $trip_gallery->merge($itinerary_gallery);
        } else {
            $galleries = $itinerary_gallery;
        }
        return $galleries->unique('id');
    }

    protected function faqFormat($faqs)
    {
        $formatted_faqs     = [];
        $is_last_item_child = false;
        for ($i = 0; $i < count($faqs); $i++) {
            if ($faqs[$i]->faq && $faqs[$i]->faq?->type == 'faq') {
                if ($i === 0) {
                    $formatted_faqs[] = [
                        'title'       => $faqs[$i]->faq->title,
                        'description' => $faqs[$i]->faq->description ?: null,
                        'type'        => $faqs[$i]->faq->type,
                        'child'       => []
                    ];
                } else {
                    if ($faqs[$i - 1]->faq?->type == 'subtitle') {
                        $is_last_item_child                                         = true;
                        $formatted_faqs[array_key_last($formatted_faqs)]['child'][] = [
                            'title'       => $faqs[$i]->faq->title,
                            'description' => $faqs[$i]->faq->description ?: null,
                            'type'        => $faqs[$i]->faq->type,
                        ];
                    } elseif ($is_last_item_child) {
                        $formatted_faqs[array_key_last($formatted_faqs)]['child'][] = [
                            'title'       => $faqs[$i]->faq->title,
                            'description' => $faqs[$i]->faq->description ?: null,
                            'type'        => $faqs[$i]->faq->type,
                        ];
                    } else {
                        $formatted_faqs[] = [
                            'title'       => $faqs[$i]->faq->title,
                            'description' => $faqs[$i]->faq->description ?: null,
                            'type'        => $faqs[$i]->faq->type,
                            'child'       => []
                        ];
                    }
                }
            } else {
                if ($faqs[$i]->faq) {
                    $formatted_faqs[] = [
                        'title'       => $faqs[$i]->faq?->title,
                        'description' => $faqs[$i]->faq?->description ?: null,
                        'type'        => $faqs[$i]->faq?->type,
                        'child'       => []
                    ];
                }
            }
        }
        return $formatted_faqs;
    }

    protected function listHasItems($excludes_list): bool
    {
        $list = json_decode($excludes_list);
        if (!$list || !isset($list->blocks)) {
            return false;
        }

        $allItems = [];
        foreach ($list->blocks as $block) {
            if (isset($block->type) && ($block->type === 'unorderedList' || $block->type === 'orderedList')) {
                if (isset($block->data->items)) {
                    $allItems = array_merge($allItems, $block->data->items);
                }
            }
        }

        if (!empty($allItems)) {
            $list->blocks = [
                [
                    "id" => uniqid(),
                    "type" => "unorderedList",
                    "data" => [
                        "style" => "unordered",
                        "items" => $allItems
                    ]
                ]
            ];
            $excludes_list = json_encode($list);
        }

        return !empty($allItems);
    }

    protected function predefinedInclusions(): string
    {
        $items = $this->predefinedIncludes ? $this->predefinedIncludes->pluck('title')->toArray() : [];

        if (empty($items)) {
            return '';
        }

        return json_encode([
            "time" => now()->timestamp,
            "blocks" => [
                [
                    "id" => uniqid(),
                    "type" => "unorderedList",
                    "data" => [
                        "style" => "unordered",
                        "items" => $items
                    ]
                ]
            ],
            "version" => "2.30.6"
        ]);
    }

    protected function predefinedExclusions(): string
    {
        $items = $this->predefinedExcludes ? $this->predefinedExcludes->pluck('title')->toArray() : [];

        if (empty($items)) {
            return '';
        }

        return json_encode([
            "time" => now()->timestamp,
            "blocks" => [
                [
                    "id" => uniqid(),
                    "type" => "unorderedList",
                    "data" => [
                        "style" => "unordered",
                        "items" => $items
                    ]
                ]
            ],
            "version" => "2.30.6"
        ]);
    }

    protected function getFullStorageImagePath($path)
    {
        // You may want to implement this based on your storage setup
        return $path;
    }
}
