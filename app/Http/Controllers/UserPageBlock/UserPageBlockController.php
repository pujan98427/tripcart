<?php

declare(strict_types = 1);

namespace App\Http\Controllers\UserPageBlock;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserPageBlock\UserPageBlockRequest;
use App\Http\Resources\UserPageBlock\UserPageBlockResource;
use App\Models\Page;
use App\Models\UserPageBlock;
use App\Response\ApiResponse;
use App\Services\BrevoService;
use App\Services\Redis\Agency\RedisService;
use App\Services\UserPageBlock\UserPageBlockService;
use Illuminate\Http\JsonResponse;

class UserPageBlockController extends Controller
{
    public function __construct(private readonly UserPageBlockService $userPageBlockService,
                                private readonly RedisService $redisService)
    {
    }

    public function store(UserPageBlockRequest $request, Page $page): JsonResponse
    {
        if (! userAgency('website_configured')) {
            userAgency()->update(['website_configured' => true]);
            $brevo = new BrevoService(intval(config('travel-sass.trip_cart_user_list_id')));
            $res = $brevo->updateWebsiteCustomized(userAgency()->user->email);
        }
        $this->redisService->flushAll('homepage-activities-list');
        $this->redisService->flushAll('homepage-post-list');
        $this->redisService->flushAll('homepage-destination-list');
        $this->redisService->flushAll('homepage-tour-list');
        $this->redisService->flushAll('navigation');

        return ApiResponse::success(
            UserPageBlockResource::collection(
                $this->userPageBlockService->savePageBlockLayouts($page, $request->validated())
            )->resolve()
        );
    }

    public function index(Page $page): JsonResponse
    {
        return ApiResponse::success(
            UserPageBlockResource::collection($this->userPageBlockService->getPageBlocks($page))->resolve()
        );
    }

    public function destroy(UserPageBlock $userPageBlock): JsonResponse
    {
        $this->userPageBlockService->destroy($userPageBlock);

        return ApiResponse::noContent();
    }
}
