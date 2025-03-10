<?php

namespace App\QueryFilters;

class SearchDestinationId extends Filter
{
    protected function applyFilter($builder)
    {
        return $builder->where(function ($query) {
            return $query->whereHas('destinations', function ($query) {
                return $query->where('trip_destination_id', request()->input($this->filterName()));
            });
        });
    }
}
