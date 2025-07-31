<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeatureRequest;
use App\Http\Resources\FeatureResource;
use App\Models\Feature;
use App\Models\Widget\AltitudeChartConfig;
use Illuminate\Support\Facades\Crypt;
use App\Response\ApiResponse;
use App\Services\Feature\BulkImportRedirectionService;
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
            $agency->feature->redirections()->updateOrCreate([
                'id' => $featureRedirectionId,
                                ],[
                'agency_id' => $agency->id,
                'feature_id' => $agency->feature->id,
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
                'google_scripts' => json_encode($request->custom_script['google_scripts']),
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
            'group_size' => 'is_group_size_enabled',
            'cookie_consent' => 'is_cookie_consent_enabled',
            'altitude_chart' => 'is_altitude_chart_enabled',
            'itinerary_info' => 'is_itinerary_info_enabled',
            'notice_bar' => 'is_notice_bar_enabled',
            'google_translate' => 'is_google_translate_enabled',
            'white_label' => 'is_white_label_enabled',
            'social_sharing' => 'is_social_sharing_enabled',
            'reusable_blocks' => 'is_reusable_blocks_enabled',
            'jquery' => 'is_jquery_enabled',
            'custom_checkout' => 'custom_checkout',
            'travel_insurance' => 'is_travel_insurance_enabled',
        ];

        $dbField = $sections[$request->section] ?? null;

        if($dbField){
            $agency?->feature()->updateOrCreate([
                'agency_id' => $agency->id,
                        ], [
                'user_id' => auth()->id(),
                $dbField => $request->value,
            ]);
            if($dbField=='is_altitude_chart_enabled'){
                AltitudeChartConfig::updateOrCreate(
                    ['agency_id' => userAgency('id')],
                    ['is_enabled' => $request->value]
                );
            }
        } else{
            return ApiResponse::error([], "Section not found");
        }
        return ApiResponse::success([], "Status updated successfully");
    }

    public function getBulkImportedRedirections(Request $request): \Illuminate\Http\JsonResponse
    {
        // Validate the request file
        $request->validate([
            'file' => 'required|mimes:csv,txt,text/csv|max:3072', // Limit file size to 3MB
        ]);

        $file = $request->file('file');
        // Get the csv file data in required format
        $csvData = BulkImportRedirectionService::parseCsv($file);

        if(empty($csvData)){
            return response()->json(['error' => 'Invalid CSV file format.'], 422);
        }

        // Validate the redirections in the csv file
        $validatedRedirections = BulkImportRedirectionService::validateAllRedirections($csvData);

        // Valid redirections
        $redirections = $validatedRedirections['redirections'];

        // If there are any invalid redirections
        $errorIndex = $validatedRedirections['errorIndex'];

        // Remove the invalid redirections
        if($errorIndex){
            // removing the invalid redirections
            foreach ($errorIndex as $index) {
                unset($redirections[$index]);
            }
            $redirections = array_values($redirections); // Reindex the array
        }
        return response()->json(['data' => $redirections, 'allowSaving' => count($errorIndex) < 1,  'message' => 'Ready to import successfully.'], 200);
    }

    public function saveBulkImportedRedirections(Request $request)
    {
        $redirections = $request->all();
        $agency = userAgency();
        $feature = $agency->feature;
        if(!$feature){
            $feature = Feature::updateOrCreate([
                'agency_id' => $agency->id,
                    ], [
                'user_id' => auth()->id(),
            ]);
        }
        foreach ($redirections as $redirection) {
            $feature->redirections()->create([
                'agency_id' => $agency->id,
                'feature_id' => $feature->id,
                'from' => $redirection['from'],
                'to' => $redirection['to'],
                'type' => json_encode([
                    'name' => $redirection['type']['name'],
                    'value' => $redirection['type']['value'],
                ]),
            ]);
        }
        return response()->json(['data' => $redirections, 'message' => 'Imported successfully.'], 200);
    }
}
