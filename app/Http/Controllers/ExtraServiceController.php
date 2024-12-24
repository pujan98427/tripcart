<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExtraServiceItemRequest;
use App\Http\Resources\ExtraServiceResource;
use App\Models\ExtraService;
use App\Models\ExtraServiceItem;
use App\Models\Trip;
use App\Response\ApiResponse;
use App\Services\GalleryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use \Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class ExtraServiceController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ExtraServiceResource::collection(
            ExtraService::query()
                ->with('extra_service_items.defaultImage')
                ->where("agency_id", userAgency('id'))
                ->get()
        );
    }

    public function store(ExtraServiceItemRequest $request): JsonResponse
    {
        $agency = userAgency();
        $validatedData = $request->validated();

        $extraServiceNames = ExtraService::where("agency_id", $agency->id)->pluck('title')->toArray();

        if (in_array($validatedData['title'], $extraServiceNames, true)) {
            return response()->json(['errors' => ['title' => ['Same title cannot be used in multiple services']]], 422);
        }

        $slug = Str::slugify(ExtraService::class, $validatedData['title']);

        $extraService = $agency?->extra_services()->create([
            'title' => $validatedData['title'],
            'user_id' => auth()->id(),
            'slug' => $slug,
            'status' => 1,
        ]);

        foreach ($request->serviceItems as $item) {
            $slug = Str::slugify(ExtraServiceItem::class, $item['title']);

            $serviceItem = $agency?->extra_service_items()->create([
                'extra_service_id' => $extraService->id,
                'user_id' => auth()->id(),
                'title' => $item['title'],
                'slug' => $slug,
                'price' => $item['price'],
                'description' => $item['description'],
            ]);

            if (isset($item['gallery_id']) && !empty($item['gallery_id'])) {
                GalleryService::storeGalleryAssociations($item['gallery_id'], $serviceItem->id, ExtraServiceItem::class);
            }
        }

        return ApiResponse::success([
            'extraService' => $extraService
            ],'Created successfully');
    }

    public function show(string $slug)
    {
        $extraService = ExtraService::query()
            ->with('extra_service_items.defaultImage')
            ->where('slug', $slug)
            ->where("agency_id", userAgency('id'))
            ->first();
            if ($extraService) {
                $extraService->extra_service_items->transform(function ($item) {
                    $defaultImage = $item->defaultImage;
                    $image = optional(optional($defaultImage)->image)->image;
                    $image_full_path = optional(optional($defaultImage)->image)->full_path;
                    $gallery_id = optional(optional($defaultImage)->image)->id;
                    return array_merge($item->toArray(), [
                        'image' => $image ? GalleryService::getFullStorageImagePath($image_full_path) : null,
                        'gallery_id' => $gallery_id,
                        'image_id' => optional($defaultImage)->id,
                    ]);
                });
            }

        return $extraService;
    }

    public function arrangeServices()
    {
        try{
            if(request()->has('services')){
                $services = request()->services;
                foreach($services as $index => $service){
                    ExtraServiceItem::where(['slug'=> $service,'agency_id'=>userAgency('id')])->update(['order' => $index]);
                }
                return ApiResponse::success([], 'Services arranged successfully');
            }
        }catch(\Exception $e){
            return ApiResponse::error([], $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(ExtraServiceItemRequest $request, string $slug)
    {
        $agency = userAgency();
        try {
            $validatedData = $request->validated();
            if ($extraService = ExtraService::where("agency_id", $agency->id)->where('slug', $slug)->first()) {
                $extraServiceNames = ExtraService::where("agency_id", $agency->id)->whereNot('slug', $slug)->pluck('title')->toArray();
                if (in_array($validatedData['title'], $extraServiceNames, true)) {
                    return response()->json(['errors' => ['title' => ['Same title cannot be used in multiple services']]], 422);
                }

                $extraService->updateOrCreate([
                    'slug' => $slug
                ], [
                    'title' => $validatedData['title'],
                ]);

                $extraService->extra_service_items()->delete();
                foreach ($request->serviceItems as $item) {
                    $item_slug = Str::slugify(ExtraServiceItem::class, $item['title']);
                    $serviceItem = $extraService->extra_service_items()->create(
                        [
                            'title' => $item['title'],
                            'agency_id' => $agency->id,
                            'slug' => $item_slug,
                            'price' => $item['price'],
                            'user_id' => auth()->user()->id,
                            'description' => $item['description'],
                        ]
                    );
                    if (isset($item['gallery_id']) && !empty($item['gallery_id'])) {
                        GalleryService::storeGalleryAssociations($item['gallery_id'], $serviceItem->id, ExtraServiceItem::class);
                    }
                }
                return ApiResponse::created('Updated successfully');
            }
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function updateStatus(string $slug)
    {
        if ($extraService = ExtraService::where("agency_id", userAgency('id'))->where('slug', $slug)->first()) {
            $extraService->update(['status' => !$extraService->status]);
            return ApiResponse::noContent();
        } else {
            return ApiResponse::error([], 'Extra Service not found', Response::HTTP_NOT_FOUND);
        }
    }

    public function deleteData(Request $request): void
    {
        ExtraService::where("agency_id", userAgency('id'))->whereIn('slug', $request)->delete();

        ApiResponse::noContent();
    }

    public function getExtraService(): JsonResponse
    {
        return ApiResponse::success([
            'extraServices' => ExtraService::query()
                ->select(['id', 'title', 'slug'])
                ->where("agency_id", userAgency('id'))
                ->where('status', 1)
                ->get()
        ], 'Fetched successfully');
    }

    public function getExtraServicesWithItems($trip_slug): JsonResponse
    {
        $extraServices = ExtraService::with('extra_service_items')
                ->where('agency_id', userAgency('id'))
                ->whereIn('slug', request('services'))
                ->get();
        $trip = Trip::with('tripExtraServices')
            ->whereHas('tripExtraServices')
            ->where([
                'slug' => $trip_slug,
                'agency_id' => userAgency('id'),
            ])->first();
        if ($trip) {
            $tripExtraServicesMap = $trip->tripExtraServices
                ->pluck('order', 'extra_service_id');
            $extraServices = $extraServices->sort(function ($extraService) use ($tripExtraServicesMap) {
                return $tripExtraServicesMap->get($extraService->id, PHP_INT_MAX);
            })->values(); 
        }
        return ApiResponse::success(['extraServices' => $extraServices]);
    }

}
