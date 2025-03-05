<?php

namespace App\QueryFilters;

class SearchCategory extends Filter
{
    protected function applyFilter($builder)
    {
        return $builder->where(function ($query) {
            return $query->whereHas('postCategories', function ($query) {
                return $query->where('post_category_id', request()->input($this->filterName()));
            });
        });
    }
}
