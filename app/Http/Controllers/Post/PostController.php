<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\PostRequest;
use App\Http\Resources\Post\PostResource;
use App\Models\AgencyNavigation;
use App\Models\AgencyNavigationMenu;
use App\Models\Galleryable;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\User;
use App\Response\ApiResponse;
use App\Services\Feature\BulkImportRedirectionService;
use App\Services\Form\CustomFormService;
use App\Services\GalleryService;
use App\Services\Redis\Agency\RedisService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class PostController extends Controller
{
    protected RedisService $redisService;

    public function __construct()
    {
        $this->redisService = new RedisService();
    }

    public function index(): AnonymousResourceCollection
    {
        return PostResource::collection(Post::filteredPostList());
    }

    public function store(PostRequest $request): JsonResponse
    {
        $agency = userAgency();
        $validatedData = $request->validated();
        $validatedData["user_id"] = auth()->id();
        $validatedData["agency_id"] = $agency->id;
        $validatedData["published_on"] = now();
        $validatedData["is_sticky"] = $request->is_sticky ?? false;
        try {
            DB::beginTransaction();
            $post = Post::create($validatedData);

            if ($request->has("post_category_id")) {
                $post->postCategories()->attach($request["post_category_id"]);
            }

            if ($request->filled('gallery_id')) {
                GalleryService::storeGalleryAssociations($request->gallery_id, $post->id, Post::class);
            }
            DB::commit();
            $this->redisService->flushAll('homepage-post-list');
            Artisan::call('app:generate-sitemap',['agencyId'=>$post->agency_id]);
            return ApiResponse::success([
                'id'    => $post->id,
                'label' => $post->title,
            ], 'Created successfully');

        } catch (\Exception $exception) {
            DB::rollBack();

            return ApiResponse::error([], 'Error Occurred, try contact system admin.');
        }


    }

    public function show(string $slug, CustomFormService $customFormService): JsonResponse
    {
        $post = Post::query()
            ->with('galleries')
            ->whereSlug($slug)
            ->where('agency_id', userAgency('id'))
            ->first();
        if (!$post) {
            return ApiResponse::error([], 'Post not found', Response::HTTP_NOT_FOUND);
        }
        $post->description = $customFormService->decodeDescription(data_get($post, 'description'));
        return ApiResponse::success([
            'post' => new PostResource($post)
        ]);
    }

    public function update(PostRequest $request, string $slug): JsonResponse
    {
        $post = Post::whereSlug($slug)->where('agency_id', userAgency('id'))->first();
        $validatedData = $request->validated();
        $validatedData["is_sticky"] = $request->is_sticky ?? false;
        // Create redirection if the slug is changed
        if ($post && $post->slug != $validatedData['slug']) {
            BulkImportRedirectionService::addNewRediretcion($post->slug, $validatedData['slug']);
            //check in menu table if the menu is using the old slug and update it
            $menuIds = AgencyNavigation::whereAgencyId(userAgency('id'))->pluck('id');
            $navigationMenu = AgencyNavigationMenu::whereIn('agency_navigation_id', $menuIds)->where('initial_slug','like' ,"%$post->slug%")->get();
            foreach ($navigationMenu as $menu) {
                $menu->initial_slug = "/blog".'/'.$validatedData['slug'];
                $menu->save();
            }
        }
        if ($request->has("post_category_id")) {
            $post->postCategories()->sync($request["post_category_id"]);
        }

        if ($request->filled('gallery_id') && $request->gallery_id != $post->galleries->first()?->id) {
            GalleryService::removeAllGalleryAssociations($post->id, Post::class);
            GalleryService::updateOrCreateGalleryAssociations(['gallery_id' => $request->gallery_id, 'galleryable_id' => $post->id, 'galleryable_type' => Post::class]);
        }
        $post->update($validatedData);
        $this->redisService->flushAll('homepage-post-list');
        Artisan::call('app:generate-sitemap',['agencyId'=>$post->agency_id]);
        return ApiResponse::success(['post' => new PostResource($post)], 'Post updated successfully', Response::HTTP_OK);
    }

    public function destroy(string $slug): JsonResponse
    {
        if ($post = Post::whereSlug($slug)->where('agency_id', userAgency('id'))->first()) {
            Galleryable::where([
                ['galleryable_id', $post->id],
                ['galleryable_type', Post::class],
            ])->delete();
            $this->redisService->flushAll('homepage-post-list');

            $post->delete();
        }
        return ApiResponse::noContent();
    }

    public function deletePostImage(Request $request): void
    {
        $agency = userAgency();
        if ($galleryableId = Post::whereSlug($request->slug)->where('agency_id', $agency->id)->first()->id) {
            GalleryService::removeGalleryAssociations($request->image_id, $galleryableId, Post::class);
        }
        ApiResponse::noContent();
    }

    public function deleteSelectedPosts(Request $request): void
    {
        $agency = userAgency();
        Post::where('agency_id', $agency->id)->whereIn('slug', $request->post_slugs)->delete();
        $this->redisService->flushAll('homepage-post-list');
        ApiResponse::noContent();
    }

    public function clone(Request $request)
    {
        $oldPost = Post::query()
            ->where('agency_id', userAgency('id'))
            ->whereSlug($request["slug"])
            ->first();
        if ($oldPost) {
            try {
                DB::beginTransaction();
                $post = $oldPost->replicate()->fill([
                    "title"     => $oldPost->title . " Copy",
                    "slug"      => Str::slugify(Post::class, $oldPost->title),
                    "published" => false
                ]);
                $post->save();
                if ($oldPost->authors) {
                    $post->authors()->attach($oldPost->authors->pluck("id")->toArray());
                }

                if ($oldPost->postCategories) {
                    $post->postCategories()->attach($oldPost->postCategories->pluck("id")->toArray());
                }

                if ($oldPost->galleries->count()) {
                    GalleryService::storeGalleryAssociations($oldPost->galleries->first()->id, $post->id, Post::class);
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
        $agency = userAgency();
        return ApiResponse::success([
            'postCategories' => PostCategory::query()
                ->select(['id', 'title as label', 'slug'])
                ->where('agency_id', $agency->id)
                ->whereStatus(true)
                ->latest()
                ->get(),

            'authors'       => User::query()
                ->selectRaw('id, CONCAT(first_name, " ", last_name) as label, slug')
                ->where('agency_id', $agency->id)
                ->where("is_active", true)
                ->latest()
                ->get(),
            'author_id'     => auth()->id(),
            'fileUploadUrl' => url("/"),
        ], 'Fetched successfully');
    }

    public function getPostsList()
    {
        return ApiResponse::success([
            'posts' => Post::where('agency_id', userAgency('id'))->select(['id', 'title as label'])->where('published', 1)->get()
        ]);
    }

    public function getPostsForPageBuilder(Request $request)
    {
        $agency = userAgency();
        $count = $request->count?($request->count):3;
        $layout_settings = $request->layout_settings ? ($request->layout_settings) : null;

        if ($layout_settings && $layout_settings[2]) {
            if ($layout_settings[2]['value'] == 'latest_posts') {
                $paginated_posts = Post::with(["galleries", "postCategories:id,title,slug"])
                    ->where('agency_id', $agency->id)
                    ->wherePublished(true)
                    ->latest()
                    ->take($count)
                    ->get();
            } else {
                if ($layout_settings[2]['posts_id']) {
                    $post_ids = Arr::pluck($layout_settings[2]['posts_id'], 'id');
                    $paginated_posts = Post::with(["galleries", "postCategories:id,title,slug"])
                    ->where('agency_id', $agency->id)
                    ->wherePublished(true)
                    ->whereIn('id', $post_ids)
                    ->take($count)
                    ->when($post_ids, function ($query) use ($post_ids) {
                        $order = implode(',', array_map('intval', $post_ids));
                        return $query->orderByRaw("FIELD(id, $order)");
                    })
                    ->get();
                }else{
                    $paginated_posts = Post::with(["galleries", "postCategories:id,title,slug"])
                    ->where('agency_id', $agency->id)
                    ->wherePublished(true)
                    ->latest()
                    ->whereIn('id', [])
                    ->take($count)
                    ->get();
                }
            }
        } else {
            $paginated_posts = Post::with(["galleries", "postCategories:id,title,slug"])
            ->where('agency_id', $agency->id)
            ->wherePublished(true)
            ->latest()
            ->take($count)
            ->get();
        }
        $posts = collect($paginated_posts)->map(function ($post) {
            $description = json_decode($post->description, true);
            $post->blocks = is_array($description) ? $description["blocks"] : [];
            //            remove html tags and get first 210 characters for short description
            $post->short_description =  strip_tags(substr(collect($post->blocks)->where("type", "paragraph")->first()["data"]["text"] ?? "", 0, 210)) ;
            $post->featured_image = $post->galleries->count() ? GalleryService::getFullStorageImagePath($post->galleries->first()->full_path) : null;

            return $post;
        });
        return ['posts' => $posts];

    }
}
