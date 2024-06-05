<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeatureRequest;
use App\Http\Resources\FeatureResource;
use App\Models\Feature;
use Illuminate\Http\Request;

class FeatureController extends Controller
{
    public function index() 
    {
        $feature = Feature::where('user_id', auth()->id())->first();
        return response()->json(new FeatureResource($feature));
    }

    public function store(FeatureRequest $request)
    {
        // storing to be done
        return "Storing";
    }
}
