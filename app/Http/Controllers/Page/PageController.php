<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Page;

use App\Http\Controllers\Controller;
use App\Http\Resources\Page\PageResource;
use App\Response\ApiResponse;
use App\Services\Page\PageService;
use Illuminate\Http\JsonResponse;

class PageController extends Controller
{
    public function __construct(private readonly PageService $pageService)
    {
    }

    public function index(): JsonResponse
    {
        return ApiResponse::success(
            PageResource::collection($this->pageService->getPagesWithLayouts())->resolve()
        );
    }
}
