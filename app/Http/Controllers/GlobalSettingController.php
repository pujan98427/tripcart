<?php

namespace App\Http\Controllers;

use App\Http\Requests\GlobalSettingRequest;
use App\Http\Resources\GlobalSettingResource;
use App\Models\GlobalSetting;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GlobalSettingController extends Controller
{
    public function index() : JsonResponse
    {
        $globalSetting = GlobalSetting::where('user_id', auth()->id())->first();

        if(!$globalSetting){
            return ApiResponse::error([], 'Setting not found');
        }

        return response()->json(new GlobalSettingResource($globalSetting));
    }

    public function store(GlobalSettingRequest $request)
    {
        $agencyId = auth()->user()->agency()->first()->id;

        if(!$agencyId){
            return response()->json([
                'message' => "Agency not found"
            ], 404);
        }
        $data = $request->params;
        if(array_key_exists('color_settings', $data)){
            auth()->user()->globalSetting()->updateOrCreate([
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                    ],[
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                'color_setting' => $data['color_settings'] ? json_encode($data['color_settings']) : null,
            ]);
        }
        if(array_key_exists('typography_settings', $data)){
            auth()->user()->globalSetting()->updateOrCreate([
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                    ],[
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                'typography_setting' => $data['typography_settings'] ? json_encode($data['typography_settings']) : null,
            ]);
        }
        if(array_key_exists('button_settings', $data)){
            auth()->user()->globalSetting()->updateOrCreate([
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                    ],[
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                'button_setting' => $data['button_settings'] ? json_encode($data['button_settings']) : null,
            ]);
        }
        if(array_key_exists('scroll_to_top_settings', $data)){
            auth()->user()->globalSetting()->updateOrCreate([
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                    ],[
                'user_id' => auth()->id(),
                'agency_id' => $agencyId,
                'scroll_to_top_setting' => $data['scroll_to_top_settings'] ? json_encode($data['scroll_to_top_settings']) : null,
            ]);
        }
        return response()->json([
            'message' => "Saved successfully"
        ], 200);
    }
}
