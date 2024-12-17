<?php

namespace App\QueryFilters;


class SearchEmailLog extends Filter
{
    protected function applyFilter($builder)
    {
        return $builder->where(function ($query) {
            // Retrieve filter values
            $filterValue = request()->input($this->filterName());
            $dateTime = request()->input('dateTime');
        
            $startingDate = null;
            $endingDate = null;
        
            // Parse dateTime range if available
            if ($dateTime) {
                $startingDate = date('Y-m-d H:i:s', strtotime($dateTime[0]));
                $endingDate = date('Y-m-d H:i:s', strtotime($dateTime[1]));
            }

            // Filter by subject and created_at dates
            $query->when($filterValue, function ($query) use ($filterValue) {
                $query->where('subject', 'like', '%' . $filterValue . '%');
            })->when($startingDate && $endingDate, function ($query) use ($startingDate, $endingDate) {
                $query->whereBetween('created_at', [$startingDate, $endingDate]);
            });
        
            // Filter by email within JSON `customer_details` in the related sequenceEntry
            // TODO: Needs updation, it's not working as expected
            $query->orWhereHas('sequenceEntry', function ($query) use ($filterValue) {
                $query->whereRaw(
                    "LOWER(JSON_UNQUOTE(JSON_EXTRACT(customer_details, '$.email'))) LIKE ?",
                    '%' . strtolower($filterValue) . '%'
                );
            });
        });
    }
}
