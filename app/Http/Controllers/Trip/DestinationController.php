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
        $totalDestinations = TripDestination::where('user_id', auth()->id())->count();
        return ApiResponse::success([
            'destinations' => TripDestination::query()
                ->select(['id', 'name', 'slug','description', 'is_active'])
                ->with('childDestinations:id,name,slug,parent_id,description,is_active')
                ->whereUserId(auth()->id())
                ->whereNull('parent_id')
                ->latest()
                ->get(),
            'totalDestinations' => $totalDestinations,
        ], 'Destinations fetched successfully');
    }

    public function store(DestinationRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $userDestinationSlugs = TripDestination::where('user_id', auth()->id())->pluck('slug')->toArray();
        if (in_array($request->slug,$userDestinationSlugs)){
//            TODO: the slug validation message is yet to be added
            return response()->json(['errors' => 'Same slug cannot be used in multiple destinations'], 405);
        }
        $parentDestination = TripDestination::where('name', $request->parent_id)->pluck('id')->first();
        $validatedData['parent_id'] = $parentDestination;

        auth()->user()?->destinations()->create($validatedData);

        return ApiResponse::created('Destination created successfully');
    }

    public function show(TripDestination $destination): JsonResponse
    {
        if(!is_null($destination->parent_id)){

        $parentDestination = TripDestination::where('id', $destination->parent_id)->pluck('name')->first();
        $destination['parent_id'] = $parentDestination;
        }
        $destination['is_active'] = $destination->is_active === 1 ? true : false;
        return ApiResponse::success([
            'destination' => $destination
        ]);
    }

    public function update(DestinationRequest $request, TripDestination $destination): JsonResponse
    {
        $validatedData = $request->validated();

        $userDestinationSlugs = TripDestination::where('user_id', auth()->id())->whereNot('id',$destination->id)->pluck('slug')->toArray();
        if (in_array($request->slug,$userDestinationSlugs)){
            return response()->json(['errors' => 'Same slug cannot be used in multiple destinations'], 405);
        }
        $parentId = TripDestination::where('name', $request->parent_id)->pluck('id')->first();
        $validatedData['parent_id'] = $parentId;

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
