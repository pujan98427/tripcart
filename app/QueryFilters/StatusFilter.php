<?php

namespace App\QueryFilters;

use App\Enums\PaymentStatusType;

class StatusFilter extends Filter
{
    protected function applyFilter($builder)
    {
        return $builder
            ->where(function ($query) {
            $statusRequest = request()->input($this->filterName());
            if ($statusRequest && $statusRequest != 'all_status') {
                $query->whereHas('payments', function ($q) use ($statusRequest) {
                    if($statusRequest == 'pending'){
                        \Log::info('pending');
                        $q->whereIn('status', [PaymentStatusType::STARTED, PaymentStatusType::PENDING]);
                    }else if(in_array($statusRequest, ['partial_paid', 'completed'])){
                        $q->where('status', PaymentStatusType::COMPLETED);
                    }else if($statusRequest == 'processing'){
                        $q->where('status', PaymentStatusType::PROCESSING);
                    }
                })->where('is_payment_settled',
                    in_array($statusRequest, ['partial_paid', 'pending']) ? 0 : 1
                );
            }
        });
    }

    protected function filterName()
    {
        return 'status';
    }
}
