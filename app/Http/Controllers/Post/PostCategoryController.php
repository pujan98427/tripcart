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
        return PostCategoryResource::collection(PostCategory::filteredPostCategoryList());
    }

    public function store(PostCategoryRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        if (!$request->filled('slug')) {
            $validatedData['slug'] = Str::slugify(PostCategory::class, $validatedData['title']);
        }

//        $validatedData['slug'] = Str::slugify(PostCategory::class, $validatedData['title']);
        $validatedData["user_id"] = auth()->id();
        $validatedData["agency_id"] = auth()->user()->agency_id;
        $postCategory = PostCategory::create($validatedData);

        if ($request->filled('gallery_id')) {
            GalleryService::storeGalleryAssociations($request->gallery_id, $postCategory->id, PostCategory::class);
        }
        Cache::forget("post_category_list_" . auth()->user()->slug);
        return ApiResponse::success([
            'label' => $postCategory->name,
            'id' => $postCategory->id,
        ], 'Created successfully');
    }

    public function show(string $slug): JsonResponse
    {
        $postCategory = PostCategory::query()
            ->with(['galleries', 'parentPostCategory'])
            ->whereSlug($slug)
            ->where('user_id', auth()->id())
            ->where('agency_id', auth()->user()->agency_id)
            ->first();

        return ApiResponse::success([
            'postCategory' => new PostCategoryResource($postCategory)
        ]);
    }

    public function update(PostCategoryRequest $request, string $slug): JsonResponse
    {
        $validatedData = $request->validated();
        $postCategory = PostCategory::whereSlug($slug)->whereUserId(auth()->id())->where('agency_id', auth()->user()->agency_id)->first();

        if ($postCategory->title != $validatedData['title']) {
            $validatedData['slug'] = Str::slugify(PostCategory::class, $validatedData['title']);
        }

        $validatedData['parent_id'] = null;

        if ($request->filled('parent_id')) {
            $parentCategory = PostCategory::where('title', $request->parent_id)->where('user_id', auth()->id())->where('agency_id', auth()->user()->agency_id)->first();
            $validatedData['parent_id'] = $parentCategory->id;
        }

        if ($request->has('previous_image_id')) {
            GalleryService::removeGalleryAssociations($request->previous_image_id, $postCategory->id, PostCategory::class);
        }

        if ($request->filled('gallery_id')) {
            GalleryService::updateOrCreateGalleryAssociations(['gallery_id' => $request->gallery_id, 'galleryable_id' => $postCategory->id, 'galleryable_type' => PostCategory::class]);
        }

        $postCategory->update($validatedData);

        return ApiResponse::created('Updated successfully', Response::HTTP_OK);
    }

    public function destroy(string $slug): JsonResponse
    {
        if ($postCategory = PostCategory::whereSlug($slug)->whereUserId(auth()->id())->where('agency_id', auth()->user()->agency_id)->first()) {
            Galleryable::where([
                ['galleryable_id', $postCategory->id],
                ['galleryable_type', PostCategory::class],
            ])->delete();
            $postCategory->delete();
        }

        return ApiResponse::noContent();
    }

    public function getParentPostCategories(): JsonResponse
    {
        return ApiResponse::success([
            'parentPostCategories' => PostCategory::query()
                ->select(['id', 'title as label', 'slug'])
                ->whereUserId(auth()->id())
                ->where('agency_id', auth()->user()->agency_id)
                ->whereStatus(true)
                ->whereNull('parent_id')
                ->latest()
                ->get()
        ], 'Fetched successfully');
    }


    public function deleteImage(Request $request): void
    {
        if ($galleryableId = PostCategory::whereSlug($request->slug)->whereUserId(auth()->id())->where('agency_id', auth()->user()->agency_id)->first()->id) {
            GalleryService::removeGalleryAssociations($request->image_id, $galleryableId, PostCategory::class);
        }
        ApiResponse::noContent();
    }

    public function deleteSelectedPostCategories(Request $request): void
    {
        PostCategory::whereUserId(auth()->id())->where('agency_id', auth()->user()->agency_id)->whereIn('slug', $request->post_category_slugs)->delete();
//        foreach ($request->post_category_slugs as $post_category_slug) {
//            Cache::forget($post_category_slug);
//        }
        ApiResponse::noContent();
    }

}
