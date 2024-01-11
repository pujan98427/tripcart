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

        if(in_array($validatedData['title'], $extraServiceNames, true)){
            return response()->json(['errors' => ['title' => ['Same title cannot be used in multiple services']]], 422);
        }

        $slug = Str::slugify(ExtraService::class,$validatedData['title']);

        $extraService = auth()->user()?->extra_services()->create([
            'title' => $validatedData['title'],
            'slug' => $slug,
            'status' => 1,
        ]);

        foreach ($itemRequest->serviceItems as $item){
            $slug = Str::slugify(ExtraServiceItem::class, $item['title']);

            auth()->user()?->extra_service_items()->create([
                'extra_service_id' => $extraService->id,
                'title' => $item['title'],
                'slug' => $slug,
                'price' => $item['price'],
                'description' => $item['description'],
            ]);
        }

        return ApiResponse::created('Created successfully');

    }

    public function show(string $slug)
    {
        return ExtraService::query()
            ->with('extra_service_items')
            ->where('slug', $slug)
            ->where('user_id', auth()->id())
            ->first();
    }

    public function update(ExtraServiceRequest $request, ExtraServiceItemRequest $itemRequest, string $name)
    {
        $validatedData = $request->validated();

        $extraService = ExtraService::where('user_id', auth()->id())->where('title', $name)->first();
        $extraServiceNames = ExtraService::where('user_id', auth()->id())->whereNot('title', $name)->pluck('title')->toArray();

        if(in_array($validatedData['title'], $extraServiceNames, true)){
            return response()->json(['errors' => ['title' => ['Same title cannot be used in multiple services']]], 422);
        }

//      TODO: during update a new data is being created so need to fix this
        $extraService->updateOrCreate([
            'title' => $validatedData['title'],
        ]);

        foreach ($itemRequest->serviceItems as $item){
            $slug = Str::slugify(ExtraServiceItem::class, $item['title']);

            auth()->user()->extra_services()->extra_service_items()->updateOrCreate([
                'extra_service_id' => $extraService
                ],
                [
                'title' => $item['title'],
                'slug' => $slug,
                'price' => $item['price'],
                'description' => $item['description'
                ],
            ]);
        }

        return ApiResponse::created('Updated successfully');

    }
}
