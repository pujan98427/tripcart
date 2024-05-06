<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\PostCategoryRequest;
use App\Http\Requests\Trip\DestinationRequest;
use App\Http\Resources\Post\PostCategoryResource;
use App\Http\Resources\Trip\DestinationResource;
use App\Models\Galleryable;
use App\Models\PostCategory;
use App\Models\TripDestination;
use App\Repositories\DestinationRepository;
use App\Response\ApiResponse;
use App\Services\GalleryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class PostCategoryController extends Controller
{
    public function __construct(
        private readonly DestinationRepository $destinationRepository,
    )
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        return PostCategoryResource::collection(
            PostCategory::query()
                ->select(['id', 'title', 'slug', 'description', 'status', 'created_at', 'parent_id'])
                ->with('galleries', 'childPostCategories.galleries', 'parentPostCategory')
                ->withCount('posts')
                ->whereUserId(auth()->id())
                ->orderBy('created_at', 'asc')
                ->paginate($request->perPage)
        );
    }

    public function store(PostCategoryRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $validatedData['slug'] = Str::slugify(PostCategory::class, $validatedData['title']);
        $validatedData["user_id"] = auth()->id();
        $postCategory = PostCategory::create($validatedData);

        if ($request->filled('gallery_id')) {
            GalleryService::storeGalleryAssociations($request->gallery_id, $postCategory->id, PostCategory::class);
        }
        Cache::forget("post_category_list_" . auth()->user()->slug);
        return ApiResponse::success([
            'label' => $postCategory->name,
        ], 'Created successfully');
    }

    public function show(string $slug): JsonResponse
    {
        $destination = TripDestination::query()
            ->with('galleries')
            ->whereSlug($slug)
            ->where('user_id', auth()->id())
            ->first();

        return ApiResponse::success([
            'destination' => new DestinationResource($destination)
        ]);
    }

    public function update(DestinationRequest $request, string $slug): JsonResponse
    {
        $validatedData = $request->validated();
        $destination = TripDestination::whereSlug($slug)->whereUserId(auth()->id())->first();

        $userDestinationSlugs = TripDestination::where('user_id', auth()->id())->whereNot('id', $destination->id)->pluck('slug')->toArray();
        if (in_array($request->slug, $userDestinationSlugs, true)) {
            return response()->json(['errors' => ['slug' => ['Same slug cannot be used in multiple destinations']]], 422);
        }

        $validatedData['parent_id'] = null;

        if ($request->filled('parent_id')) {
            $parentDestination = TripDestination::where('name', $request->parent_id)->where('user_id', auth()->id())->first();
            $validatedData['parent_id'] = $parentDestination->id;
        }

        if ($request->has('previous_image_id')) {
            GalleryService::removeGalleryAssociations($request->previous_image_id, $destination->id, TripDestination::class);
        }

        if ($request->filled('gallery_id')) {
            GalleryService::updateOrCreateGalleryAssociations(['gallery_id' => $request->gallery_id, 'galleryable_id' => $destination->id, 'galleryable_type' => TripDestination::class]);
        }

        $destination->update($validatedData);
        Cache::forget("destinations_list_" . auth()->user()->slug);
        Cache::forget($destination->slug);

        return ApiResponse::created('Updated successfully', Response::HTTP_OK);
    }

    public function destroy(string $slug): JsonResponse
    {
        if ($destination = TripDestination::whereSlug($slug)->whereUserId(auth()->id())->first()) {
            Galleryable::where([
                ['galleryable_id', $destination->id],
                ['galleryable_type', TripDestination::class],
            ])->delete();
            $destination->delete();
            Cache::forget("destinations_list_" . auth()->user()->slug);
            Cache::forget($destination->slug);
        }

        return ApiResponse::noContent();
    }

    public function getParentPostCategories(): JsonResponse
    {
        return ApiResponse::success([
            'parentPostCategories' => PostCategory::query()
                ->select(['id', 'title as label', 'slug'])
                ->whereUserId(auth()->id())
                ->whereStatus(true)
                ->whereNull('parent_id')
                ->latest()
                ->get()
        ], 'Fetched successfully');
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

    public function deleteDestinationImage(Request $request): void
    {
        if ($galleryableId = TripDestination::whereSlug($request->slug)->whereUserId(auth()->id())->first()->id) {
            GalleryService::removeGalleryAssociations($request->image_id, $galleryableId, TripDestination::class);
        }
        Cache::forget("destinations_list_" . auth()->user()->slug);
        ApiResponse::noContent();
    }

    public function deleteSelectedDestinations(Request $request): void
    {
        TripDestination::whereUserId(auth()->id())->whereIn('slug', $request->destination_slugs)->delete();
        Cache::forget("destinations_list_" . auth()->user()->slug);
        foreach ($request->destination_slugs as $destination_slug) {
            Cache::forget($destination_slug);
        }
        ApiResponse::noContent();
    }

    public function allDestinations()
    {
        return ApiResponse::success([
            'destinations' => auth()->user()?->destinations()->select(['id', 'name as label'])->get()
        ]);
    }

}
