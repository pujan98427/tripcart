<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Http\Resources\Post\PostResource;
use App\Models\Post;
use App\Response\ApiResponse;
use App\Services\Page\PageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct(PageService $pageService)
    {
    }

    public function index(): JsonResponse
    {
        return ApiResponse::success(
            PostResource::collection(Post::all())->resolve()
        );
    }

    public function store(Request $request)
    {
        dd($request->all());
    }
}
