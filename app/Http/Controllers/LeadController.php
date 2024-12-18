<?php

namespace App\Http\Controllers;

use App\Http\Resources\LeadResource;
use App\Models\BlogPage;
use App\Models\CustomForm;
use App\Models\Galleryable;
use App\Models\Lead;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        return LeadResource::collection(Lead::filteredLeadList());
    }

    public function getCustomForms()
    {
        try {
            $customForms = CustomForm::query()
                ->select('slug as value', 'title as label')
                ->where('agency_id', userAgency('id'))
                ->get()
                ->prepend(['value' => 'all', 'label' => 'Choose form']);

            return ApiResponse::success(data: $customForms);
        }catch (\Exception $e){
            return ApiResponse::error([], $e->getMessage(), 500);
        }
    }

    public function destroy(string $slug): JsonResponse
    {
        if ($lead = Lead::whereSlug($slug)->where('agency_id', userAgency('id'))->first()) {
            $lead->delete();
        }

        return ApiResponse::noContent();
    }
}
