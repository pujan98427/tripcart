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
    public function getDestinations(int $userId, array $destinationIds=[]): Collection
    {
        //return trip destinations with default image and is_active having destinationIds if present
        return TripDestination::query()
            ->with(['parentDestination','defaultImage','defaultImage.image','trips'])
            ->where([
                'is_active' => true,
                'agency_id' => userAgency('id') ?? agency('id'),
            ])
            ->when($destinationIds, fn($query) => $query->whereIn('id', $destinationIds))
            ->when($destinationIds, function ($query) use ($destinationIds) {
                $order = implode(',', array_map('intval', $destinationIds));
                return $query->orderByRaw("FIELD(id, $order)");
            })
            ->with(
                [
                    'childDestinations' => function ($query) {
                        $query->withCount(['trips'=>function($builder){
                            $builder->where('is_published',true);
                        }]);
                    }
                ]
            )
            ->withCount(['trips'=>function($builder){
                $builder->where('is_published',true);
            }])
            ->get();
    }
}
