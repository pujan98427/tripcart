<?php

namespace App\QueryFilters;

class SearchRating extends Filter
{
    protected function applyFilter($builder)
    {
        return $builder->where(function ($query) {
            return $query->where('rating', 'like', '%' . request()->input($this->filterName()) . '%');
        });
    }
}
