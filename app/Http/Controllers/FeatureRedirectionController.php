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
        $redirections = FeatureRedirection::where('feature_id', auth()->user()->feature->id)->get();

        return response()->json(new FeatureRedirectionResource($redirections));
    }

    public function multiDelete(Request $request)
    {
        foreach ($request->redirect as $redirect) {
            $redirection = auth()->user()->feature->redirections()->where('from', $redirect)->first();
            $redirection->delete();
        }

        return ApiResponse::success([], "Deleted Successfully");
    }
}
