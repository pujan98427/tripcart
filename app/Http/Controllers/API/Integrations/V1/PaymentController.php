<?php

namespace App\Http\Controllers\API\Integrations\V1;

use App\Http\Resources\API\Integrations\V1\PaymentResource;
use App\Models\Payment;

class PaymentController extends BaseApiController
{
    /**
     * Build the base payment query with eager loading and agency scoping.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function paymentQuery()
    {
        return Payment::with([
                'paymentGateway:id,name',
                'booking' => function ($query) {
                    $query->where('agency_id', $this->agencyId())
                        ->select([
                            'id',
                            'slug',
                            'subtotal',
                            'discount',
                            'coupon_discount',
                            'amount',
                            'booking_fee',
                            'paid_amount',
                            'customer_note',
                            'trip_id',
                            'agency_id',
                            'starts_at',
                            'ends_at'
                        ])
                        ->with([
                            'travellers:id,booking_id,full_name,email,phone,dob,nationality',
                            'trip:id,type,name'
                        ]);
                }
            ])
            ->whereHas('booking', function ($query) {
                $query->where('agency_id', $this->agencyId());
            });
    }

    /**
     * List all payments or show a specific payment if 'code' is provided.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function list()
    {
        if (request()->has('code')) {
            if(!$this->hasAccessTo('payment.view_one')){
                return $this->errorResponse('You are not authorized to access this resource.', 403);
            }
            return $this->show(request()->get('code'));
        }

        if(!$this->hasAccessTo('payment.view_all')){
            return $this->errorResponse('You are not authorized to access this resource.', 403);
        }

        $perPage = request()->get('per_page', 15);
        $payments = $this->paymentQuery()->paginate($perPage);

        return $this->successResponse([
            'items' => PaymentResource::collection($payments->items()),
            'pagination' => [
                'current_page' => $payments->currentPage(),
                'last_page' => $payments->lastPage(),
                'per_page' => $payments->perPage(),
                'total' => $payments->total(),
                'from' => $payments->firstItem(),
                'to' => $payments->lastItem(),
            ],
        ]);
    }

    /**
     * Show a specific payment by encoded code.
     *
     * @param string $code
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($code)
    {
        if(!$this->hasAccessTo('payment.view_one')){
            return $this->errorResponse('You are not authorized to access this resource.', 403);
        }
        $paymentId = decode($code);
        $payment = $this->paymentQuery()->where('id', $paymentId)->first();

        if (!$payment) {
            return $this->errorResponse('Payment not found.', 404);
        }

        return $this->successResponse(new PaymentResource($payment));
    }
}
