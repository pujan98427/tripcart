<?php

declare(strict_types=1);

namespace App\Services\UserPageBlock;

use App\ComponentBuilder\ComponentBuilder;
use App\ComponentBuilder\ComponentBuilderFactory;
use App\Enums\PageType;
use App\Models\BlockLayout;
use App\Models\Page;
use App\Models\UserPageBlock;
use App\Repositories\PageLayoutRepository;
use App\Repositories\PageRepository;
use App\Repositories\UserPageBlockRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
class UserPageBlockService
{
    public function __construct(
        private readonly UserPageBlockRepository $userPageBlockRepository,
        private readonly PageLayoutRepository    $pageLayoutRepository,
        private readonly PageRepository          $pageRepository
    )
    {
    }

    public function destroy(UserPageBlock $userPageBlock): int
    {
        return $this->userPageBlockRepository->destroy([$userPageBlock->id]);
    }

    public function savePageBlockLayouts(Page $page, array $blockLayouts)
    {
        $userId           = auth()->id();
        $userBlockLayouts = [];
        foreach ($blockLayouts['user_block_layouts'] as $blockLayout) {
            $userBlockLayouts[] = [
                'user_id'         => $userId,
                'agency_id'       => userAgency('id'),
                'page_id'         => $page->id,
                'block_layout_id' => $blockLayout['block_layout_id'],
                'order'           => $blockLayout['order'],
                'settings'        => $blockLayout['layout_settings'] ? json_encode([['layout_settings' => $blockLayout['layout_settings']], ['style_settings' => $blockLayout['style_settings']]]) : null,
            ];
        }
        if (count($userBlockLayouts) > 0) {
            $userPageBlock = UserPageBlock::where('id', $blockLayouts['user_block_layouts'][0]['id'])->first();
            if ($userPageBlock && $userPageBlock->agency_id !== userAgency('id')) {
                throw new AccessDeniedHttpException('To save your settings, please close all other open instances of the website builder. Multiple instances from different workspaces are currently active. Saving now may overwrite content on your other sites with content on this site.');
            }
        }
        $this->userPageBlockRepository->deleteAllByUserIdAndPageId($userId, $page->id);

        $pageLayouts = $page->userPageBlocks()->createMany($userBlockLayouts);
        return $pageLayouts;
    }

    public function renderPage(PageType $pageType, $userId)
    {
        $result = $this->renderPageWithSchemas($pageType, $userId);
        return $result['html'];
    }

    public function renderPageWithSchemas(PageType $pageType, $userId): array
    {
        $page = $this->pageRepository->findPageByIdentifier($pageType);

        $renderedHtml = '';
        $allFaqSchemas = [];
        $userPageBlocks = $this->userPageBlockRepository->getPageBlocks($userId, $page->id);

        foreach ($userPageBlocks as $userPageBlock) {
            $componentBuilder = $this->getComponentBuilder(data_get($userPageBlock, 'blockLayout.block.identifier'), $userId);
            if ($componentBuilder) {
                $renderedHtml .= $componentBuilder->renderPage($userPageBlock);
                
                // Collect FAQ schemas from FaqsSection components
                if ($componentBuilder instanceof \App\ComponentBuilder\FaqsSection) {
                    $faqSchemas = $componentBuilder->generateFaqSchemas();
                    $allFaqSchemas = array_merge($allFaqSchemas, $faqSchemas);
                }
            }
        }

        return [
            'html' => $renderedHtml,
            'faq_schemas' => $allFaqSchemas
        ];
    }

    public function getPageBlocks(Page $page): Collection
    {
        $userId         = auth()->id();
        $userPageBlocks = $this->userPageBlockRepository->getPageBlocks($userId, $page->id);
        if ($userPageBlocks->isEmpty()) {
            return $this->createInitialPageBlocks($userId, $page);
        }

        return $userPageBlocks;
    }

    private function createInitialPageBlocks(int $userId, Page $page): Collection
    {
        $pageLayout = $this->pageLayoutRepository->getFirstLayout($page->id);
        $agency     = userAgency();

        $pageLayout->userPageLayouts()->updateOrCreate(
            [
                'user_id'        => $userId,
                'agency_id'      => userAgency('id'),
                'page_layout_id' => $pageLayout->id
            ]
        );

        if ($pageLayout->blockLayouts->isNotEmpty()) {
            $blockLayoutIds     = $pageLayout->blockLayouts->pluck('id');
            $userPageBlocksData = [];
            foreach ($blockLayoutIds as $index => $blockLayoutId) {
                $block_layout         = BlockLayout::whereId($blockLayoutId)->first();
                $block                = $block_layout ? $block_layout->block : null;
                $layout_settings      = $block->layout_settings ? json_decode($block->layout_settings) : null;
                $style_settings       = $block->style_settings ? json_decode($block->style_settings) : null;
                if ($block->identifier==='header') {
                    $layout_settings[2]->value = $agency->title;
                }
                if ($block->identifier === 'mid_footer') {
                    $layout_settings[4]->features[2][1]->value = ($agency->address1?$agency->address1:'')
                                        .($agency->address2?', '.$agency->address2:'')
                                        .($agency->city?', '.$agency->city:'')
                                        .($agency->state?', '.$agency->state:'')
                                        .($agency->zipcode?', '.$agency->zipcode:'')
                                        .($agency->countryDetails?', '.$agency->countryDetails->name:'');
                }
                if ($block->identifier === 'footer') {
                    $layout_settings[0]->value = "Copyright © ".$agency->created_at->format('Y')."-{current_year}";
                }
                $userPageBlocksData[] = [
                    'user_id'         => $userId,
                    'page_id'         => $page->id,
                    'block_layout_id' => $blockLayoutId,
                    'order'           => $index + 1,
                    'agency_id'       => $agency->id,
                    'settings'        => $block ? json_encode([['layout_settings' => $layout_settings], ['style_settings' => $style_settings]]) : null,
                ];
            }

            $page->userPageBlocks()->createMany($userPageBlocksData);
        }

        return $page->userPageBlocks->where('agency_id', $agency->id);
    }

    private function getComponentBuilder(string $componentType, int $userId): ComponentBuilder|null
    {
        return ComponentBuilderFactory::build($componentType, $userId);
    }
}
