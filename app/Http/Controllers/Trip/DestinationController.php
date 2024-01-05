<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\DestinationRequest;
use App\Http\Resources\Trip\DestinationResource;
use App\Models\TripDestination;
use App\Response\ApiResponse;
use App\Traits\MediaLibraryHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class DestinationController extends Controller
{
    use MediaLibraryHelper;

    public function index(Request $request)
    {
        $destinations = DestinationResource::collection(TripDestination::query()
            ->select(['id', 'name', 'slug', 'description', 'is_active'])
            ->with('media', 'childDestinations.media')
            ->whereUserId(auth()->id())
            ->whereNull('parent_id')
            ->latest()
            ->paginate($request->perPage));
        return $destinations;
    }

    public function store(DestinationRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $validatedData['slug'] = Str::slugify(TripDestination::class,$validatedData['name']);

        if($request->has('slug')){
            $userDestinationSlugs = TripDestination::where('user_id', auth()->id())->pluck('slug')->toArray();
            if (in_array($validatedData['slug'], $userDestinationSlugs)) {
                return response()->json(['errors' => ['slug' => ['Same slug cannot be used in multiple destinations']]], 422);
            }
        }

        if ($request->has('parent_id') && $request->parent_id != 'null') {
            $parentDestination = TripDestination::where('name', $request->parent_id)->where('user_id', auth()->id())->first()->id;
            $validatedData['parent_id'] = $parentDestination;
        }
        $destination = auth()->user()?->destinations()->create($validatedData);

        if ($request->has('image') && $request->image != 'null') {
            $destination->addMediaFromBase64($request->image)
                ->usingFileName('destination-image-' . $destination->id . '-' . random_int(1, 99999) . '.png')
                ->toMediaCollection($this->getMediaCollectionName());
        }

        return ApiResponse::created('Destination created successfully');
    }

    public function show(string $slug)
    {
        $destination = TripDestination::whereSlug($slug)->where('user_id', auth()->user()->id)->first()->load('media');
        $destination = new DestinationResource($destination);

        return ApiResponse::success([
            'destination' => $destination
        ]);
    }

    public function update(DestinationRequest $request, string $slug): JsonResponse
    {
        $validatedData = $request->validated();
        $destination = TripDestination::whereSlug($slug)->where('user_id', auth()->id())->first()->load('media');

        $userDestinationSlugs = TripDestination::where('user_id', auth()->id())->whereNot('id', $destination->id)->pluck('slug')->toArray();
        if (in_array($request->slug, $userDestinationSlugs)) {
            return response()->json(['errors' => ['slug' => ['Same slug cannot be used in multiple destinations']]], 422);
        }

        $validatedData['parent_id'] = null;
        if ($request->has('parent_id') && $request->parent_id !== 'null') {
            $parentId = TripDestination::where('name', $request->parent_id)->where('user_id',auth()->id())->first()->id;
            $validatedData['parent_id'] = $parentId;
        }

        if ($request->has('image') && $request->image != "undefined" && $this->isBase64($request->image)) {

            $oldMedia = $destination->getMedia($this->getMediaCollectionName())->first();
            if ($oldMedia) {
                $oldMedia->delete();
            }

            $destination->addMediaFromBase64($request->image)
                ->usingFileName('destination-image-' . $destination->id . '-' . random_int(1, 99999) . '.png')
                ->toMediaCollection($this->getMediaCollectionName());
        }

        $destination->update($validatedData);

        return ApiResponse::created('Destination updated successfully', Response::HTTP_OK);
    }

    public function destroy(string $slug): JsonResponse
    {
        if ($destination = TripDestination::whereSlug($slug)->where('user_id', auth()->user()->id)->first()->load('media')) {
            $destination->delete();
        }

        return ApiResponse::noContent();
    }

    public function getParentDestinations()
    {
        return ApiResponse::success([
            'destinations' => TripDestination::query()
                ->select(['id', 'name as label', 'slug'])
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

    public function deleteDestinationImage(TripDestination $destination)
    {
        $oldMedia = $destination->getMedia($this->getMediaCollectionName())->first();
        if ($oldMedia) {
            $oldMedia->delete();
        }
        return ApiResponse::noContent();
    }

    public function isBase64($data): bool
    {
        if (str_starts_with($data, 'data:')) {
            return true;
        }
        return false;
    }
}
