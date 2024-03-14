<?php

declare(strict_types = 1);

namespace App\Services\Page;

use App\Repositories\PageRepository;
use Illuminate\Database\Eloquent\Collection;

class PageService
{
    public function __construct(private readonly PageRepository $pageRepository)
    {
    }

    public function getPagesWithLayouts(): Collection
    {
        return $this->pageRepository->getPagesWithLayouts();
    }
}
