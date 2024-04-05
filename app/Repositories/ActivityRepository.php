<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Models\TripActivity;
use Illuminate\Database\Eloquent\Collection;

class ActivityRepository
{
    /**
     * @param int $userId
     * @param int $count //number of activity to forward
     * @return Collection<Trip>
     */
    public function getActivities(int $userId, int $count): Collection
    {
        return TripActivity::query()
            ->with(['defaultImage'])
            ->withCount('trips')
            ->where([
                'user_id' => $userId,
                'is_active' => true
            ])
            ->limit($count)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
