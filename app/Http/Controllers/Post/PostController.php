<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\PostRequest;
use App\Http\Resources\Post\PostResource;
use App\Models\Galleryable;
use App\Models\Post;
use App\Response\ApiResponse;
use App\Services\GalleryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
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
        $validatedData['slug'] = Str::slugify(Post::class, $validatedData['title']);

        $post = Post::create($validatedData);
        if ($request->has("author_id")) {
            $post->authors()->attach($request["author_id"]);
        }

        if ($request->has("post_category_id")) {
            $post->authors()->attach($request["post_category_id"]);
        }

        if ($request->filled('gallery_id')) {
            GalleryService::storeGalleryAssociations($request->gallery_id, $post->id, Post::class);
        }
        Cache::forget("activities_list_" . auth()->user()->slug);

        return ApiResponse::success([
            'id'    => $post->id,
            'label' => $post->title,
        ], 'Created successfully');
    }

    public function show(string $slug): JsonResponse
    {
        return ApiResponse::success([
            'activity' => new PostResource(
                Post::query()
                    ->with('galleries')
                    ->whereSlug($slug)
                    ->whereUserId(auth()->id())
                    ->first()
            )
        ]);
    }

    public function update(PostRequest $request, string $slug): JsonResponse
    {
        $post = Post::whereSlug($slug)->whereUserId(auth()->id())->first();
        $validatedData = $request->validated();

        $post->update($validatedData);

        if ($request->filled('previous_image_id')) {
            GalleryService::removeGalleryAssociations($request->previous_image_id, $post->id, Post::class);
        }
        if ($request->filled('gallery_id')) {
            GalleryService::updateOrCreateGalleryAssociations(['gallery_id' => $request->gallery_id, 'galleryable_id' => $post->id, 'galleryable_type' => Post::class]);
        }

        return ApiResponse::created('Activity updated successfully', Response::HTTP_OK);
    }

    public function destroy(string $slug): JsonResponse
    {
        if ($post = Post::whereSlug($slug)->whereUserId(auth()->user()->id)->first()) {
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
        if ($galleryableId = Post::whereSlug($request->slug)->whereUserId(auth()->id())->first()->id) {
            GalleryService::removeGalleryAssociations($request->image_id, $galleryableId, Post::class);
        }
        Cache::forget("posts_list_" . auth()->user()->slug);

        ApiResponse::noContent();
    }

    public function deleteSelectedPosts(Request $request): void
    {
        Post::whereUserId(auth()->id())->whereIn('slug', $request->post_slugs)->delete();
        Cache::forget("posts_list_" . auth()->user()->slug);
        foreach ($request->post_slugs as $post_slug) {
            Cache::forget($post_slug);
        }
        ApiResponse::noContent();
    }

    public function clone(Request $request)
    {
        $oldPost = Post::whereSlug($request["slug"])->first();
        if ($oldPost) {
            try {
                DB::beginTransaction();
                $post = $oldPost->replicate()->fill([
                    "slug" => Str::slugify(Post::class, $oldPost->title)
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
}
