<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\DestinationRequest;
use App\Models\TripDestination;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class DestinationController extends Controller
{
    public function index(): JsonResponse
    {
        return ApiResponse::success([
            'destinations' => TripDestination::query()
                ->select(['id', 'name', 'slug'])
                ->with('childDestinations:id,name,slug,parent_id')
                ->whereUserId(auth()->id())
                ->whereIsActive(true)
                ->whereNull('parent_id')
                ->latest()
                ->get()
        ], 'Destinations fetched successfully');
    }

    public function store(DestinationRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $validatedData['slug'] = Str::slugify(TripDestination::class, $validatedData['name']);

        auth()->user()?->destinations()->create($validatedData);

        return ApiResponse::created('Destination created successfully');
    }

    public function show(TripDestination $destination): JsonResponse
    {
        return ApiResponse::success([
            'destination' => $destination
        ]);
    }

    public function update(DestinationRequest $request, TripDestination $destination): JsonResponse
    {
        $validatedData = $request->validated();

        if ($destination->name !== $validatedData['name']) {
            $validatedData['slug'] = Str::slugify(TripDestination::class, $validatedData['name']);
        }

        $destination->update($validatedData);

        return ApiResponse::created('Destination updated successfully', Response::HTTP_OK);
    }

    public function destroy(TripDestination $destination): JsonResponse
    {
        $destination->delete();

        return ApiResponse::noContent();
    }

    public function getParentDestinations()
    {
        return ApiResponse::success([
            'destinations' => TripDestination::query()
                ->select(['id', 'name', 'slug'])
                ->whereUserId(auth()->id())
                ->whereIsActive(true)
                ->whereNull('parent_id')
                ->latest()
                ->get()
        ], 'Parent destinations fetched successfully');
    }

    public function getParentWithChildDestination()
    {
        return TripDestination::query()
            ->select(['id', 'name', 'slug'])
            ->with('childDestinations:id,name,slug,parent_id')
            ->whereUserId(auth()->id())
            ->whereIsActive(true)
            ->whereNull('parent_id')
            ->latest()
            ->get();
    }
}
