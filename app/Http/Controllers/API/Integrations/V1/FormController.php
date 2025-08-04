<?php

namespace App\Http\Controllers\API\Integrations\V1;

use App\Http\Resources\API\Integrations\V1\LeadResource;
use App\Models\Lead;
use Illuminate\Http\Request;

class FormController extends BaseApiController
{
    /**
     * Build the base query for leads filtered by agency and form type.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function formQuery()
    {
        $type = request()->get('type');
        $leadQuery = Lead::where('agency_id', $this->agencyId());

        if ($type === 'inquiry') {
            $leadQuery->whereHas('inquiryForm', function ($query) {
                $query->where('agency_id', $this->agencyId());
            });
        } elseif ($type === 'sold-out') {
            $leadQuery->whereHas('soldOutForm', function ($query) {
                $query->where('agency_id', $this->agencyId());
            });
        }

        return $leadQuery;
    }

    /**
     * List all leads for the current agency and form type.
     *
     * @param string $type
     * @return \Illuminate\Http\JsonResponse
     */
    public function list(string $type = "")
    {
        if ($errorResponse = $this->validateFormType($type)) {
            return $errorResponse;
        }

        if (request()->has('code')) {
            return $this->show($type, request()->get('code'));
        }

        if (!$this->hasAccessTo('enquiry_form.view_all')) {
            return $this->errorResponse('You are not authorized to access this resource.', 403);
        }

        $perPage = (int) request()->get('per_page', 15);
        $leads = $this->formQuery()->paginate($perPage);

        return $this->successResponse([
            'items' => LeadResource::collection($leads->items()),
            'pagination' => [
                'current_page' => $leads->currentPage(),
                'last_page'    => $leads->lastPage(),
                'per_page'     => $leads->perPage(),
                'total'        => $leads->total(),
                'from'         => $leads->firstItem(),
                'to'           => $leads->lastItem(),
            ],
        ]);
    }

    /**
     * Show a single lead by code for the current agency and form type.
     *
     * @param string $type
     * @param string $code
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(string $type = "", $code)
    {
        if ($errorResponse = $this->validateFormType($type, 'enquiry_form.view_one')) {
            return $errorResponse;
        }

        $lead = $this->formQuery()
            ->where('id', decode($code))
            ->first();

        if (!$lead) {
            return $this->errorResponse('Lead not found', 404);
        }

        return $this->successResponse(new LeadResource($lead));
    }

    /**
     * Validate the provided form type and access.
     *
     * @param string $type
     * @param string|null $requiredAccess
     * @return \Illuminate\Http\JsonResponse|null
     */
    private function validateFormType(string $type, ?string $requiredAccess = null)
    {
        $supportedTypes = ['inquiry'];

        if (!in_array($type, $supportedTypes, true)) {
            return $this->errorResponse('The provided form is not valid. Please use a supported form.', 400);
        }
        if (!$requiredAccess) {
            if ($type === 'inquiry') {
                $requiredAccess = 'enquiry_form.view_all';
            }
            // add other form types here
        }

        if ($requiredAccess && !$this->hasAccessTo($requiredAccess)) {
            return $this->errorResponse('You are not authorized to access this resource.', 403);
        }

        return null;
    }
}
