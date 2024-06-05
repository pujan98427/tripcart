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
        $feature = Feature::where('user_id', auth()->id())->with('redirections')->first();
        return response()->json(new FeatureResource($feature));
    }

    public function store(FeatureRequest $request)
    {
        $agencyId = auth()->user()->agency()->first()->id;

        if(!$agencyId){
            return response()->json([
                'message' => "Agency not found"
            ], 404);
        }

        if($request->has('redirection')){
            auth()->user()->feature()->updateOrCreate([
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                        ], [
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
            ]);
            auth()->user()->feature->redirections()->create([
                    'feature_id' => auth()->user()->feature->id,
                    'from' => $request->redirection['from'],
                    'to' => $request->redirection['to'],
                    'type' => $request->redirection['type']['value'],
            ]);
        }
        return response()->json([
            'message' => "Saved successfully"
        ], 200);
    }
}
