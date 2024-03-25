<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Block;

use App\Http\Controllers\Controller;
use App\Http\Resources\Block\BlockResource;
use App\Response\ApiResponse;
use App\Services\Block\BlockService;
use Illuminate\Http\JsonResponse;

class BlockController extends Controller
{
    public function __construct(private readonly BlockService $blockService)
    {
    }

    public function index(): JsonResponse
    {
        return ApiResponse::success(BlockResource::collection($this->blockService->getBlocksWithLayouts())->resolve());
    }
}
