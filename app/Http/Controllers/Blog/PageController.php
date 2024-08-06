<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Blog\PageRequest;
use App\Http\Resources\Blog\PageResource;
use App\Models\BlogPage;
use App\Models\CustomForm;
use App\Models\Galleryable;
use App\Response\ApiResponse;
use App\Services\Form\CustomFormService;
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
        $blogPage->update($validatedData);

        $blogPage->parentSlug = $blogPage->parent?->slug;

        if ($request->filled('gallery_id') &&( $request->gallery_id !== $blogPage->galleries->first()?->id)) {
            GalleryService::removeAllGalleryAssociations($blogPage->id, BlogPage::class);
            GalleryService::updateOrCreateGalleryAssociations(['gallery_id' => $request->gallery_id, 'galleryable_id' => $blogPage->id, 'galleryable_type' => BlogPage::class]);
        }

        return ApiResponse::success(['page' => $blogPage], 'Blog page updated successfully');
    }

    public function destroy(string $slug): JsonResponse
    {
        if ($post = BlogPage::whereSlug($slug)->where('agency_id', userAgency('id'))->first()) {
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
        $agency = userAgency();
        if ($galleryableId = BlogPage::whereSlug($request->slug)->where('agency_id', $agency->id)->first()->id) {
            GalleryService::removeGalleryAssociations($request->image_id, $galleryableId, BlogPage::class);
        }
        Cache::forget("pages_list_" . $agency->id);

        ApiResponse::noContent();
    }

    public function deleteSelectedPages(Request $request): void
    {
        $agency = userAgency();
        BlogPage::whereIn('slug', $request->blog_page_slugs)->where('agency_id', $agency->id)->delete();
        Cache::forget("blog_pages_list_" . $agency->id);
        foreach ($request->blog_page_slugs as $page_slug) {
            Cache::forget($page_slug);
        }
        ApiResponse::noContent();
    }

    public function clone(Request $request)
    {
        $oldBlogPage = BlogPage::query()
            ->where('agency_id', userAgency('id'))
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
            ->where('agency_id', userAgency('id'))
            ->whereNull('parent_id')
            ->whereStatus(true)
            ->latest();

        if (!is_null($request["slug"])) {
            $pagesQuery->where("slug", "!=", $request["slug"]);
        }

        $customForms = CustomForm::query()
            ->select(['id', 'title', 'slug'])
            ->where('agency_id', userAgency('id'))
            ->whereIsActive(true)
            ->latest()
            ->get();

        return ApiResponse::success([
            'pages'         => $pagesQuery->get(),
            'customForms'   => $customForms,
            'fileUploadUrl' => url("/"),
        ], 'Fetched successfully');
    }

    public function getCustomForm(Request $request, CustomFormService $customFormService)
    {
        $customFormFields  = $customFormService->customFormFields("slug", $request->slug);
        $renderForFrontend = false;
        $view              = view("fields", compact('customFormFields', 'renderForFrontend'))->render();
        return ApiResponse::success([
            'customFormHtml' => $view,
            'customFormId'   => $customFormFields->first()->id,
        ], 'Fetched successfully');
    }
}
