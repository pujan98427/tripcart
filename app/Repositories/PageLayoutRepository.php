<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Models\PageLayout;

class PageLayoutRepository
{
    public function getFirstLayout(int $pageId)
    {
        return PageLayout::query()
            ->where('page_id', $pageId)
            ->first();
    }
}
