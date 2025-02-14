<?php

namespace App\QueryFilters;

class SearchType extends Filter
{
    protected function applyFilter($builder)
    {
        return $builder->where(function ($query) {
            return $query->where('type', 'like', '%' . request()->input($this->filterName()) . '%');
        });
    }
}
