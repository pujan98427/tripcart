<?php

namespace App\Http\Controllers\Blog;

use App\CacheService\BlogPageCacheService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Blog\PageRequest;
use App\Http\Resources\Blog\PageResource;
use App\Models\AgencyNavigation;
use App\Models\AgencyNavigationMenu;
use App\Models\BlogPage;
use App\Models\Galleryable;
use App\Response\ApiResponse;
use App\Services\BlogPage\PageService;
use App\Services\Feature\BulkImportRedirectionService;
use App\Services\Form\CustomFormService;
use App\Services\GalleryService;
use App\Services\Navigations\ContentRouteUpdateService;
use App\Services\Redis\Agency\RedisService;
use App\Services\ReusableBlockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class PageController extends Controller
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

        $parentSlug = PageService::getSlugFromParents($page);

        $page->description = $customFormService->decodeDescription(data_get($page, 'description'));
        return ApiResponse::success([
            'page'       => new PageResource($page, $parentSlug),
            'parentSlug' => $parentSlug ?? null,
        ]);
    }

    public function update(PageRequest $request, string $slug): JsonResponse
    {
        $blogPage                   = BlogPage::whereSlug($slug)->where('agency_id', userAgency('id'))->first();
        $validatedData              = $request->validated();
        $validatedData["agency_id"] = userAgency('id');

        $isSameParent = $request->parent_id && $blogPage->parent_id && $request->parent_id === $blogPage->parent_id;
        $parentChanged = $blogPage->parent_id !== $request->parent_id;
        $slugChanged = $blogPage->slug !== $validatedData['slug'];

        
        // If the slug is changed and is a parent of another page        
        if (
            BlogPage::where('parent_id', $blogPage->id)->exists()
        ) {
            BulkImportRedirectionService::addRedirectionForNewHost($blogPage->slug, $validatedData['slug']);
            // Resetting the cache of all child pages
            $childPages = BlogPage::where('parent_id', $blogPage->id)->get();
            $blogPageCacheService = new BlogPageCacheService();
            foreach ($childPages as $childPage) {
                $blogPageCacheService->resetCache($childPage);
            }
        }
        // Create redirection if the slug is changed and update menu if slug or title is changed
        if ($slugChanged || $blogPage->title !== $validatedData['title']) {
            // Kept the service uniform for updating menu across sections 
            $validatedData['name'] = $validatedData['title'];
            ContentRouteUpdateService::handle($blogPage, $validatedData);
        }
        // Handle redirection if parent is changed
        if ($slugChanged || $parentChanged) {
            $this->handleRedirectionForParentChange($request, $blogPage, $validatedData, $isSameParent);
        }

        $blogPage->update($validatedData);

        $blogPage->parentSlug = PageService::getSlugFromParents($blogPage);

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

    public function deleteBlogPageImage(Request $request): void
    {
        $agency = userAgency();
        if ($galleryableId = BlogPage::whereSlug($request->slug)->where('agency_id', $agency->id)->first()->id) {
            GalleryService::removeGalleryAssociations($request->image_id, $galleryableId, BlogPage::class);
        }
        ApiResponse::noContent();
    }

    public function deleteSelectedPages(Request $request): void
    {
        $agency = userAgency();
        BlogPage::whereIn('slug', $request->blog_page_slugs)->where('agency_id', $agency->id)->delete();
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
            ->where(function($query) use ($request) {
                $query->whereNull('parent_id');
                if (!empty($request['slug'])) {
                    $blogPage = BlogPage::query()
                        ->where('agency_id', userAgency('id'))
                        ->where('slug', $request['slug'])
                        ->first();
                    $query->orWhere('id', $blogPage->parent_id);
                }
            })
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

    public function getCustomForm(Request $request, CustomFormService $customFormService)
    {
        $customFormFields  = $customFormService->customFormFields("slug", $request->slug);
        $renderForFrontend = false;
        $view              = view("fields", compact('customFormFields', 'renderForFrontend'))->render();
        return ApiResponse::success([
            'customFormHtml' => $view,
            'customFormId'   => $customFormFields->first()->custom_form_id,
        ], 'Fetched successfully');
    }

    public function getReusableBlock(Request $request, ReusableBlockService $reusableBlockService)
    {
        $customFormFields  = $reusableBlockService->customFormFields("slug", $request->slug);
        $renderForFrontend = false;
        $view              = view("fields", compact('customFormFields', 'renderForFrontend'))->render();
        return ApiResponse::success([
            'reusableBlockHtml' => $view,
            'reusableBlockId'   => $customFormFields->first()->custom_form_id,
        ], 'Fetched successfully');
    }


    public function getCustomerReview(Request $request, CustomFormService $customFormService)
    {
        $view = '';
        if($request->has('slugs') && $request->slugs){
            $view = $customFormService->getCustomerReview($request->slugs);
        }
        return ApiResponse::success([
            'customerReviewHtml' => $view,
        ], 'Fetched successfully');
    }

    /**
     * Handle redirection for parent change
     * @param Request $request
     * @param BlogPage $blogPage
     * @return void
     */
    public function handleRedirectionForParentChangeOld(Request $request, BlogPage $blogPage, $validatedData, $isSameParent = false)
    {
        $parentSlug = null;
        $oldParentSlug = null;
        if($isSameParent){
            $parentSlug = $blogPage->parent->slug;
            BulkImportRedirectionService::addRedirectionForParentOrSlugChange($blogPage->slug, $validatedData['slug'], $parentSlug, true, $parentSlug);
        }else {
            // TODO:: work on the redirection when  parent or slug is changed
            if ($request->parent_id) {
                $parent = BlogPage::find($request->parent_id);
                $parentSlug = $parent?->slug;
            }
            if ($blogPage->parent_id) {
                $oldParentSlug = $blogPage->parent->slug;
            }
            $parentChanged = (is_null($blogPage->parent_id) && !is_null($request->parent_id)) || ((!is_null($blogPage->parent_id) && $blogPage->parent_id != $request->parent_id));
            BulkImportRedirectionService::addRedirectionForParentOrSlugChange($blogPage->slug, $validatedData['slug'], $parentSlug, $parentChanged, $oldParentSlug);
        }
    }

    /**
     * Handle redirection for parent or slug change
     *
     * @param Request $request
     * @param BlogPage $blogPage
     * @param array $validatedData
     * @param bool $isSameParent
     * @return void
     */
    public function handleRedirectionForParentChange(Request $request, BlogPage $blogPage, array $validatedData, bool $isSameParent = false)
    {
        $originalFullPath = $this->getParentSlug($blogPage);

        // Clone and simulate the updated model
        $simulatedPage = clone $blogPage;
        $simulatedPage->slug = $validatedData['slug'];
        $simulatedPage->parent_id = $request->parent_id;

        // Get new full path after updates
        $newFullPath = $this->getParentSlug($simulatedPage);

        // Only proceed if the full path has changed
        if ($originalFullPath !== $newFullPath) {
            BulkImportRedirectionService::addRedirectionForParentOrSlugChange($originalFullPath, $newFullPath);
        }
        if(!$isSameParent){
            $oldFullSlug = $this->getParentSlug($blogPage);
            \Log::info("Old Full Slug: " . $oldFullSlug);
            $newFullSlug = $this->getParentSlug($simulatedPage);
            \Log::info("New Full Slug: " . $newFullSlug);
            BulkImportRedirectionService::addRedirectionForNewHost($oldFullSlug, $newFullSlug);
            // BulkImportRedirectionService::addRedirectionForParentOrSlugChange($oldFullSlug, $newFullSlug);
        }
    }

    /**
     * Get the parent slug for a page
     * @param BlogPage $page
     * @return string
     */
    public function getParentSlug($page): string
    {
        if(!$page->parent_id){
            return $page->slug;
        }
        $parentSlug = PageService::getSlugFromParents($page);
        return $parentSlug . '/' . $page->slug;
    }
}
