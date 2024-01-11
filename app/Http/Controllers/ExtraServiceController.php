<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExtraServiceItemRequest;
use App\Http\Requests\ExtraServiceRequest;
use App\Models\ExtraService;
use App\Models\ExtraServiceItem;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class ExtraServiceController extends Controller
{
    public function index()
    {
//        TODO: to be updated
        return;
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
}
