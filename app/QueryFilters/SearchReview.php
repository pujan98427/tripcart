<?php

namespace App\QueryFilters;

class SearchReview extends Filter
{
    protected function applyFilter($builder)
    {
        return $builder->where(function ($query) {
            return $query->where('title', 'like', '%' . request()->input($this->filterName()) . '%')
            ->orWhere('description', 'like', '%' . request()->input($this->filterName()) . '%')
            ->orWhere('username', 'like', '%' . request()->input($this->filterName()) . '%');
        });
    }
}
