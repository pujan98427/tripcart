<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Models\Trip;
use Illuminate\Database\Eloquent\Collection;

class TripRepository
{
    /**
     * @param int $userId
     * @param int $no_of_trips
     * @param string $trip_filter //dtermine the trip filter as custom or based on discount
     * @param array $tripIds
     * @return Collection<Trip>
     */
    public function getTrips(int $userId,int $no_of_trips=3,string $trip_filter='based_on_discount',array $tripIds=[]): Collection
    {
        //return trip with default image and is_active and show trips having discount if trip_filter value is based on discount otherwise having tripIds if present
        if ($trip_filter=='based_on_discount') {
            return Trip::query()
                ->with(['destinations', 'defaultImage','defaultPrice','difficultyLevel'])
                ->where([
                    'user_id' => $userId,
                    'initial_factory' => false,
                    'is_active' => true,
                    'agency_id' => userAgency('id'),
                ])
                ->whereHas('defaultPrice', fn($query) => $query->whereColumn('crossed_price','>', 'selling_price'))
                ->limit($no_of_trips)
                ->orderBy('created_at', 'desc')
                ->get();
        }else{
            return Trip::query()
                ->with(['destinations', 'defaultImage','defaultPrice','difficultyLevel'])
                ->where([
                    'user_id' => $userId,
                    'initial_factory' => false,
                    'is_active' => true,
                    'agency_id' => userAgency('id'),
                ])
                ->when($tripIds, fn($query) => $query->whereIn('id', $tripIds))
                ->limit($no_of_trips)
                ->when($tripIds, function ($query) use ($tripIds) {
                    $order = implode(',', array_map('intval', $tripIds));
                    return $query->orderByRaw("FIELD(id, $order)");
                })
                ->get();
        }
    }
}
