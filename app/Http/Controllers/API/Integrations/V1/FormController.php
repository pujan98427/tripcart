<?php

namespace App\Http\Controllers\API\Integrations\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\Integrations\V1\LeadResource;
use App\Models\Lead;
use Illuminate\Http\Request;

class FormController extends BaseApiController
{
    /**
     * Prepare the base query for bookings with required relationships and fields.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function formQuery()
    {
        $leadQuery = Lead::where('agency_id', $this->agencyId());

        $type = request()->get('type');
        switch ($type) {
            case 'inquiry':
                $leadQuery->whereHas('inquiryForm', function ($query) {
                    $query->where('agency_id', $this->agencyId());
                });
                break;
            case 'sold-out':
                $leadQuery->whereHas('soldOutForm', function ($query) {
                    $query->where('agency_id', $this->agencyId());
                });
                break;
            default:
                break;
        }

        return $leadQuery;
    }

    /**
     * List all bookings for the current agency.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function list()
    {
        if(request()->has('code')){
            if(!$this->hasAccessTo('form.view_one')){
                return $this->errorResponse('You are not authorized to access this resource.', 403);
            }
            return $this->show(request()->get('code'));
        }
        if(!$this->hasAccessTo('form.view_all')){
            return $this->errorResponse('You are not authorized to access this resource.', 403);
        }
        $perPage = request()->get('per_page', 15);
        $leads = $this->formQuery()->paginate($perPage);

        return $this->successResponse([
            'items' => LeadResource::collection($leads->items()),
            'pagination' => [
                'current_page' => $leads->currentPage(),
                'last_page' => $leads->lastPage(),
                'per_page' => $leads->perPage(),
                'total' => $leads->total(),
                'from' => $leads->firstItem(),
                'to' => $leads->lastItem(),
            ],
        ]);
    }

    /**
     * Show a single booking by code for the current agency.
     *
     * @param string $code
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($code)
    {
        if(!$this->hasAccessTo('form.view_one')){
            return $this->errorResponse('You are not authorized to access this resource.', 403);
        }
        $lead = $this->formQuery()
            ->where('id', decode($code))
            ->first();

        if (!$lead) {
            return $this->errorResponse('Lead not found', 404);
        }

        return $this->successResponse(new LeadResource($lead));
    }
}
