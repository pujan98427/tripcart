<?php

declare(strict_types = 1);

namespace App\Services\Block;

use App\Repositories\BlockRepository;
use Illuminate\Database\Eloquent\Collection;

class BlockService
{
    public function __construct(private readonly BlockRepository $blockRepository)
    {
    }

    public function getBlocksWithLayouts(): Collection
    {
        return $this->blockRepository->getBlocksWithLayouts();
    }
}
