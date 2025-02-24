<?php

namespace App\QueryFilters;

class ShowDisableReview extends Filter
{
    protected function applyFilter($builder)
    {
        if (request()->input($this->filterName()) == 'false') {
            return $builder->where('disable_review', 0);
        }else {
            return $builder;
        }
    }
}
