<?php

namespace App\QueryFilters;


use App\Models\Trip;
use Illuminate\Database\Eloquent\Builder;

class SearchLead extends Filter
{
    protected function applyFilter($builder)
    {
        return $builder->where(function ($query) {
            return $query->where('name', 'like', '%' . request()->input($this->filterName()) . '%')
                ->orWhere('email', 'like', '%' . request()->input($this->filterName()) . '%')
                ->orWhereHasMorph('pageable', '*', function (Builder $query, string $type) {
                    $column = $type === Trip::class ? 'name' : 'title';
                    $query->where($column, 'like', '%' . request()->input($this->filterName()) . '%');
                });
        });
    }
}
