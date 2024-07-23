<?php

namespace App\QueryFilters;

class SearchDestination extends Filter
{
    protected function applyFilter($builder)
    {
        $searchTerm = request()->input($this->filterName());

        return $builder->where(function ($query) use ($searchTerm) {
            $query->where('name', 'like', '%' . $searchTerm . '%')
                ->orWhereHas('childDestinations', function ($childQuery) use ($searchTerm) {
                    $childQuery->where('name', 'like', '%' . $searchTerm . '%');
                });
        });
    }
}
