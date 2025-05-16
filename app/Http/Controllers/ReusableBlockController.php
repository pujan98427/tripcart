<?php

namespace App\Http\Controllers;

use App\Http\Requests\Blog\PageRequest;
use App\Http\Resources\Blog\PageResource;
use App\Models\BlogPage;
use App\Models\Galleryable;
use App\Response\ApiResponse;
use App\Services\Feature\BulkImportRedirectionService;
use App\Services\Form\CustomFormService;
use App\Services\GalleryService;
use App\Services\Redis\Agency\RedisService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReusableBlockController extends Controller
{
    protected RedisService $redisService;

    public function __construct()
    {
        $this->redisService    = new RedisService();
    }

    public function index(): AnonymousResourceCollection
    {
        return PageResource::collection(BlogPage::filteredBlogPageList());
    }

    public function store(PageRequest $request): JsonResponse
    {
        $validatedData                 = $request->validated();
        $validatedData["user_id"]      = auth()->id();
        $validatedData["author_id"]    = auth()->id();
        $validatedData["published_on"] = now();
        $validatedData["agency_id"]    = userAgency('id');
        try {
            DB::beginTransaction();
            $page = BlogPage::create($validatedData);

            if ($request->filled('gallery_id')) {
                GalleryService::storeGalleryAssociations($request->gallery_id, $page->id, BlogPage::class);
            }
            DB::commit();

            return ApiResponse::success([
                'id'    => $page->id,
                'label' => $page->title,
            ], 'Created successfully');

        } catch (\Exception $exception) {
            DB::rollBack();
            return ApiResponse::error([], 'Error Occurred, try contact system admin.');
        }


    }

    public function show(string $slug, CustomFormService $customFormService): JsonResponse
    {
        $page = BlogPage::query()
            ->with('galleries')
            ->whereSlug($slug)
            ->where('agency_id', userAgency('id'))
            ->first();

        $page->description = $customFormService->decodeDescription(data_get($page, 'description'));
        return ApiResponse::success([
            'page'       => new PageResource($page),
            'parentSlug' => $page->parent?->slug,
        ]);
    }

    public function update(PageRequest $request, string $slug): JsonResponse
    {
        $blogPage                   = BlogPage::whereSlug($slug)->where('agency_id', userAgency('id'))->first();
        $validatedData              = $request->validated();
        $validatedData["agency_id"] = userAgency('id');
        // Create redirection if the slug is changed
        if ($blogPage && $blogPage->slug != $validatedData['slug']) {
            BulkImportRedirectionService::addNewRediretcion($blogPage->slug, $validatedData['slug']);
        }
        $blogPage->update($validatedData);

        $blogPage->parentSlug = $blogPage->parent?->slug;

        if ($request->filled('gallery_id') &&( $request->gallery_id !== $blogPage->galleries->first()?->id)) {
            GalleryService::removeAllGalleryAssociations($blogPage->id, BlogPage::class);
            GalleryService::updateOrCreateGalleryAssociations(['gallery_id' => $request->gallery_id, 'galleryable_id' => $blogPage->id, 'galleryable_type' => BlogPage::class]);
        }
        $this->redisService->delete('navigation');
        $this->redisService->flushAll("navigation");
        return ApiResponse::success(['page' => $blogPage], 'Blog page updated successfully');
    }

    public function destroy(string $slug): JsonResponse
    {
        if ($post = BlogPage::whereSlug($slug)->where('agency_id', userAgency('id'))->first()) {
            Galleryable::where([
                ['galleryable_id', $post->id],
                ['galleryable_type', BlogPage::class],
            ])->delete();
            $this->redisService->delete('navigation');
            $this->redisService->flushAll("navigation");
            $post->delete();
        }

        return ApiResponse::noContent();
    }

    public function deleteSelectedReusableBlocks(Request $request): void
    {
        $agency = userAgency();
        BlogPage::whereIn('slug', $request->blog_page_slugs)->where('agency_id', $agency->id)->delete();
        ApiResponse::noContent();
    }
}
