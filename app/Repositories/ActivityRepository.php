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
     * @param array $activityIds
     * @return Collection<Trip>
     */
    public function getActivities(int $userId, int $count, array $activityIds=[]): Collection
    {
        //return trip activity with default image and is_active having activityIds if present
        return TripActivity::query()
            ->with(['defaultImage'])
            ->withCount('trips')
            ->where([
                'user_id' => $userId,
                'is_active' => true,
                'agency_id' => userAgency('id'),
            ])
            ->when($activityIds, fn($query) => $query->whereIn('id', $activityIds))
            ->limit($count)
            ->when($activityIds, function ($query) use ($activityIds) {
                $order = implode(',', array_map('intval', $activityIds));
                return $query->orderByRaw("FIELD(id, $order)");
            })
            ->get();
    }
}
