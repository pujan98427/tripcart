<?php

declare(strict_types=1);

namespace App\Http\Controllers\PageSocialSeoSetting;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageSocialSeoSetting\PageSocialSeoSettingRequest;
use App\Http\Resources\PageSocialSettingResource\PageSocialSeoSettingResource;
use App\Models\BlogPage;
use App\Models\PageSocialSeoSetting;
use App\Models\Post;
use App\Models\Trip;
use App\Response\ApiResponse;
use App\Services\PageSocialSeoSetting\PageSocialSeoSettingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PageSocialSeoSettingController extends Controller
{
    public function __construct(private readonly PageSocialSeoSettingService $pageSocialSeoSettingService) {}

    public function store(PageSocialSeoSettingRequest $request): JsonResponse
    {
        return ApiResponse::success(
            PageSocialSeoSettingResource::make(
                $this->pageSocialSeoSettingService->updateOrCreate($request->validated())
            )->resolve(),
            'SEO Setting saved successfully'
        );
    }

    public function focusKeyword(Request $request, $pageType, $pageId)
    {
        try {
            if ($request->has('keywords')) {
                switch (strtolower(trim($pageType))) {
                    case 'post':
                        Post::where('id', $pageId)->update(['focus_keywords' => $request->keywords]);
                        break;
                    case 'page':
                        BlogPage::where('id', $pageId)->update(['focus_keywords' => $request->keywords]);
                        break;
                    case 'trip':
                        Trip::where('id', $pageId)->update(['focus_keywords' => $request->keywords]);
                        break;
                    default:
                        break;
                }
                return ApiResponse::success([], "Focus keyword saved successfully.");
            }
            return ApiResponse::error([], "Focus keyword not saved");
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    public function tripDetails($tripID)
    {
        try {
            $tour = Trip::select('id', 'description', 'other_info')->with(["galleries", "include_excludes" => function ($query) {
                $query->select('trip_id', 'includes_list', 'excludes_list');
            }, "faqs.faq" => function ($query) {
                $query->select('id', 'description');
            }, 'itineraries.galleries', "map.galleries"])->find($tripID);
            if ($tour) {
                $include_excludes = optional($tour->include_excludes);
                $galleries = optional($tour->galleries)->map(function ($gallery) {
                    return [
                        "id"=> 'img-' . rand(0, 9999),
                        "type"=> "image",
                        "data"=> [
                            "url"=> $gallery->full_path,
                            "caption"=> $gallery->caption,
                            "alt"=> $gallery->alt_text,
                            "width"=> $gallery->width,
                            "height"=> $gallery->height,
                        ]
                    ];
                })??[];
                $itinerary_galleries = optional($tour->itineraries)->flatMap(function ($itinerary) {
                    return optional($itinerary->galleries)->map(function ($gallery) {
                        return [
                            "id"=> 'img-' . rand(0, 9999),
                            "type"=> "image",
                            "data"=> [
                                "url"=> $gallery->full_path,
                                "caption"=> $gallery->caption,
                                "alt"=> $gallery->alt_text,
                                "width"=> $gallery->width,
                                "height"=> $gallery->height,
                            ]
                        ];
                    });
                })??[];
                $mapImage = optional(optional($tour->map)->galleries)->map(function ($gallery) {
                    return [
                        "id"=> 'img-' . rand(0, 9999),
                        "type"=> "image",
                        "data"=> [
                            "url"=> $gallery->full_path,
                            "caption"=> $gallery->caption,
                            "alt"=> $gallery->alt_text,
                            "width"=> $gallery->width,
                            "height"=> $gallery->height,
                        ]
                    ];
                })??[];
                $mapBlocks = function ($blocks) {
                    return collect($blocks)->map(function ($block) {
                        if ($block->type === 'nestedList') {
                            return [
                                'id' => 'list-' . rand(0, 9999),
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => implode(', ', collect($block->data->items)->pluck('content')->toArray())
                                ]
                            ];
                        } else if ($block->type === 'unorderedList') {
                            return [
                                'id' => $block->id,
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => implode(', ', $block->data->items)
                                ]
                            ];
                        } else if ($block->type === 'checklist') {
                            return [
                                'id' => $block->id,
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => implode(', ', collect($block->data->items)->pluck('text')->toArray())
                                ]
                            ];
                        } else if ($block->type === 'quote') {
                            return [
                                'id' => $block->id,
                                'type' => 'paragraph',
                                'data' => [
                                    'text' => $block->data->text
                                ]
                            ];
                        }
                        return $block;
                    });
                };
                return ApiResponse::success([
                    'description' => $tour->description ? $mapBlocks(optional(json_decode($tour->description))->blocks) : [],
                    'other_info' => $tour->other_info ? $mapBlocks(optional(json_decode($tour->other_info))->blocks) : [],
                    'itineraries' => $tour->itineraries ? $mapBlocks(optional($tour->itineraries)->flatMap(function ($itinerary) {
                        return $itinerary->description ? optional(json_decode($itinerary->description))->blocks : [];
                    })->toArray()) : [],
                    'includes' => $include_excludes->includes_list ? $mapBlocks(optional(json_decode($include_excludes->includes_list))->blocks) : [],
                    'excludes' => $include_excludes->excludes_list ? $mapBlocks(optional(json_decode($include_excludes->excludes_list))->blocks) : [],
                    'faqs' => $tour->faqs ? $mapBlocks(optional($tour->faqs)->flatMap(function ($faq) {
                        return $faq->faq->description ? optional(json_decode($faq->faq->description))->blocks : [];
                    })) : [],
                    'galleries' => [
                        'tour' => $galleries,
                        'itinerary' => $itinerary_galleries,
                        'map' => $mapImage
                    ],
                ], "Trip details fetched successfully.");
            }
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    public function show(int $seoableId, int $agencyId, string $seoableType, string $type): JsonResponse
    {
        $pageSocialSeoSetting = $this->pageSocialSeoSettingService->getSeoSetting($seoableId, $agencyId, $seoableType, $type);
        if (!$pageSocialSeoSetting) {
            return ApiResponse::success(null);
        }

        return ApiResponse::success(PageSocialSeoSettingResource::make($pageSocialSeoSetting)->resolve());
    }

    public function deleteImage(PageSocialSeoSetting $pageSocialSeoSetting): JsonResponse
    {
        $this->pageSocialSeoSettingService->deleteImage($pageSocialSeoSetting);

        return ApiResponse::success(null, 'Image removed successfully');
    }
}
