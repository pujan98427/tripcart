<?php

namespace App\QueryFilters;


class SearchRedirection extends Filter
{
    protected function applyFilter($builder)
    {
        return $builder
            ->where(function ($query) {
                return $query->where('from', 'like', '%' . request()->input('search_redirection') . '%');
            });
    }
}
