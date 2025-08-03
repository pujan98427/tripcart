<?php

namespace App\Http\Resources\API\Integrations\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

class TourResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $tripDefaultPrice = $this->prices->where('is_default', 1)->first();
        $galleries = $this->getGalleryImages($this);
        $multiPackagePricing = [];
        $groupDiscounts = [];

        // Group Discounts Calculation
        if ($this->package_type === 'single') {
            if ($this->prices && $this->prices->isNotEmpty()) {
                $groupDiscounts = $this->prices
                    ->filter(fn($price) => $price->groupDiscounts->isNotEmpty() && $price->TripPriceCategory)
                    ->mapWithKeys(function ($price) {
                        $categoryLabel = $price->TripPriceCategory->label;
                        return [
                            $categoryLabel => $price->groupDiscounts
                                ->where('is_active', true)
                                ->map(fn($groupDiscount) => [
                                    'min_person' => $groupDiscount->min_person,
                                    'max_person' => $groupDiscount->max_person,
                                    'price'      => $groupDiscount->price,
                                    'group_name' => $groupDiscount->group_name,
                                ])->values()
                        ];
                    })->toArray();
            }
        } else {
            if ($this->prices && $this->prices->isNotEmpty()) {
                $this->prices
                    ->filter(fn($price) =>
                        $price->groupDiscounts->isNotEmpty() &&
                        $price->tripPackage &&
                        $price->tripPriceCategory
                    )
                    ->each(function ($price) use (&$groupDiscounts, &$multiPackagePricing, $tripDefaultPrice) {
                        $packageSlug = $price->tripPackage->slug;
                        $categoryLabel = $price->tripPriceCategory->label;

                        if (!isset($groupDiscounts[$packageSlug])) {
                            $groupDiscounts[$packageSlug] = [];
                        }
                        $groupDiscounts[$packageSlug][$categoryLabel] = $price->groupDiscounts
                            ->where('is_active', true)
                            ->map(fn($groupDiscount) => [
                                'min_person' => $groupDiscount->min_person,
                                'max_person' => $groupDiscount->max_person,
                                'price'      => $groupDiscount->price,
                                'group_name' => $groupDiscount->group_name,
                            ])->values();

                        if (
                            $price->trip_price_category_id &&
                            $tripDefaultPrice &&
                            $tripDefaultPrice->trip_price_category_id &&
                            $price->trip_price_category_id == $tripDefaultPrice->trip_price_category_id
                        ) {
                            $multiPackagePricing[$packageSlug] = [
                                'starting_price'      => $price->crossed_price ?? $price->selling_price,
                                'discount_price'      => $price->selling_price,
                                'discount_percentage' => ($price->crossed_price && $price->selling_price)
                                    ? round(($price->crossed_price - $price->selling_price) / $price->crossed_price * 100)
                                    : 0,
                            ];
                        }
                    });
            }
        }

        $trip_group_size_titles = $this->prices->first()?->groupSizeTitles() ?? [];
        $includeExcludes = $this->include_excludes ? [
            'includes_title' => $this->include_excludes->includes_title
                ?? ($this->listHasItems($this->include_excludes->includes_list) ? 'Includes' : null),
            'includes_list'  => $this->inclusion_type === 'custom'
                ? editorNodeListToJson($this->include_excludes->includes_list)
                : $this->predefinedInclusions(),
            'excludes_title' => $this->include_excludes->excludes_title
                ?? ($this->listHasItems($this->include_excludes->excludes_list) ? 'Excludes' : null),
            'excludes_list'  => $this->exclude_type === 'custom'
                ? editorNodeListToJson($this->include_excludes->excludes_list)
                : $this->predefinedExclusions(),
        ] : null;

        $hasIncludeExcludes = $includeExcludes
            && ($this->listHasItems($includeExcludes['includes_list'] ?? null)
                || $this->listHasItems($includeExcludes['excludes_list'] ?? null));

        return [
            'slug'               => $this->slug,
            'name'               => $this->name,
            'type'               => $this->type,
            'duration_type'      => $this->duration_type,
            'duration_value_day' => $this->duration_value_day,
            'hours'              => $this->hours,
            'minutes'            => $this->minutes,
            'title'              => $this->name,
            'description'        => $this->description ? editorNodeToJson($this->description) : null,
            'excerpt'            => $this->excerpt,
            'age_range'          => $this->age_range,
            'itinerary_title'    => $this->itinerary_title,
            'itineraries'        => $this->itineraries->map(function ($item) {
                $infos = $item->infos?->map(function ($info) {
                    return [
                        'name'  => $info->itineraryInfo->name,
                        'slug'  => $info->itineraryInfo->slug,
                        'icon'  => $info->itineraryInfo->icon,
                        'value' => $info->value,
                    ];
                });

                return [
                    'title'         => $item->title,
                    'day'           => $item->day,
                    'description'   => $item->description ? editorNodeToJson($item->description) : null,
                    'images'        => $item->galleries?->map(function ($gallery) {
                        return [
                            'image'         => $gallery->image ? $this->getFullStorageImagePath($gallery->full_path) : null,
                            'image_title'   => $gallery->title,
                            'image_caption' => $gallery->caption,
                            'image_width'   => $gallery->width,
                            'image_height'  => $gallery->height,
                        ];
                    }),
                    'accommodation' => $item->accommodation,
                    'meals'         => $item->meals?->pluck('name'),
                    'infos'         => $infos,
                ];
            }),
            'pricing' => [
                'starting_price'      => $tripDefaultPrice?->crossed_price ?? $tripDefaultPrice?->selling_price,
                'discount_price'      => $tripDefaultPrice?->selling_price,
                'discount_percentage' => ($tripDefaultPrice && $tripDefaultPrice->crossed_price && $tripDefaultPrice->selling_price)
                    ? round(($tripDefaultPrice->crossed_price - $tripDefaultPrice->selling_price) / $tripDefaultPrice->crossed_price * 100)
                    : 0,
                'categoryLabel'       => $tripDefaultPrice?->TripPriceCategory->label,
            ],
            'multiPackagePricing' => $multiPackagePricing,
            'hasIncludeExcludes'  => $hasIncludeExcludes,
            'includeExcludes'     => $includeExcludes,
            'faq_section_title'   => $this->faq_section_title,
            'faqs'                => $this->faqFormat($this->faqs),
            'other_info'          => $this->other_info ? editorNodeToJson($this->other_info) : null,
            'galleries'           => collect($galleries)->map(function ($gallery) {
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
            'cutOfDetail'         => ($this->cutOfDetail && $this->cutOfDetail->cutoff_time) ? [
                'cutoff_time' => $this->cutOfDetail->cutoff_time,
                'cutoff_type' => $this->cutOfDetail->cutoff_type,
            ] : null,
            'difficulty_level'    => $this->difficultyLevel ? [
                'title'       => $this->difficultyLevel->title,
                'slug'        => $this->difficultyLevel->slug,
                'icon'        => $this->difficultyLevel->icon,
                'description' => $this->difficultyLevel->description ? editorNodeToJson($this->difficultyLevel->description) : null,
            ] : null,
            'group_size_titles'   => $trip_group_size_titles,
            'custom_booking_link' => $this->customBookingLink ? [
                'enabled'        => $this->customBookingLink->enabled,
                'type'           => $this->customBookingLink->type,
                'open_in_new_tab'=> $this->customBookingLink->open_in_new_tab,
                'html_code'      => $this->customBookingLink->html_code,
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
            $thumbnail_image = data_get($item, 'pivot.thumbnail_path') ?: ($item->image ? $item->full_path : null);
            $mobileThumbnail = $item->mobile_thumbnail ?? null;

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

        $itinerary_gallery = $trip->itineraries
            ->flatMap(function ($itinerary) {
                return $itinerary->galleries->map(function ($gallery) {
                    $thumbnail_image = data_get($gallery, 'pivot.thumbnail_path') ?: ($gallery->image ? $gallery->full_path : null);
                    $mobileThumbnail = $gallery->mobile_thumbnail ?? null;
                    return [
                        'id'               => $gallery->id,
                        'image'            => $gallery->image ? $gallery->full_path : null,
                        'image_title'      => $gallery->title,
                        'image_caption'    => $gallery->caption,
                        'image_width'      => $gallery->width,
                        'image_height'     => $gallery->height,
                        'thumbnail_image'  => $thumbnail_image,
                        'mobile_thumbnail' => $mobileThumbnail,
                    ];
                });
            });

        $galleries = $trip_gallery->isNotEmpty()
            ? $trip_gallery->merge($itinerary_gallery)
            : $itinerary_gallery;

        return $galleries->unique('id');
    }

    protected function faqFormat($faqs)
    {
        $formatted_faqs = [];
        $is_last_item_child = false;

        collect($faqs)->each(function ($faqItem, $i) use (&$formatted_faqs, &$is_last_item_child, $faqs) {
            $faq = $faqItem->faq ?? null;
            if ($faq && $faq->type === 'faq') {
                if ($i === 0) {
                    $formatted_faqs[] = [
                        'title'       => $faq->title,
                        'description' => $faq->description ? editorNodeToJson($faq->description) : null,
                        'type'        => $faq->type,
                        'child'       => [],
                    ];
                } else {
                    $prevFaq = $faqs[$i - 1]->faq ?? null;
                    if ($prevFaq && $prevFaq->type === 'subtitle') {
                        $is_last_item_child = true;
                        $formatted_faqs[array_key_last($formatted_faqs)]['child'][] = [
                            'title'       => $faq->title,
                            'description' => $faq->description ? editorNodeToJson($faq->description) : null,
                            'type'        => $faq->type,
                        ];
                    } elseif ($is_last_item_child) {
                        $formatted_faqs[array_key_last($formatted_faqs)]['child'][] = [
                            'title'       => $faq->title,
                            'description' => $faq->description ? editorNodeToJson($faq->description) : null,
                            'type'        => $faq->type,
                        ];
                    } else {
                        $formatted_faqs[] = [
                            'title'       => $faq->title,
                            'description' => $faq->description ? editorNodeToJson($faq->description) : null,
                            'type'        => $faq->type,
                            'child'       => [],
                        ];
                    }
                }
            } elseif ($faq) {
                $formatted_faqs[] = [
                    'title'       => $faq->title,
                    'description' => $faq->description ? editorNodeToJson($faq->description) : null,
                    'type'        => $faq->type,
                    'child'       => [],
                ];
            }
        });

        return $formatted_faqs;
    }

    protected function listHasItems($listJson): bool
    {
        if (!$listJson) {
            return false;
        }

        $list = json_decode($listJson);
        if (!$list || !isset($list->blocks)) {
            return false;
        }

        $allItems = collect($list->blocks)
            ->filter(function ($block) {
                return isset($block->type)
                    && in_array($block->type, ['unorderedList', 'orderedList'])
                    && isset($block->data->items);
            })
            ->flatMap(function ($block) {
                return $block->data->items;
            })
            ->all();

        if (!empty($allItems)) {
            $list->blocks = [
                [
                    "id" => uniqid(),
                    "type" => "unorderedList",
                    "data" => [
                        "style" => "unordered",
                        "items" => $allItems,
                    ],
                ],
            ];
        }

        return !empty($allItems);
    }

    protected function predefinedInclusions(): string
    {
        $items = $this->predefinedIncludes?->pluck('title')->toArray() ?? [];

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
                        "items" => $items,
                    ],
                ],
            ],
            "version" => "2.30.6",
        ]);
    }

    protected function predefinedExclusions()
    {
        $items = $this->predefinedExcludes?->pluck('title')->toArray() ?? [];

        if (empty($items)) {
            return [];
        }

        return [
            "type" => "unorderedList",
            "data" => [
                "style" => "unordered",
                "items" => $items,
            ],
        ];
    }

    protected function getFullStorageImagePath($path)
    {
        // Implement this based on your storage setup if needed
        return $path;
    }
}
