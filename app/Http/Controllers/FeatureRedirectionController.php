<?php

namespace App\Http\Controllers;

use App\Http\Resources\FeatureRedirectionResource;
use App\Models\FeatureRedirection;
use Illuminate\Http\Request;

class FeatureRedirectionController extends Controller
{
    public function index()
    {
        $redirections = FeatureRedirection::where('feature_id', auth()->user()->feature->id)->get();

        return response()->json(new FeatureRedirectionResource($redirections));
    }

    public function delete(Request $request)
    {
        $redirection = auth()->user()->feature->redirections()->where('from', $request->redirect)->first();
        $redirection->delete();
    }
}
