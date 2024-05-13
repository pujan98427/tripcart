<?php

declare(strict_types = 1);

namespace App\Services\UserPageBlock;

use App\ComponentBuilder\ComponentBuilder;
use App\ComponentBuilder\ComponentBuilderFactory;
use App\Enums\PageType;
use App\Models\Block;
use App\Models\BlockLayout;
use App\Models\Page;
use App\Models\UserPageBlock;
use App\Repositories\PageLayoutRepository;
use App\Repositories\PageRepository;
use App\Repositories\UserPageBlockRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class UserPageBlockService
{
    public function __construct(
        private readonly UserPageBlockRepository $userPageBlockRepository,
        private readonly PageLayoutRepository $pageLayoutRepository,
        private readonly PageRepository $pageRepository
    ) {
    }

    public function destroy(UserPageBlock $userPageBlock): int
    {
        if (Gate::denies('destroy', $userPageBlock)) {
            throw new AccessDeniedHttpException('You are not authorized to delete this block');
        }

        return $this->userPageBlockRepository->destroy([$userPageBlock->id]);
    }

    public function savePageBlockLayouts(Page $page, array $blockLayouts)
    {
        $userId = auth()->id();
        $userBlockLayouts = [];
        foreach ($blockLayouts['user_block_layouts'] as $blockLayout) {
            $userBlockLayouts[] = [
                'user_id' => $userId,
                'page_id' => $page->id,
                'block_layout_id' => $blockLayout['block_layout_id'],
                'order' => $blockLayout['order'],
                'settings' => $blockLayout['layout_settings']?json_encode([['layout_settings'=>$blockLayout['layout_settings']],['style_settings'=>$blockLayout['style_settings']]]):null,
            ];
        }

        Log::info("User Page blocks before deleting" . count($page->userPageBlocks));

        Log::info("blocks before deleting" . count($userBlockLayouts));
        
        $this->userPageBlockRepository->deleteAllByUserIdAndPageId($userId, $page->id);
        
        Log::info("User Page blocks after deleting" . count($page->userPageBlocks));

        Log::info("blocks after deleting" . count($userBlockLayouts));
        
        $page->userPageBlocks()->createMany($userBlockLayouts);
        
        Log::info("User Block Layout count after creation of blocks: " . count($page->userPageBlocks));
        
        Log::info("blocks after creating blocks" . count($userBlockLayouts));

        return $page->userPageBlocks;
    }

    public function renderPage(PageType $pageType, $userId)
    {
        $page = $this->pageRepository->findPageByIdentifier($pageType);

        $renderedHtml = '';
        $userPageBlocks = $this->userPageBlockRepository->getPageBlocks($userId, $page->id);

        foreach ($userPageBlocks as $userPageBlock) {
            $componentBuilder = $this->getComponentBuilder($userPageBlock->blockLayout->block->identifier, $userId);
            if ($componentBuilder) {
                $renderedHtml .= $componentBuilder->renderPage($userPageBlock);
            }
        }

        return $renderedHtml;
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
                $block_layout = BlockLayout::whereId($blockLayoutId)->first();
                $block = $block_layout?$block_layout->block:null;
                $layout_settings = $block->layout_settings? json_decode($block->layout_settings): null;
                $style_settings = $block->style_settings?json_decode($block->style_settings):null;
                $userPageBlocksData[] = [
                    'user_id' => $userId,
                    'page_id' => $page->id,
                    'block_layout_id' => $blockLayoutId,
                    'order' => $index + 1,
                    'settings' => $block?json_encode([['layout_settings'=>$layout_settings],['style_settings'=>$style_settings]]):null,
                ];
            }

            $page->userPageBlocks()->createMany($userPageBlocksData);
        }

        return $page->userPageBlocks;
    }

    private function getComponentBuilder(string $componentType, int $userId): ComponentBuilder|null
    {
        return ComponentBuilderFactory::build($componentType, $userId);
    }
}
