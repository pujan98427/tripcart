<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Models\Block;
use Illuminate\Database\Eloquent\Collection;

class BlockRepository
{
    public function getBlocksWithLayouts(): Collection
    {
        return Block::query()
            ->with(['layouts'])
            ->orderBy('id')
            ->get();
    }
}
