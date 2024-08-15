<?php

namespace App\QueryFilters;


class SearchBooking extends Filter
{
    protected function applyFilter($builder)
    {
        return $builder
            ->where(function ($query) {
                $filterValue = request()->input($this->filterName());
                $searchVal = $filterValue;
                if(str_contains(request()->input($this->filterName()), 'Mr.')){
                    $searchVal = str_replace('Mr. ', '', $filterValue);
                } else if(str_contains($filterValue, 'Ms.')){
                    $searchVal = str_replace('Ms. ', '', $filterValue);
                } else if(str_contains($filterValue, 'Miss')){
                    $searchVal = str_replace('Miss ', '', $filterValue);
                }else if(str_contains($filterValue, 'Mrs.')){
                    $searchVal = str_replace('Mrs. ', '', $filterValue);
                }  else if(str_contains($filterValue, '#')){
                    $searchVal = str_replace('#', '', $filterValue);
                }

                return $query->where('slug', 'like', '%' . $searchVal . '%')
                            ->orWhereHas('leadTraveller', function ($q) use ($searchVal){
                                return $q->where('full_name', 'like', '%' . $searchVal . '%');
                            })
                            ->orWhereHas('trip', function ($q) use ($searchVal){
                                return $q->where('name', 'like', '%' . $searchVal . '%');
                            });
            });
    }
}
