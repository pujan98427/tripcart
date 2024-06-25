<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\PostRequest;
use App\Http\Resources\Post\PostResource;
use App\Models\Galleryable;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\User;
use App\Response\ApiResponse;
use App\Services\GalleryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class PostController extends Controller
{

    public function index(): AnonymousResourceCollection
    {
        return PostResource::collection(Post::filteredPostList());
    }

    public function store(PostRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $validatedData["user_id"] = auth()->id();
        $validatedData["agency_id"] = auth()->user()->agency_id;
        $validatedData["published_on"] = now();
        try {
            DB::beginTransaction();
            $post = Post::create($validatedData);

            if ($request->has("post_category_id")) {
                $post->postCategories()->attach($request["post_category_id"]);
            }

            if ($request->filled('gallery_id')) {
                GalleryService::storeGalleryAssociations($request->gallery_id, $post->id, Post::class);
            }
            Cache::forget("posts_list_" . auth()->user()->slug);

            DB::commit();
            return ApiResponse::success([
                'id'    => $post->id,
                'label' => $post->title,
            ], 'Created successfully');

        } catch (\Exception $exception) {
            DB::rollBack();

            return ApiResponse::error([], 'Error Occurred, try contact system admin.');
        }


    }

    public function show(string $slug): JsonResponse
    {
        return ApiResponse::success([
            'post' => new PostResource(
                Post::query()
                    ->with('galleries')
                    ->whereSlug($slug)
                    ->whereUserId(auth()->id())
                    ->where('agency_id', auth()->user()->agency_id)
                    ->first()
            )
        ]);
    }

    public function update(PostRequest $request, string $slug): JsonResponse
    {
        $post = Post::whereSlug($slug)->whereUserId(auth()->id())->where('agency_id', auth()->user()->agency_id)->first();
        $validatedData = $request->validated();

        $post->update($validatedData);

        if ($request->has("post_category_id")) {
            $post->postCategories()->sync($request["post_category_id"]);
        }

        if ($request->filled('previous_image_id')) {
            GalleryService::removeGalleryAssociations($request->previous_image_id, $post->id, Post::class);
        }
        if ($request->filled('gallery_id')) {
            GalleryService::updateOrCreateGalleryAssociations(['gallery_id' => $request->gallery_id, 'galleryable_id' => $post->id, 'galleryable_type' => Post::class]);
        }

        return ApiResponse::created('Post updated successfully', Response::HTTP_OK);
    }

    public function destroy(string $slug): JsonResponse
    {
        if ($post = Post::whereSlug($slug)->whereUserId(auth()->user()->id)->where('agency_id', auth()->user()->agency_id)->first()) {
            Galleryable::where([
                ['galleryable_id', $post->id],
                ['galleryable_type', Post::class],
            ])->delete();

            $post->delete();
        }
        return ApiResponse::noContent();
    }

    public function deletePostImage(Request $request): void
    {
        if ($galleryableId = Post::whereSlug($request->slug)->whereUserId(auth()->id())->where('agency_id', auth()->user()->agency_id)->first()->id) {
            GalleryService::removeGalleryAssociations($request->image_id, $galleryableId, Post::class);
        }
        Cache::forget("posts_list_" . auth()->user()->slug);

        ApiResponse::noContent();
    }

    public function deleteSelectedPosts(Request $request): void
    {
        Post::whereUserId(auth()->id())->where('agency_id', auth()->user()->agency_id)->whereIn('slug', $request->post_slugs)->delete();
        Cache::forget("posts_list_" . auth()->user()->slug);
        foreach ($request->post_slugs as $post_slug) {
            Cache::forget($post_slug);
        }
        ApiResponse::noContent();
    }

    public function clone(Request $request)
    {
        $oldPost = Post::query()
            ->whereUserId(auth()->id())
            ->where('agency_id', auth()->user()->agency_id)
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
        return ApiResponse::success([
            'postCategories' => PostCategory::query()
                ->select(['id', 'title as label', 'slug'])
                ->whereUserId(auth()->id())
                ->where('agency_id', auth()->user()->agency_id)
                ->whereStatus(true)
                ->latest()
                ->get(),

            'authors'       => User::query()
                ->selectRaw('id, CONCAT(first_name, " ", last_name) as label, slug')
                    ->where(function($q){
                        $q->where('agency_id', auth()->user()->agency_id)
                            ->orWhere('agency_id', null);
                    })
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
            'posts' => Post::where('user_id',auth()->user()->id)->where('agency_id', auth()->user()->agency_id)->select(['id', 'title as label'])->where('published', 1)->get()
        ]);
    }

    public function getPostsForPageBuilder(Request $request)
    {
        $count = $request->count?($request->count):3;
        $layout_settings = $request->layout_settings ? ($request->layout_settings) : null;

        if ($layout_settings && $layout_settings[2]) {
            if ($layout_settings[2]['value'] == 'latest_posts') {
                $paginated_posts = Post::with(["galleries", "postCategories:id,title,slug"])
                    ->whereUserId(auth()->user()->id)
                    ->where('agency_id', auth()->user()->agency_id)
                    ->wherePublished(true)
                    ->latest()
                    ->take($count)
                    ->get();
            } else {
                if ($layout_settings[2]['posts_id']) {
                    $post_ids = Arr::pluck($layout_settings[2]['posts_id'], 'id');
                    $paginated_posts = Post::with(["galleries", "postCategories:id,title,slug"])
                    ->whereUserId(auth()->user()->id)
                    ->where('agency_id', auth()->user()->agency_id)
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
                    ->whereUserId(auth()->user()->id)
                    ->where('agency_id', auth()->user()->agency_id)
                    ->wherePublished(true)
                    ->latest()
                    ->take($count)
                    ->get();
                }
            }
        } else {
            $paginated_posts = Post::with(["galleries", "postCategories:id,title,slug"])
            ->whereUserId(auth()->user()->id)
            ->where('agency_id', auth()->user()->agency_id)
            ->wherePublished(true)
            ->latest()
            ->take($count)
            ->get();
        }
        $posts = collect($paginated_posts)->map(function ($post) {
            $description = json_decode($post->description, true);
            $post->blocks = is_array($description) ? $description["blocks"] : [];
            //            remove html tags and get first 55 characters for short description
            $post->short_description =  strip_tags(substr(collect($post->blocks)->where("type", "paragraph")->first()["data"]["text"] ?? "", 0, 55)) ;
            $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePathWithUser($post->galleries->first()->image, auth()->user()->id) : null;

            return $post;
        });
        return ['posts' => $posts];

    }
}
