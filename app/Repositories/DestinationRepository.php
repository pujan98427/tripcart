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
     * @param array $destinationIds
     * @return Collection<Trip>
     */
    public function getDestinations(int $userId, int $count, array $destinationIds=[]): Collection
    {
        //return trip destinations with default image and is_active having destinationIds if present
        return TripDestination::query()
            ->with(['defaultImage'])
            ->where([
                'user_id' => $userId,
                'is_active' => true
            ])
            ->when($destinationIds, fn($query) => $query->whereIn('id', $destinationIds))
            ->limit($count)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
