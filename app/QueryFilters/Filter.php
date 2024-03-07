<?php

namespace App\QueryFilters;

use Closure;
use Illuminate\Support\Str;

abstract class Filter
{
    public function handle($request, Closure $next)
    {
        if (!request()->input($this->filterName())) {
            return $next($request);
        }

        $query = $next($request);

        return $this->applyFilter($query);
    }

    protected abstract function applyFilter($query);

    protected function filterName()
    {
        return Str::snake(class_basename($this));
    }
}
