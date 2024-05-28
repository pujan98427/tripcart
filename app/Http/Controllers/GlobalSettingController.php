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

        return response()->json(new GlobalSettingResource($globalSetting));
    }

    public function store(GlobalSettingRequest $request)
    {
        if($request->has('color_settings')){
            auth()->user()->globalSetting()->updateOrCreate([
                'user_id' => auth()->id()
                    ],[
                'user_id' => auth()->id(),
                'color_setting' => $request->color_settings ? json_encode($request->color_settings) : null,
            ]);
        }
        // for later 
        if($request->has('typography_settings')){
            auth()->user()->globalSetting()->updateOrCreate([
                'user_id' => auth()->id()
                    ],[
                'user_id' => auth()->id(),
                'typography_setting' => $request->typography_settings ? json_encode($request->typography_settings) : null,
            ]);
        }
        if($request->has('button_setting')){
            auth()->user()->globalSetting()->updateOrCreate([
                'user_id' => auth()->id()
                    ],[
                'user_id' => auth()->id(),
                'button_setting' => $request->button_setting ? json_encode($request->button_setting) : null,
            ]);
        }
        if($request->has('scroll_to_top_settings')){
            auth()->user()->globalSetting()->updateOrCreate([
                'user_id' => auth()->id()
                    ],[
                'user_id' => auth()->id(),
                'scroll_to_top_setting' => $request->scroll_to_top_settings ? json_encode($request->scroll_to_top_settings) : null,
            ]);
        }
        return response()->json([
            'message' => "Saved successfully"
        ], 200);
    }
}
