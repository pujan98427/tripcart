<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExtraServiceItemRequest;
use App\Http\Requests\ExtraServiceRequest;
use App\Http\Resources\ExtraServiceResource;
use App\Models\ExtraService;
use App\Models\ExtraServiceItem;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use \Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class ExtraServiceController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ExtraServiceResource::collection(
            ExtraService::query()
                ->with('extra_service_items')
                ->where('user_id', auth()->id())
                ->get()
        );
    }

    public function store(ExtraServiceRequest $request, ExtraServiceItemRequest $itemRequest): JsonResponse
    {
        $validatedData = $request->validated();

        $extraServiceNames = ExtraService::where('user_id', auth()->id())->pluck('title')->toArray();

        if (in_array($validatedData['title'], $extraServiceNames, true)) {
            return response()->json(['errors' => ['title' => ['Same title cannot be used in multiple services']]], 422);
        }

        $slug = Str::slugify(ExtraService::class, $validatedData['title']);

        $extraService = auth()->user()?->extra_services()->create([
            'title' => $validatedData['title'],
            'slug' => $slug,
            'status' => 1,
        ]);

        foreach ($itemRequest->serviceItems as $item) {
            $slug = Str::slugify(ExtraServiceItem::class, $item['title']);

            auth()->user()?->extra_service_items()->create([
                'extra_service_id' => $extraService->id,
                'title' => $item['title'],
                'slug' => $slug,
                'price' => $item['price'],
                'description' => $item['description'],
            ]);
        }

        return ApiResponse::success([
            'extraService' => $extraService
            ],'Created successfully');
    }

    public function show(string $slug)
    {
        return ExtraService::query()
            ->with('extra_service_items')
            ->where('slug', $slug)
            ->where('user_id', auth()->id())
            ->first();
    }

    public function update(ExtraServiceRequest $request, ExtraServiceItemRequest $itemRequest, string $slug)
    {
        $validatedData = $request->validated();
        if ($extraService = ExtraService::where('user_id', auth()->id())->where('slug', $slug)->first()) {
            $extraServiceNames = ExtraService::where('user_id', auth()->id())->whereNot('slug', $slug)->pluck('title')->toArray();
            if (in_array($validatedData['title'], $extraServiceNames, true)) {
                return response()->json(['errors' => ['title' => ['Same title cannot be used in multiple services']]], 422);
            }

            $extraService->updateOrCreate([
                'slug' => $slug
            ], [
                'title' => $validatedData['title'],
            ]);

            $extraService->extra_service_items()->delete();
            foreach ($itemRequest->serviceItems as $item) {
                $item_slug = Str::slugify(ExtraServiceItem::class, $item['title']);
                $extraService->extra_service_items()->create(
                    [
                        'title' => $item['title'],
                        'slug' => $item_slug,
                        'price' => $item['price'],
                        'user_id' => auth()->user()->id,
                        'description' => $item['description'],
                    ]
                );
            }

            return ApiResponse::created('Updated successfully');
        }
    }

    public function updateStatus(string $slug)
    {
        if ($extraService = ExtraService::where('user_id', auth()->id())->where('slug', $slug)->first()) {
            $extraService->update(['status' => !$extraService->status]);
            return ApiResponse::noContent();
        } else {
            return ApiResponse::error([], 'Extra Service not found', Response::HTTP_NOT_FOUND);
        }
    }

    public function delete(string $slug): void
    {
        ExtraService::where('user_id', auth()->id())->where('slug', $slug)->delete();

        ApiResponse::noContent();
    }

    public function getExtraService(): JsonResponse
    {
        return ApiResponse::success([
            'extraServices' => ExtraService::query()
                ->select(['id', 'title', 'slug'])
                ->where('user_id', auth()->id())
                ->get()
        ], 'Fetched successfully');
    }

    public function getExtraServicesWithItems(string $slug): JsonResponse
    {
        $extraServiceSlugs = explode(',', $slug);
        return ApiResponse::success([
            'extraServices' => ExtraService::query()
                ->with('extra_service_items')
                ->where('user_id', auth()->id())
                ->whereIn('slug', $extraServiceSlugs)
                ->get()
        ]);
    }
}
