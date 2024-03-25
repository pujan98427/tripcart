<?php

declare(strict_types = 1);

namespace App\Services\UserPageBlock;

use App\Models\Page;
use App\Repositories\PageLayoutRepository;
use App\Repositories\UserPageBlockRepository;
use Illuminate\Database\Eloquent\Collection;

class UserPageBlockService
{
    public function __construct(
        private readonly UserPageBlockRepository $userPageBlockRepository,
        private readonly PageLayoutRepository $pageLayoutRepository
    ) {
    }

    public function getPageBlocks(Page $page): Collection
    {
        $userId = auth()->id();
        $userPageBlocks = $this->userPageBlockRepository->getPageBlocks($userId, $page->id);
        if ($userPageBlocks->isEmpty()) {
            return $this->createInitialPageBlocks($userId, $page);
        }

        return $userPageBlocks;
    }

    private function createInitialPageBlocks(int $userId, Page $page): Collection
    {
        $pageLayout = $this->pageLayoutRepository->getFirstLayout($page->id);
        $pageLayout->userPageLayouts()->updateOrCreate(
            [
                'user_id' => $userId,
                'page_layout_id' => $pageLayout->id
            ]
        );

        if ($pageLayout->blockLayouts->isNotEmpty()) {
            $blockLayoutIds = $pageLayout->blockLayouts->pluck('id');
            $userPageBlocksData = [];
            foreach ($blockLayoutIds as $index => $blockLayoutId) {
                $userPageBlocksData[] = [
                    'user_id' => $userId,
                    'page_id' => $page->id,
                    'block_layout_id' => $blockLayoutId,
                    'order' => $index + 1
                ];
            }

            $page->userPageBlocks()->createMany($userPageBlocksData);
        }

        return $page->userPageBlocks;
    }
}
