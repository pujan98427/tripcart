<?php

namespace App\QueryFilters;

class SearchActivityId extends Filter
{
    protected function applyFilter($builder)
    {
        return $builder->where(function ($query) {
            return $query->whereHas('activities', function ($query) {
                return $query->where('trip_activity_id', request()->input($this->filterName()));
            });
        });
    }
}
