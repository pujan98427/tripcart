<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Models\UserPageBlock;
use Illuminate\Database\Eloquent\Collection;

class UserPageBlockRepository
{
    public function getPageBlocks(int $userId, int $pageId): Collection
    {
        return UserPageBlock::query()
            ->with(['blockLayout', 'blockLayout.block', 'user'])
            ->where(
                [
                    'user_id' => $userId,
                    'page_id' => $pageId,
                    'agency_id' => userAgency('id') ?? agency('id'),
                ]
            )
            ->orderBy('order')
            ->get();
    }

    public function destroy(array $ids): int
    {
        return UserPageBlock::destroy($ids);
    }

    public function deleteAllByUserIdAndPageId(int $userId, int $pageId)
    {
        return UserPageBlock::query()
            ->where([
                'user_id' => $userId,
                'page_id' => $pageId,
                'agency_id' => userAgency('id'),
            ])
            ->delete();
    }
}
