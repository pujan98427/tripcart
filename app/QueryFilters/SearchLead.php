<?php

namespace App\QueryFilters;


class SearchLead extends Filter
{
    protected function applyFilter($builder)
    {
        return $builder->where(function ($query) {
            return $query->where('name', 'like', '%' . request()->input($this->filterName()) . '%');
        });
    }
}
