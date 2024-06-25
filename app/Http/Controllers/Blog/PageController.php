<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Blog\PageRequest;
use App\Http\Resources\Blog\PageResource;
use App\Models\BlogPage;
use App\Models\Galleryable;
use App\Response\ApiResponse;
use App\Services\GalleryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class PageController extends Controller
{

    public function index(): AnonymousResourceCollection
    {
        return PageResource::collection(BlogPage::filteredBlogPageList());
    }

    public function store(PageRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $validatedData["user_id"] = auth()->id();
        $validatedData["agency_id"] = auth()->user()->agency_id;
        $validatedData["author_id"] = auth()->id();
        $validatedData["published_on"] = now();
        $validatedData["agency_id"] = userAgency('id');
        try {
            DB::beginTransaction();
            $page = BlogPage::create($validatedData);

            if ($request->filled('gallery_id')) {
                GalleryService::storeGalleryAssociations($request->gallery_id, $page->id, BlogPage::class);
            }
            Cache::forget("posts_list_" . auth()->user()->slug);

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

    public function show(string $slug): JsonResponse
    {
        $page = BlogPage::query()
            ->with('galleries')
            ->whereSlug($slug)
            ->whereUserId(auth()->id())
            ->where('agency_id', auth()->user()->agency_id)
            ->first();

        return ApiResponse::success([
            'page'       => new PageResource($page),
            'parentSlug' => $page->parent?->slug,
        ]);
    }

    public function update(PageRequest $request, string $slug): JsonResponse
    {
        $blogPage = BlogPage::whereSlug($slug)->whereUserId(auth()->id())->where('agency_id', auth()->user()->agency_id)->first();
        $validatedData = $request->validated();
        $validatedData["agency_id"] = userAgency('id');
        $blogPage->update($validatedData);

        if ($request->filled('previous_image_id')) {
            GalleryService::removeGalleryAssociations($request->previous_image_id, $blogPage->id, BlogPage::class);
        }
        if ($request->filled('gallery_id')) {
            GalleryService::updateOrCreateGalleryAssociations(['gallery_id' => $request->gallery_id, 'galleryable_id' => $blogPage->id, 'galleryable_type' => BlogPage::class]);
        }

        return ApiResponse::created('Blog page updated successfully', Response::HTTP_OK);
    }

    public function destroy(string $slug): JsonResponse
    {
        if ($post = BlogPage::whereSlug($slug)->whereUserId(auth()->user()->id)->where('agency_id', auth()->user()->agency_id)->first()) {
            Galleryable::where([
                ['galleryable_id', $post->id],
                ['galleryable_type', BlogPage::class],
            ])->delete();

            $post->delete();
        }

        return ApiResponse::noContent();
    }

    public function deleteBlogPageImage(Request $request): void
    {
        if ($galleryableId = BlogPage::whereSlug($request->slug)->whereUserId(auth()->id())->where('agency_id', auth()->user()->agency_id)->first()->id) {
            GalleryService::removeGalleryAssociations($request->image_id, $galleryableId, BlogPage::class);
        }
        Cache::forget("pages_list_" . auth()->user()->slug);

        ApiResponse::noContent();
    }

    public function deleteSelectedPages(Request $request): void
    {
        BlogPage::whereUserId(auth()->id())->whereIn('slug', $request->blog_page_slugs)->where('agency_id', auth()->user()->agency_id)->delete();
        Cache::forget("blog_pages_list_" . auth()->user()->slug);
        foreach ($request->blog_page_slugs as $page_slug) {
            Cache::forget($page_slug);
        }
        ApiResponse::noContent();
    }

    public function clone(Request $request)
    {
        $oldBlogPage = BlogPage::query()
            ->whereUserId(auth()->id())
            ->where('agency_id', auth()->user()->agency_id)
            ->whereSlug($request["slug"])
            ->first();
        if ($oldBlogPage) {
            try {
                DB::beginTransaction();
                $page = $oldBlogPage->replicate()->fill([
                    "title"     => $oldBlogPage->title . " Copy",
                    "slug"      => Str::slugify(BlogPage::class, $oldBlogPage->title),
                    "published" => false,
                ]);
                $page->save();

                if ($oldBlogPage->galleries->count()) {
                    GalleryService::storeGalleryAssociations($oldBlogPage->galleries->first()->id, $page->id, BlogPage::class);
                }
                DB::commit();

                return ApiResponse::success([], 'Cloned successfully!!!');

            } catch (\Exception $e) {
                DB::rollBack();
            }

        }

        return ApiResponse::error([], 'Could not clone!!!');
    }

    public function getParentData(Request $request)
    {
        $pagesQuery = BlogPage::query()
            ->select(['id', 'title as label', 'slug'])
            ->whereUserId(auth()->id())
            ->where('agency_id', auth()->user()->agency_id)
            ->whereStatus(true)
            ->latest();
        if (!is_null($request["slug"])) {
            $pagesQuery->where("slug", "!=", $request["slug"]);
        }

        return ApiResponse::success([
            'pages'         => $pagesQuery->get(),
            'fileUploadUrl' => url("/"),
        ], 'Fetched successfully');
    }
}
