<?php

declare(strict_types = 1);

namespace App\Http\Controllers\PageComponent;

use App\Enums\PageType;
use App\Http\Controllers\Controller;
use App\Http\Requests\PageComponent\PageComponentRequest;
use App\Http\Resources\PageComponent\PageComponentResource;
use App\Models\PageComponent;
use App\Response\ApiResponse;
use App\Services\PageComponent\PageComponentService;
use Illuminate\Http\JsonResponse;

class PageComponentController extends Controller
{
    public function __construct(private readonly PageComponentService $pageComponentService)
    {
    }

    public function index(PageType $pageType): JsonResponse
    {
        return ApiResponse::success(
            PageComponentResource::collection($this->pageComponentService->getPageComponents($pageType))->resolve()
        );
    }

    public function store(PageComponentRequest $request): JsonResponse
    {
        return ApiResponse::success(
            PageComponentResource::make($this->pageComponentService->updateOrCreate($request->validated()))->resolve()
        );
    }

    public function destroy(PageComponent $pageComponent): JsonResponse
    {
        $this->pageComponentService->delete($pageComponent);

        return ApiResponse::noContent();
    }
}
