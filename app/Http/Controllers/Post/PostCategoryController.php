<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\PostCategoryRequest;
use App\Http\Resources\Post\PostCategoryResource;
use App\Models\Galleryable;
use App\Models\PostCategory;
use App\Repositories\DestinationRepository;
use App\Response\ApiResponse;
use App\Services\GalleryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class PostCategoryController extends Controller
{
    public function __construct(private readonly DestinationRepository $destinationRepository,)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        return PostCategoryResource::collection(PostCategory::filteredPostCategoryList());
    }

    public function store(PostCategoryRequest $request): JsonResponse
    {
        $agency = userAgency();
        $validatedData = $request->validated();
        $validatedData["user_id"] = auth()->id();
        $validatedData["agency_id"] = $agency->id;
        $postCategory = PostCategory::create($validatedData);

        if ($request->filled('gallery_id')) {
            GalleryService::storeGalleryAssociations($request->gallery_id, $postCategory->id, PostCategory::class);
        }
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
            ->where('agency_id', userAgency('id'))
            ->first();

        return ApiResponse::success([
            'postCategory' => new PostCategoryResource($postCategory)
        ]);
    }

    public function update(PostCategoryRequest $request, string $slug): JsonResponse
    {
        $validatedData = $request->validated();
        $postCategory = PostCategory::whereSlug($slug)->where('agency_id', userAgency('id'))->first();

        if ($request->filled('gallery_id') && ($request->gallery_id != $postCategory->galleries->first()?->id)) {
            GalleryService::removeGalleryAssociations($request->previous_image_id, $postCategory->id, PostCategory::class);
            GalleryService::updateOrCreateGalleryAssociations(['gallery_id' => $request->gallery_id, 'galleryable_id' => $postCategory->id, 'galleryable_type' => PostCategory::class]);
        }

        $postCategory->update($validatedData);

        return ApiResponse::created('Updated successfully', Response::HTTP_OK);
    }

    public function destroy(string $slug): JsonResponse
    {
        if ($postCategory = PostCategory::whereSlug($slug)->where('agency_id', userAgency('id'))->first()) {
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
                ->where('agency_id', userAgency('id'))
                ->whereStatus(true)
                ->whereNull('parent_id')
                ->latest()
                ->get()
        ], 'Fetched successfully');
    }


    public function deleteImage(Request $request): void
    {
        if ($galleryableId = PostCategory::whereSlug($request->slug)->where('agency_id', userAgency('id'))->first()->id) {
            GalleryService::removeGalleryAssociations($request->image_id, $galleryableId, PostCategory::class);
        }
        ApiResponse::noContent();
    }

    public function deleteSelectedPostCategories(Request $request): void
    {
        PostCategory::where('agency_id', userAgency('id'))->whereIn('slug', $request->post_category_slugs)->delete();
        ApiResponse::noContent();
    }

    public function getPostCategoryList(): JsonResponse
    {
        $categories = PostCategory::query()->where('agency_id', userAgency('id'))->get();
        $categories = $categories->map(function ($category) {
            return [
                'value' => $category->id,
                'label' => $category->title
            ];
        });
        $categories->prepend([
            'value' => null,
            'label' => 'All Categories'
        ]);
        return ApiResponse::success([
            'postCategories' => $categories
        ], 'Fetched successfully');
    }
}
