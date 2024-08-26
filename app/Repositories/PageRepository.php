<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Enums\PageType;
use App\Models\Page;
use Illuminate\Database\Eloquent\Collection;

class PageRepository
{
    public function getPagesWithLayouts(): Collection
    {
        return Page::query()
            ->with(['layouts'])
            ->orderBy('id')
            ->get();
    }

    public function findPageByIdentifier(PageType $pageType): Page
    {
        /** @var Page $page */
        $page = Page::query()
            ->where('identifier', $pageType)
            ->firstOrFail();

        return $page;
    }
}
