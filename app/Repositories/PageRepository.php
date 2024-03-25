<?php

declare(strict_types = 1);

namespace App\Repositories;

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
}
