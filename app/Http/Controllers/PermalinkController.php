<?php

namespace App\Http\Controllers;

use App\Http\Requests\PermalinkRequest;
use App\Http\Resources\PermalinkResource;
use App\Models\Permalink;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;

class PermalinkController extends Controller
{
    public function index(): PermalinkResource
    {
        $permalink = Permalink::select(['trip', 'destination', 'activity'])->where('user_id', auth()->id())->first();
        return new PermalinkResource($permalink);
    }

    public function update(PermalinkRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        if(!$validatedData){
            return ApiResponse::error([], 'Permalinks not updated');
        }

        Permalink::updateOrCreate([
          'user_id' => auth()->id(),
            ],[
            'trip' => $request->trip,
            'destination' => $request->destination,
            'activity' => $request->trip,
        ]);

        return ApiResponse::created("Permalinks updated successfully", 200);
    }
}
