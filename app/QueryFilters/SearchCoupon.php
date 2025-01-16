<?php

namespace App\QueryFilters;

class SearchCoupon extends Filter
{
    protected function applyFilter($builder)
    {
        return $builder
            ->where(function ($query) {
                return $query
                    ->where('title', 'like', '%' . request()->input($this->filterName()) . '%')
                    ->orWhere('code', 'like', '%' . request()->input($this->filterName()) . '%')
                    ->orWhere('value', 'like', '%' . request()->input($this->filterName()) . '%');
            });
    }
}
