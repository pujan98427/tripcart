<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeatureRequest;
use App\Http\Resources\FeatureResource;
use App\Models\Agency;
use App\Models\Feature;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use App\Response\ApiResponse;
use Illuminate\Http\Request;

class FeatureController extends Controller
{
    public function index(): \Illuminate\Http\JsonResponse
    {
        $feature = Feature::where('agency_id', userAgency('id'))->with('redirections')->first();
        if(!$feature){
            return response()->json(['error' => 'Feature not found'], 404);
        }
        return response()->json(new FeatureResource($feature));
    }

    public function store(FeatureRequest $request): \Illuminate\Http\JsonResponse
    {
        $agency = userAgency();

        if(!$agency->id){
            return response()->json([
                'message' => "Agency not found"
            ], 404);
        }

        if($request->has('redirection') || $request->has('custom_script') || $request->has('custom_css') || $request->has('reCaptcha')){

            $agency?->feature()->updateOrCreate([
                'agency_id' => $agency->id,
                        ], [
                'user_id' => auth()->id(),
            ]);


        }

        // For redirection
        if($request->has('redirection')){
            // Validating the redirection from url to be the url from the user's subdomain or the custom domain
            $featureRedirectionId = $request->redirection['identifier'] ? decrypt($request->redirection['identifier']) : null;
            $fromRedirectionUrl = $request->redirection['from'];
            $toRedirectionUrl = $request->redirection['to'];
            if(!str_ends_with($request->redirection['from'], '/') && $request->redirection['from']){
                $fromRedirectionUrl .= '/';
            }
            if(!str_ends_with($request->redirection['to'], '/') && $request->redirection['to']){
                $toRedirectionUrl .= '/';
            }
            $userCustomDomain = $agency->has_custom_domain ? $agency->custom_domain : null;
            if($userCustomDomain){
                $fromUrl = parse_url($request->redirection['from'])['scheme'] . '://' . parse_url($request->redirection['from'])['host'];
                $isFromUrlValid = ($fromUrl == $userCustomDomain);
            } else{
                $hostParts = explode('.', parse_url($request->redirection['from'])['host']);
                $isFromUrlValid = $hostParts[0] == $agency->domain;
            }
            if(!$isFromUrlValid){
                return response()->json([
                    'errors' => ['redirection.from' => ["Invalid redirection from url"]]
                ], 422);
            }
            auth()->user()->feature->redirections()->updateOrCreate([
                'id' => $featureRedirectionId,
                                ],[
                'agency_id' => $agency->id,
                'feature_id' => auth()->user()->feature->id,
                'from' => $fromRedirectionUrl,
                'to' => $toRedirectionUrl,
                'type' => json_encode([
                    'name' => $request->redirection['type']['name'],
                    'value' => $request->redirection['type']['value'],
                ]),
            ]);
        }

        // For Custom Scripts
        if($request->has('custom_script')){
            $agency?->feature()->updateOrCreate([
                'agency_id' => $agency->id,
                            ], [
                'user_id' => auth()->id(),
                'custom_scripts_header' => json_encode($request->custom_script['header']),
                'custom_scripts_body' => json_encode($request->custom_script['body']),
                'custom_scripts_footer' => json_encode($request->custom_script['footer']),
            ]);
        }

        // For Custom CSS
        if($request->has('custom_css')){
            $agency?->feature()->updateOrCreate([
                'agency_id' => $agency->id,
                            ], [
                'user_id' => auth()->id(),
                'custom_css' => json_encode($request->custom_css['css']),
            ]);
        }

        if($request->has('reCaptcha')){
            $agency?->feature()->updateOrCreate([
                'agency_id' => $agency->id,
                            ], [
                'user_id' => auth()->id(),
                'reCaptcha_version' => $request->reCaptcha['version'] ? json_encode([
                    'name' => $request->reCaptcha['version']['name'],
                    'value' => $request->reCaptcha['version']['value'],
                ]) : null,
                'reCaptcha_site_key' => $request->reCaptcha['site_key'] ? Crypt::encryptString($request->reCaptcha['site_key']) : null,
                'reCaptcha_secret_key' => $request->reCaptcha['secret_key'] ? Crypt::encryptString($request->reCaptcha['secret_key']) : null,
                'reCaptcha_callback' => $request->reCaptcha['callback'] ? json_encode($request->reCaptcha['callback']) : null,
            ]);
        }

        Cache::forget('customHeaders_'.$agency->id);

        return ApiResponse::success([], "Saved Successfully");
    }

    public function updateStatus(Request $request): \Illuminate\Http\JsonResponse
    {
        $agency = userAgency();

        if(!$agency){
            return response()->json([
                'message' => "Agency not found"
            ], 404);
        }

        $sections = [
            'redirect' => 'is_redirection_enabled',
            'custom_script' => 'is_custom_script_enabled',
            'custom_css' => 'is_custom_css_enabled',
            'reCaptcha' => 'is_reCaptcha_enabled',
        ];

        $dbField = $sections[$request->section] ?? null;

        if($dbField){
            $agency?->feature()->updateOrCreate([
                'agency_id' => $agency->id,
                        ], [
                'user_id' => auth()->id(),
                $dbField => $request->value,
            ]);
        } else{
            return ApiResponse::error([], "Section not found");
        }
        Cache::forget('customHeaders_'.$agency->id);

        return ApiResponse::success([], "Status updated successfully");
    }
}
