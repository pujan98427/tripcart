<?php

namespace App\Http\Resources\Frontend;

use App\Enums\TripPackageType;
use App\Services\BuilderFrontendService;
use App\Services\GalleryService;
use App\Services\TripDate\DateService as TripDateService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;
use App\Traits\AgencyHomePage;

class TripResource extends JsonResource
{
    use AgencyHomePage;

    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array<string, mixed>
     * @throws \Exception
     */
    public function toArray(Request $request): array
    {
        $agency_path = $this->useAgencyHomePage();
        $tripDefaultPrice   = $this->prices->where('is_default', 1)->first();
        $galleries = $this->getGalleryImages($this, $agency_path);
        $multiPackagePricing = [];
        $groupDiscounts = [];

        if ($this->package_type == TripPackageType::SINGLE->value){
            if ($this->prices && $this->prices->count() > 0) {
                // Group discounts by price category label
                foreach ($this->prices as $price) {
                    if ($price->groupDiscounts->count() > 0 && $price->TripPriceCategory) {
                        $categoryLabel = $price->TripPriceCategory->label;
                        $groupDiscounts[$categoryLabel] = $price->groupDiscounts
                            ->filter(fn($groupDiscount) => $groupDiscount->is_active)
                            ->map(function ($groupDiscount) {
                                return [
                                    'id'         => $groupDiscount->discountable_id,
                                    'min_person' => $groupDiscount->min_person,
                                    'max_person' => $groupDiscount->max_person,
                                    'price'      => $groupDiscount->price,
                                    'group_name' => $groupDiscount->group_name,
                                ];
                            });
                    }
                }
            }
        }else{
            if ($this->prices && $this->prices->count() > 0) {
                foreach ($this->prices as $price) {
                    if ($price->groupDiscounts->count() > 0 && $price->tripPackage && $price->tripPriceCategory) {
                        $packageSlug = $price->tripPackage->slug;
                        $categoryLabel = $price->tripPriceCategory->label;

                        // Initialize package array if not exists
                        if (!isset($groupDiscounts[$packageSlug])) {
                            $groupDiscounts[$packageSlug] = [];
                        }

                        // Add group discounts for this price category
                        $groupDiscounts[$packageSlug][$categoryLabel] = $price->groupDiscounts
                            ->filter(fn($groupDiscount) => $groupDiscount->is_active)
                            ->map(function ($groupDiscount) {
                                return [
                                    'id'         => $groupDiscount->discountable_id,
                                    'min_person' => $groupDiscount->min_person,
                                    'max_person' => $groupDiscount->max_person,
                                    'price'      => $groupDiscount->price,
                                    'group_name' => $groupDiscount->group_name,
                                ];
                            });

                        // Only set pricing for default price category
                        if ($price && $price->trip_price_category_id && $tripDefaultPrice && $tripDefaultPrice->trip_price_category_id &&   $price->trip_price_category_id == $tripDefaultPrice->trip_price_category_id) {
                            $multiPackagePricing[$packageSlug] = [
                                'starting_price'      => $price->crossed_price ?? $price->selling_price,
                                'discount_price'      => $price->selling_price,
                                'discount_percentage' => $price->crossed_price && $price->selling_price ? roundOff(($price->crossed_price - $price->selling_price) / $price->crossed_price * 100) : 0
                            ];
                        }
                    }
                }
            }
        }

        $trip_date_service = $tripDefaultPrice ? TripDateService::setDuration($this->duration_value_day, $this->duration_type)
            ->setBufferTime($this->buffer_time)
            ->setTripSlug($this->slug)
            ->queryDomain($this->agency_id)
            ->setDefaultPriceCategoryId($tripDefaultPrice->trip_price_category_id)
            ->dates($this->id) : '';

        $trip_group_size_titles = $this->prices->first() ? $this->prices->first()->groupSizeTitles() : [];
        $mapGallery = ($this->map && $this->map->galleries && count($this->map->galleries)) ? $this->map->galleries[0] : null;
        $includeExcludes = $this->include_excludes ? [
                            'includes_title' => $this->include_excludes->includes_title ?? ($this->listHasItems($this->include_excludes->includes_list) ? 'Includes' : null),
                            'includes_list'  => $this->inclusion_type=='custom' ? $this->include_excludes->includes_list : $this->predefinedInclusions(),
                            'excludes_title' => $this->include_excludes->excludes_title ?? ($this->listHasItems($this->include_excludes->excludes_list) ? 'Excludes' : null),
                            'excludes_list'  => $this->exclude_type=='custom' ? $this->include_excludes->excludes_list : $this->predefinedExclusions(),
                        ]: null;
        $hasIncludeExcludes = $includeExcludes && ($this->listHasItems($includeExcludes['includes_list']) || $this->listHasItems($includeExcludes['excludes_list']));
        return [
            'id'                 => $this->id,
            'name'               => $this->name,
            'slug'               => $this->slug,
            'type'               => $this->type,
            'duration_type'      => $this->duration_type,
            'duration_value_day' => $this->duration_value_day,
            'hours'              => $this->hours,
            'minutes'            => $this->minutes,
            'title'              => $this->name,
            'description'        => $this->description,
            'excerpt'            => $this->excerpt,
            'age_range'          => $this->age_range,
            'itinerary_title'    => $this->itinerary_title,
            'itineraries'        => $this->itineraries->load("meals")->map(function ($item) {
                $infos = null;
                if($item->infos){
                    $infos = $item->infos->map(function($info){
                        return [
                            'name' => $info->itineraryInfo->name,
                            'slug' => $info->itineraryInfo->slug,
                            'icon' => $info->itineraryInfo->icon,
                            'value' => $info->value
                        ];
                    });
                }
                return [
                    'id'            => $item->id,
                    'title'         => $item->title,
                    'day'           => $item->day,
                    'description'   => $item->description ?: null,
                    'images'        => $item->galleries ? $item->galleries->map(function ($gallery) {
                        return [
                            'id'            => $gallery->id,
                            'image'         => $gallery->image ? GalleryService::getFullStorageImagePath($gallery->full_path) : null,
                            'image_title'   => $gallery->title,
                            'image_caption' => $gallery->caption,
                            'image_width'   => $gallery->width,
                            'image_height'  => $gallery->height
                        ];
                    }) : null,
                    'images_count'  => $item->galleries->count(),
                    'accommodation' => $item->accommodation,
                    'meals'         => $item->meals ? $item->meals->pluck('name') : null,
                    'infos' => $infos
                ];
            }),
            'pricing' => [
                'starting_price'      => $tripDefaultPrice ? ($tripDefaultPrice->crossed_price ?? $tripDefaultPrice->selling_price) : null,
                'discount_price'      => $tripDefaultPrice ? $tripDefaultPrice->selling_price : null,
                'discount_percentage' => $tripDefaultPrice && $tripDefaultPrice->crossed_price && $tripDefaultPrice->selling_price ? roundOff(($tripDefaultPrice->crossed_price - $tripDefaultPrice->selling_price) / $tripDefaultPrice->crossed_price * 100) : 0,
                'categoryLabel' => $tripDefaultPrice ? $tripDefaultPrice->TripPriceCategory->label : null,
            ],
            'multiPackagePricing' => $multiPackagePricing ?? [],
            'hasIncludeExcludes' => $hasIncludeExcludes,
            'includeExcludes'    => $includeExcludes,
            'faq_section_title'  => $this->faq_section_title,
            'faqs'               => $this->faqFormat($this->faqs),
            'map'                => $this->map ? [
                'title'     => $this->map->title,
                'map_type'  => $this->map->map_type,
                'iframe'    => $this->map->iframe,
                'map_image' => $mapGallery ? GalleryService::getFullStorageImagePath($mapGallery->full_path) : null,
                'map_image_width' => $mapGallery ? $mapGallery->width : null,
                'map_image_height' => $mapGallery ? $mapGallery->height : null,
            ] : null,
            'other_info'         => $this->other_info,
            'galleries'          => $galleries,
            'slide_galleries'    => $galleries->slice(0, 5),
            'groupDiscounts'     => $groupDiscounts,
            'cutOfDetail'        => $this->cutOfDetail,
            'dates'              => $trip_date_service,
            'difficulty_level'   => $this->difficultyLevel,
            'is_published'       => $this->is_published,
            'group_size_titles'  => $trip_group_size_titles,
            'custom_booking_link' => $this->customBookingLink,
            'rating_reviews'     => $this->ratingReviews,
            'show_review'        => $this->show_review,
            'tour_label'         => $this->tour_label,
            'altitude_chart_desc' => $this->altitude_chart_desc,
            'primary_trip_price_category_id' => $this->primary_trip_price_category_id,
            'customCategory'     => $this->customCategory->groupBy('customTourCategory.title'),
        ];
    }

    public function getGalleryImages($trip, $agency_path)
    {
        $trip_gallery      = $trip->galleries->map(function ($item) use ($agency_path) {

            $thumbnail_image = null;
            if (data_get($item, 'pivot.thumbnail_path')) {
                $thumbnail_image = $agency_path.'/'.($item->pivot->thumbnail_path);
            } else {
                if ($item->image) {
                    $thumbnail_image = $agency_path.'/'.$item->full_path;
                }
            }

            $mobileThumbnail = null;
            if ($item->mobile_thumbnail) {
                $mobileThumbnail = $agency_path.'/'.$item->mobile_thumbnail;
            }
            return [
                'id'               => $item->id,
                'image'            => $item->image ? $agency_path.'/'.$item->full_path : null,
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
                    $thumbnail_image = App::Environment() === 'local' ? asset($gallery->pivot->thumbnail_path) : secure_asset($gallery->pivot->thumbnail_path);
                } else {
                    if ($gallery->image) {
                        $thumbnail_image = GalleryService::getFullStorageImagePath($gallery->full_path);
                    }
                }
                $mobileThumbnail = null;
                if ($gallery->mobile_thumbnail) {
                    $mobileThumbnail = BuilderFrontendService::getImageSrcBasedOnEnv($gallery->mobile_thumbnail);
                }
                $itinerary_gallery->push([
                    'id'            => $gallery->id,
                    'image'         => $gallery->image ? GalleryService::getFullStorageImagePath($gallery->full_path) : null,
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
        return $galleries->unique();
    }

    public function faqFormat($faqs)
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

    /**
     * @param $excludes_list
     * check if list has items
     * @return bool
     */
    private function listHasItems($excludes_list): bool
    {
        $list = json_decode($excludes_list);
        if (!$list || !isset($list->blocks)) {
            return false;
        }


        // Combine all list items into a single array
        $allItems = [];
        foreach ($list->blocks as $block) {
            if (isset($block->type) && ($block->type === 'unorderedList' || $block->type === 'orderedList')) {
                if (isset($block->data->items)) {
                    $allItems = array_merge($allItems, $block->data->items);
                }
            }
        }


        // Create a new single list block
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
    private function predefinedInclusions(): string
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

    private function predefinedExclusions(): string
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
 }

