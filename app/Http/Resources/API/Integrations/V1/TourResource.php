<?php

namespace App\Http\Resources\API\Integrations\V1;

use App\Models\Widget\AltitudeChartConfig;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TourResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $tripDefaultPrice = $this->prices->where('is_default', 1)->first();
        $galleries = $this->getGalleryImages($this);
        $multiPackagePricing = $this->getMultiPackagePricing($tripDefaultPrice);
        // $groupDiscounts = $this->getGroupDiscounts();
        $tripGroupSizeTitles = optional($this->prices->first())->groupSizeTitles() ?? [];
        $includeExcludes = $this->formatIncludeExcludes();
        $hasIncludeExcludes = $includeExcludes &&
            (
                $this->listHasItems($includeExcludes['includes_list'] ?? null) ||
                $this->listHasItems($includeExcludes['excludes_list'] ?? null)
            );

        return [
            'slug'                 => $this->slug,
            'title'                => $this->name,
            'type'                 => $this->type,
            'duration_type'        => $this->duration_type,
            'duration_value_day'   => $this->duration_value_day,
            'hours'                => $this->hours,
            'minutes'              => $this->minutes,
            'description'          => $this->description ? editorNodeToJson($this->description) : null,
            'excerpt'              => $this->excerpt,
            'age_range'            => $this->age_range,
            'itinerary_title'      => $this->itinerary_title,
            'itineraries'          => $this->itineraries->map(fn($item) => $this->formatItinerary($item)),
            'pricing'              => $this->formatPricing($tripDefaultPrice),
            'multiPackagePricing'  => $multiPackagePricing,
            'hasIncludeExcludes'   => $hasIncludeExcludes,
            'includeExcludes'      => $includeExcludes,
            'faq_section_title'    => $this->faq_section_title,
            'faqs'                 => $this->faqFormat($this->faqs),
            'other_info'           => $this->other_info ? editorNodeToJson($this->other_info) : null,
            'galleries'            => collect($galleries)->map(fn($gallery) => $this->formatGallery($gallery)),
            // 'groupDiscounts'       => $groupDiscounts,
            'cutOfDetail'          => $this->formatCutOfDetail(),
            'difficulty_level'     => $this->formatDifficultyLevel(),
            'group_size_titles'    => $tripGroupSizeTitles,
            'custom_booking_link'  => $this->formatCustomBookingLink(),
            'rating_reviews'       => $this->ratingReviews?->map(fn($item) => [
                    "type" => $item->type,
                    "username" => $item->user->name ?? null,
                    "rating" => $item->rating ?? null,
                    "title" => $item->title ?? null,
                    "description" => $item->description ?? null,
                    "user_avatar" => $item->user_avatar ?? null,
                    "review_time" => $item->review_time ? Carbon::parse($item->review_time)->format('Y-m-d H:i:s') : null,
            ]),
            'show_review'          => $this->show_review,
            'tour_label'           => $this->tour_label,
            'customCategory'       => $this->customCategory->groupBy('customTourCategory.title'),
            'custom_tour_data'     => $this->customTourTabs?->map(function ($item) {
                return [
                    'title' => $item->tourTab->name,
                    'description' => $item->description ? editorNodeToJson($item->description) : null,
                ];
            }) ?? [],
            'altitude_charts'      => $this->getAltitudeChart(),
            'altitude_chart_desc'  => $this->altitude_chart_desc,
        ];
    }

    protected function getAltitudeChart()
    {
        $altitudeChartConfigs = AltitudeChartConfig::select('position', 'theme_color', 'altitude_unit')
            ->where(['agency_id' => $this->agency_id, 'is_enabled' => true])
            ->first();

        if (!$altitudeChartConfigs) {
            return [];
        }

        $altitudeCharts = $this->altitudeCharts;

        // Group altitude chart locations by day using collection methods
        $dayGroups = collect($altitudeCharts)
            ->filter(fn($chart) => !empty($chart->locations))
            ->flatMap(function ($chart) {
                $day = $chart->itinerary->day;
                $trekInfos = collect($chart->itinerary->infos);
                $trekDistance = $trekInfos->firstWhere('itineraryInfo.slug', 'trek-distance')?->value ?? '';
                $trekDuration = $trekInfos->firstWhere('itineraryInfo.slug', 'trek-duration')?->value ?? '';

                return collect($chart->locations)->map(function ($location) use ($day, $trekDistance, $trekDuration) {
                    return [
                        'day'         => $day,
                        'location'    => $location,
                        'trekDistance'=> $trekDistance,
                        'trekDuration'=> $trekDuration
                    ];
                });
            })
            ->groupBy('day');

        // Map altitude chart data using collection methods
        $mappedAltitudeChart = $dayGroups->flatMap(function ($locations, $day) {
            $singleLocation = count($locations) === 1;
            return collect($locations)->filter(function ($item) {
                return !empty($item['location']['name']);
            })->map(function ($item) use ($day, $singleLocation) {
                $location = $item['location'];
                $xLabel = $this->type === 'single day'
                    ? ($singleLocation ? "{$day}" : "{$day} {$location['name']}")
                    : ($singleLocation ? "Day {$day}" : "Day {$day} {$location['name']}");
                return [
                    'x'        => $xLabel,
                    'y'        => $location['altitude'],
                    'place'    => $location['name'],
                    'duration' => $item['trekDuration'],
                    'distance' => $item['trekDistance'],
                ];
            });
        })->values();

        return [
            'config'         => $altitudeChartConfigs,
            'altitudeChart'  => $mappedAltitudeChart
        ];
    }

    // --- Feature: Pricing & Discounts ---

    protected function getGroupDiscounts()
    {
        if ($this->package_type === 'single' && $this->prices && $this->prices->isNotEmpty()) {
            return $this->getSinglePackageGroupDiscounts();
        } elseif ($this->prices && $this->prices->isNotEmpty()) {
            return $this->getMultiPackageGroupDiscounts();
        }
        return [];
    }

    protected function getSinglePackageGroupDiscounts()
    {
        return $this->prices
            ->filter(fn($price) => $price->groupDiscounts->isNotEmpty() && $price->TripPriceCategory)
            ->mapWithKeys(function ($price) {
                $categoryLabel = $price->TripPriceCategory->label;
                $discounts = $price->groupDiscounts
                    ->where('is_active', true)
                    ->map(fn($groupDiscount) => [
                        'min_person' => $groupDiscount->min_person,
                        'max_person' => $groupDiscount->max_person,
                        'price'      => $groupDiscount->price,
                        'group_name' => $groupDiscount->group_name,
                    ])->values();
                return [$categoryLabel => $discounts];
            })
            ->toArray();
    }

    protected function getMultiPackageGroupDiscounts()
    {
        $groupDiscounts = [];

        $this->prices
            ->filter(fn($price) =>
                $price->groupDiscounts->isNotEmpty()
                && $price->tripPackage
                && $price->tripPriceCategory
            )
            ->each(function ($price) use (&$groupDiscounts) {
                $packageSlug = $price->tripPackage->slug;
                $categoryLabel = $price->tripPriceCategory->label;

                $groupDiscounts[$packageSlug][$categoryLabel] = $price->groupDiscounts
                    ->where('is_active', true)
                    ->map(fn($groupDiscount) => [
                        'min_person' => $groupDiscount->min_person,
                        'max_person' => $groupDiscount->max_person,
                        'price'      => $groupDiscount->price,
                        'group_name' => $groupDiscount->group_name,
                    ])->values();
            });

        return $groupDiscounts;
    }

    protected function getMultiPackagePricing($tripDefaultPrice)
    {
        $multiPackagePricing = [];

        if ($this->prices && $this->prices->isNotEmpty()) {
            $this->prices
                ->filter(fn($price) => $price->tripPackage && $price->tripPriceCategory)
                ->each(function ($price) use (&$multiPackagePricing, $tripDefaultPrice) {
                    if (
                        $price->trip_price_category_id &&
                        $tripDefaultPrice &&
                        $tripDefaultPrice->trip_price_category_id &&
                        $price->trip_price_category_id == $tripDefaultPrice->trip_price_category_id
                    ) {
                        $packageSlug = $price->tripPackage->slug;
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

        return $multiPackagePricing;
    }

    protected function formatPricing($tripDefaultPrice)
    {
        return [
            'starting_price'      => $tripDefaultPrice?->crossed_price ?? $tripDefaultPrice?->selling_price,
            'discount_price'      => $tripDefaultPrice?->selling_price,
            'discount_percentage' => ($tripDefaultPrice && $tripDefaultPrice->crossed_price && $tripDefaultPrice->selling_price)
                ? round(($tripDefaultPrice->crossed_price - $tripDefaultPrice->selling_price) / $tripDefaultPrice->crossed_price * 100)
                : 0,
            'categoryLabel'       => $tripDefaultPrice?->TripPriceCategory->label,
        ];
    }

    // --- Feature: Itinerary ---

    protected function formatItinerary($item)
    {
        return [
            'title'         => $item->title,
            'day'           => $item->day,
            'description'   => $item->description ? editorNodeToJson($item->description) : null,
            'images'        => $item->galleries?->map(fn($gallery) => [
                'image'         => $gallery->image ? $this->getFullStorageImagePath($gallery->full_path) : null,
                'image_title'   => $gallery->title,
                'image_caption' => $gallery->caption,
                'image_width'   => $gallery->width,
                'image_height'  => $gallery->height,
            ]),
            'accommodation' => $item->accommodation,
            'meals'         => $item->meals?->pluck('name'),
            'infos'         => $item->infos?->map(fn($info) => [
                'name'  => $info->itineraryInfo->name,
                'slug'  => $info->itineraryInfo->slug,
                'icon'  => $info->itineraryInfo->icon,
                'value' => $info->value,
            ]),
        ];
    }

    // --- Feature: Include/Exclude ---

    protected function formatIncludeExcludes()
    {
        if (!$this->include_excludes) {
            return null;
        }

        return [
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
        ];
    }

    /**
     * Checks if the given list (JSON string or array) has items.
     * Handles both string and array input to avoid TypeError in json_decode.
     */
    protected function listHasItems($listJson): bool
    {
        if (!$listJson) {
            return false;
        }

        // If already an array/object, use as is. If string, decode.
        if (is_string($listJson)) {
            $list = json_decode($listJson);
        } elseif (is_array($listJson) || is_object($listJson)) {
            $list = $listJson;
        } else {
            return false;
        }

        if (!$list || !isset($list->blocks)) {
            // If $list is array, try to convert to object for ->blocks access
            if (is_array($list) && isset($list['blocks'])) {
                $list = (object)$list;
            } else {
                return false;
            }
        }

        $blocks = is_array($list->blocks) ? $list->blocks : (array)$list->blocks;

        $allItems = collect($blocks)
            ->filter(fn($block) =>
                isset($block->type)
                && in_array($block->type, ['unorderedList', 'orderedList'])
                && isset($block->data->items)
            )
            ->flatMap(fn($block) => $block->data->items)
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

    protected function predefinedInclusions()
    {
        $items = $this->predefinedIncludes?->pluck('title')->toArray() ?? [];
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

    // --- Feature: Gallery ---

    protected function getGalleryImages($trip)
    {
        $tripGallery = $trip->galleries->map(function ($item) {
            return [
                'id'               => $item->id,
                'image'            => $item->image ? $item->full_path : null,
                'image_title'      => $item->title,
                'image_caption'    => $item->caption,
                'image_width'      => $item->width,
                'image_height'     => $item->height,
                'thumbnail_image'  => data_get($item, 'pivot.thumbnail_path') ?: ($item->image ? $item->full_path : null),
                'mobile_thumbnail' => $item->mobile_thumbnail ?? null,
            ];
        });

        $itineraryGallery = $trip->itineraries
            ->flatMap(function ($itinerary) {
                return $itinerary->galleries->map(function ($gallery) {
                    return [
                        'id'               => $gallery->id,
                        'image'            => $gallery->image ? $gallery->full_path : null,
                        'image_title'      => $gallery->title,
                        'image_caption'    => $gallery->caption,
                        'image_width'      => $gallery->width,
                        'image_height'     => $gallery->height,
                        'thumbnail_image'  => data_get($gallery, 'pivot.thumbnail_path') ?: ($gallery->image ? $gallery->full_path : null),
                        'mobile_thumbnail' => $gallery->mobile_thumbnail ?? null,
                    ];
                });
            });

        $galleries = $tripGallery->isNotEmpty()
            ? $tripGallery->merge($itineraryGallery)
            : $itineraryGallery;

        return $galleries->unique('id');
    }

    protected function formatGallery($gallery)
    {
        return [
            'image'            => $gallery['image'] ?? null,
            'image_title'      => $gallery['image_title'] ?? null,
            'image_caption'    => $gallery['image_caption'] ?? null,
            'image_width'      => $gallery['image_width'] ?? null,
            'image_height'     => $gallery['image_height'] ?? null,
            'thumbnail_image'  => $gallery['thumbnail_image'] ?? null,
            'mobile_thumbnail' => $gallery['mobile_thumbnail'] ?? null,
        ];
    }

    protected function getFullStorageImagePath($path)
    {
        // Implement this based on your storage setup if needed
        return $path;
    }

    // --- Feature: FAQ ---

    protected function faqFormat($faqs)
    {
        $formattedFaqs = [];
        $isLastItemChild = false;

        collect($faqs)->each(function ($faqItem, $i) use (&$formattedFaqs, &$isLastItemChild, $faqs) {
            $faq = $faqItem->faq ?? null;
            if ($faq && $faq->type === 'faq') {
                if ($i === 0) {
                    $formattedFaqs[] = $this->formatFaq($faq);
                } else {
                    $prevFaq = $faqs[$i - 1]->faq ?? null;
                    if ($prevFaq && $prevFaq->type === 'subtitle') {
                        $isLastItemChild = true;
                        $this->addChildFaq($formattedFaqs, $faq);
                    } elseif ($isLastItemChild) {
                        $this->addChildFaq($formattedFaqs, $faq);
                    } else {
                        $formattedFaqs[] = $this->formatFaq($faq);
                    }
                }
            } elseif ($faq) {
                $formattedFaqs[] = $this->formatFaq($faq);
            }
        });

        return $formattedFaqs;
    }

    protected function formatFaq($faq)
    {
        return [
            'title'       => $faq->title,
            'description' => $faq->description ? editorNodeToJson($faq->description) : null,
            'type'        => $faq->type,
            'child'       => [],
        ];
    }

    protected function addChildFaq(&$formattedFaqs, $faq)
    {
        $lastKey = array_key_last($formattedFaqs);
        if ($lastKey !== null) {
            $formattedFaqs[$lastKey]['child'][] = [
                'title'       => $faq->title,
                'description' => $faq->description ? editorNodeToJson($faq->description) : null,
                'type'        => $faq->type,
            ];
        }
    }

    // --- Feature: Miscellaneous ---

    protected function formatCutOfDetail()
    {
        if ($this->cutOfDetail && $this->cutOfDetail->cutoff_time) {
            return [
                'cutoff_time' => $this->cutOfDetail->cutoff_time,
                'cutoff_type' => $this->cutOfDetail->cutoff_type,
            ];
        }
        return null;
    }

    protected function formatDifficultyLevel()
    {
        if (!$this->difficultyLevel) {
            return null;
        }
        return [
            'title'       => $this->difficultyLevel->title,
            'slug'        => $this->difficultyLevel->slug,
            'icon'        => $this->difficultyLevel->icon,
            'description' => $this->difficultyLevel->description ? editorNodeToJson($this->difficultyLevel->description) : null,
        ];
    }

    protected function formatCustomBookingLink()
    {
        if (!$this->customBookingLink) {
            return null;
        }
        return [
            'enabled'         => $this->customBookingLink->enabled,
            'type'            => $this->customBookingLink->type,
            'open_in_new_tab' => $this->customBookingLink->open_in_new_tab,
            'html_code'       => $this->customBookingLink->html_code,
        ];
    }
}
