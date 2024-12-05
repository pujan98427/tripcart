<?php

namespace App\Http\Controllers;

use App\Http\Requests\GlobalSettingRequest;
use App\Http\Resources\GlobalSettingResource;
use App\Models\GlobalSetting;
use App\Models\UserPageBlock;
use App\Response\ApiResponse;
use App\Services\DownloadFontService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class GlobalSettingController extends Controller
{
    public function index() : JsonResponse
    {
        try{
            $globalSetting = null;
            $globalSettingData = GlobalSetting::where("agency_id", userAgency('id'))->first();
            if ($globalSettingData){
                $globalSetting = new GlobalSettingResource($globalSettingData);
            }
            return response()->json($globalSetting);
        }catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage(), 500);
        }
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
        if(empty($data) || empty($request) || (!file_exists(public_path('fonts/' . userAgency('domain'))))){
            // Updating font family for base and heading font when global settings is not saved yet
            $defaultFontFamily = "Inter, sans-serif, 100,200,300,regular,500,600,700,800,900,100italic,200italic,300italic,italic,500italic,600italic,700italic,800italic,900italic";
            $this->generateFontLinkAndName($defaultFontFamily, 'base');
            $this->generateFontLinkAndName($defaultFontFamily, 'heading');
        }
        if(array_key_exists('color_setting', $data)){
            userAgency()?->globalSetting()->updateOrCreate([
                'agency_id' => $agencyId,
                    ],[
                'user_id' => auth()->id(),
                'color_setting' => $data['color_setting'] ? json_encode($data['color_setting']) : null,
            ]);
        }
        if(array_key_exists('typography_setting', $data)){
            userAgency()?->globalSetting()->updateOrCreate([
                'agency_id' => $agencyId,
                    ],[
                'user_id' => auth()->id(),
                'typography_setting' => $data['typography_setting'] ? json_encode($data['typography_setting']) : null,
            ]);
            // For base font
            $baseFontFamily = data_get($data, 'typography_setting.base_font.font_family.value');
            $headingFontFamily = data_get($data, 'typography_setting.heading_font.font_family.value');
            if($baseFontFamily){
                $this->generateFontLinkAndName($baseFontFamily, 'base');
            }
            if($headingFontFamily){
                $this->generateFontLinkAndName($headingFontFamily, 'heading');
            }
        }
        if(array_key_exists('button_setting', $data)){
            userAgency()?->globalSetting()->updateOrCreate([
                'agency_id' => $agencyId,
                    ],[
                'user_id' => auth()->id(),
                'button_setting' => $data['button_setting'] ? json_encode($data['button_setting']) : null,
            ]);
        }
        if(array_key_exists('scroll_to_top_setting', $data)){
            userAgency()?->globalSetting()->updateOrCreate([
                'agency_id' => $agencyId,
                    ],[
                'user_id' => auth()->id(),
                'scroll_to_top_setting' => $data['scroll_to_top_setting'] ? json_encode($data['scroll_to_top_setting']) : null,
            ]);
        }
        return response()->json([
            'message' => "Saved successfully"
        ], 200);
    }

    public function generateFontLinkAndName($font, $type = 'base')
    {
        $fontComponents = explode(',', $font);
        $fontFamilyOnly = $fontComponents[0];
        $fontName = $this->getFormattedFontName($fontFamilyOnly);
        $fontFamilyOnly = str_replace(' ', '+', $fontFamilyOnly);
        $headingFontFamilyVariants = "";
        if(count($fontComponents) > 2){
            $headingFontFamilyVariants = $this->getFontFamilyVariants($fontComponents);
        }

        $fontLink = "https://fonts.googleapis.com/css?family={$fontFamilyOnly}" . ($headingFontFamilyVariants ? ":" . str_replace(' ', '+', $headingFontFamilyVariants) : '') . "&display=swap";

        try{
            $fontService = new DownloadFontService();
            $fontService->downloadFonts($fontLink, $fontName, $type, userAgency('domain'));
            return response()->json(['message' => 'Fonts and CSS downloaded successfully']);
        } catch(\Exception $e){
            Log::error('Font download failed: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getFormattedFontName($fontFullName)
    {
        return str_replace(' ', '-', strtolower($fontFullName));
    }
    
    public function getFontFamilyVariants($components) : string
    {
        $variants = "";
        for($i = 2; $i < count($components); $i++){
            $variants .= trim($components[$i], ' ');
            if ($i < count($components) - 1) {
                $variants .= ',';
            }
        }
        return $variants;
    }

    // Check if global setting is saved in the dashboard onboarding wizard
    public function isWebsiteBuilderSaved()
    {
        $agency = userAgency();

        if ($agency && $agency->website_configured){
            return response()->json(['isWebsiteBuilderSaved' => true]);
        }
        return response()->json(['isWebsiteBuilderSaved' => false]);
    }
}
