<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\MapRequest;
use App\Models\Trip;
use App\Models\TripMap;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function store(string $tripSlug, MapRequest $request): JsonResponse
    {
        $tripId = Trip::whereSlug($tripSlug)->first()->id;

        $validatedData = $request->validated();
        $validatedData['trip_id'] = $tripId;

        TripMap::create($validatedData);

        return ApiResponse::created('Map created successfully');
    }
}
