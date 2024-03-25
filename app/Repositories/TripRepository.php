<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Models\Trip;
use Illuminate\Database\Eloquent\Collection;

class TripRepository
{
    /**
     * @param int $userId
     * @return Collection<Trip>
     */
    public function getTripsWithMostViews(int $userId): Collection
    {
        return Trip::query()
            ->with(['destinations', 'defaultImage'])
            ->where([
                'user_id' => $userId,
                'initial_factory' => false,
                'is_active' => true
            ])
            ->limit(3)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
