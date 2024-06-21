<?php

namespace App\Http\Controllers;

use App\Http\Resources\FeatureRedirectionResource;
use App\Models\FeatureRedirection;
use App\Response\ApiResponse;
use Illuminate\Http\Request;

class FeatureRedirectionController extends Controller
{
    public function index()
    {
        return FeatureRedirectionResource::collection(FeatureRedirection::filteredRedirectionList());
    }

    public function multiDelete(Request $request)
    {
        $feature = auth()->user()->feature->where('agency_id', auth()->user()->agency_id)->first();
        foreach ($request->redirect as $redirect) {
            $redirection = $feature->redirections()->where('from', $redirect)->first();
            $redirection->delete();
        }

        return ApiResponse::success([], "Deleted Successfully");
    }
}
