<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Models\TripDestination;
use Illuminate\Database\Eloquent\Collection;

class DestinationRepository
{
    /**
     * @param int $userId
     * @param int $count
     * @return Collection<Trip>
     */
    public function getDestinations(int $userId, int $count): Collection
    {
        return TripDestination::query()
            ->with(['defaultImage'])
            ->where([
                'user_id' => $userId,
                'is_active' => true
            ])
            ->limit($count)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
