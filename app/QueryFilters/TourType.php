<?php

namespace App\QueryFilters;

class TourType extends Filter
{
    protected function applyFilter($builder)
    {
        return $builder->where(function ($query) {
            return $query->where('type', request()->input($this->filterName()));
        });
    }
}
