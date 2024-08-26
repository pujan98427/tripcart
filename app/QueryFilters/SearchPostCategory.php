<?php

namespace App\QueryFilters;

class SearchPostCategory extends Filter
{
    protected function applyFilter($builder)
    {
        return $builder->where(function ($query) {
            return $query->where('title', 'like', '%' . request()->input($this->filterName()) . '%');
        });
    }
}
