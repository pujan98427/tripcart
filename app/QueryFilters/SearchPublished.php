<?php

namespace App\QueryFilters;

class SearchPublished extends Filter
{
    protected function applyFilter($builder)
    {
        $status_value = request()->input($this->filterName());
        if ($status_value == 'published') {
            $status_value = true;
        } else {
            $status_value = false;
        }
        return $builder->where(function ($query) use ($status_value) {
            return $query->where('is_published', $status_value);
        });
    }
}
