<?php

namespace App\QueryFilters;

class SortBy extends Filter
{
    protected function applyFilter($query)
    {
        return $query
            ->orderBy(request()->input($this->filterName()), request()->input('sort_order', 'desc'));
    }
}