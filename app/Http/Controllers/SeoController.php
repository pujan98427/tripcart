<?php

namespace App\Http\Controllers;

use App\Http\Requests\SeoRequest;
use App\Http\Resources\SeoResource;
use App\Models\Seo;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;

class SeoController extends Controller
{
    public function index(): SeoResource
    {
        $seo = Seo::select(['trip', 'destination', 'activity'])->where('user_id', auth()->id())->first();
        return new SeoResource($seo);
    }

    public function update(SeoRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        if(!$validatedData){
            return ApiResponse::error([], 'SEO not updated');
        }

        Seo::updateOrCreate([
          'user_id' => auth()->id(),
            ],[
            'trip' => $request->trip,
            'destination' => $request->destination,
            'activity' => $request->trip,
        ]);

        return ApiResponse::created("SEO updated successfully", 200);
    }
}
