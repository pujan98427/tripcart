<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeatureRequest;
use App\Http\Resources\FeatureResource;
use App\Models\Feature;
use App\Response\ApiResponse;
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

        // For redirection 
        if($request->has('redirection')){
            auth()->user()->feature()->updateOrCreate([
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                        ], [
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
            ]);
            auth()->user()->feature->redirections()->updateOrCreate([
                'agency_id' => $agencyId,
                'feature_id' => auth()->user()->feature->id,
                'from' => $request->redirection['from'],
                                ],[
                'agency_id' => $agencyId,
                'feature_id' => auth()->user()->feature->id,
                'from' => $request->redirection['from'],
                'to' => $request->redirection['to'],
                'type' => json_encode([
                    'name' => $request->redirection['type']['name'],
                    'value' => $request->redirection['type']['value'],
                ]),
            ]);
        }

        // For Custom Scripts
        if($request->has('custom_script')){
            auth()->user()->feature()->updateOrCreate([
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                        ], [
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
            ]);
            auth()->user()->feature()->updateOrCreate([
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                            ], [
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                'custom_scripts_header' => json_encode($request->custom_script['header']),
                'custom_scripts_body' => json_encode($request->custom_script['body']),
                'custom_scripts_footer' => json_encode($request->custom_script['footer']),
            ]);
        }

        // For Custom CSS
        if($request->has('custom_css')){
            auth()->user()->feature()->updateOrCreate([
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                        ], [
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
            ]);
            auth()->user()->feature()->updateOrCreate([
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                            ], [
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                'custom_css' => json_encode($request->custom_css['css']),
            ]);
        }

        if($request->has('reCaptcha')){
            auth()->user()->feature()->updateOrCreate([
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                        ], [
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
            ]);
            auth()->user()->feature()->updateOrCreate([
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                            ], [
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                'reCaptcha_version' => $request->reCaptcha['version'] ? json_encode([
                    'name' => $request->reCaptcha['version']['name'],
                    'value' => $request->reCaptcha['version']['value'],
                ]) : null,
                'reCaptcha_site_key' => $request->reCaptcha['site_key'] ? json_encode($request->reCaptcha['site_key']) : null,
                'reCaptcha_callback' => $request->reCaptcha['callback'] ? json_encode($request->reCaptcha['callback']) : null,
            ]);
        }

        return ApiResponse::success([], "Saved Successfully");
    }

    public function updateStatus(Request $request)
    {
        $agencyId = auth()->user()->agency()->first()->id;

        if(!$agencyId){
            return response()->json([
                'message' => "Agency not found"
            ], 404);
        }

        $dbField = '';
        $value = '';
        switch($request->section){
            case 'redirect': 
                $dbField = 'is_redirection_enabled';
                $value = !auth()->user()->feature->is_redirection_enabled;
                break;
            case 'custom_script':
                $dbField = 'is_custom_script_enabled';
                $value = !auth()->user()->feature->is_custom_script_enabled;
                break;
            case 'custom_css':
                $dbField = 'is_custom_css_enabled';
                $value = !auth()->user()->feature->is_custom_css_enabled;
                break;
            case 'reCaptcha':
                $dbField = 'is_reCaptcha_enabled';
                $value = !auth()->user()->feature->is_reCaptcha_enabled;
                break;
            default: 
                break;
        }
        
        auth()->user()->feature()->updateOrCreate([
            'user_id' => auth()->id(),
            'agency_id' => $agencyId,
                    ], [
            'user_id' => auth()->id(),
            'agency_id' => $agencyId,
            $dbField => $value,
        ]);

        return ApiResponse::success([], "Status updated successfully");
    }
}
