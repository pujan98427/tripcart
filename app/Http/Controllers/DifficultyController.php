<?php

namespace App\Http\Controllers;

use App\Http\Requests\Trip\DifficultyRequest;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\Trip\DifficultyLevelResource;


class DifficultyController extends Controller
{
    public function index()
    {
        $difficultyLevels = auth()->user()->difficulty_levels->get();
        ApiResponse::successObject(DifficultyLevelResource::collection($difficultyLevels), 'Difficulty Level loaded successfully', Response::HTTP_OK);
    }

    public function store(DifficultyRequest $request)
    {
        $difficulty = $request->validated();
        auth()->user()->difficulty_levels()->create($difficulty);
        return ApiResponse::created('Difficulty Level created successfully');
    }

    public function update(DifficultyRequest $request, string $slug)
    {
        $difficulty_request = $request->validated();
        if ($difficulty = auth()->user()->difficulty_levels->whereSlug($slug)->first()) {
            $difficulty->update($difficulty_request);
            return ApiResponse::created('Difficulty Level updated successfully');
        } else {
            return ApiResponse::error([], 'Difficulty Level not found', Response::HTTP_NOT_FOUND);
        }
    }

    public function destroy(string $slug)
    {
        if ($difficulty = auth()->user()->difficulty_levels->whereSlug($slug)->first()) {
            $difficulty->delete();
            return ApiResponse::created('Difficulty Level deleted successfully');
        } else {
            return ApiResponse::error([], 'Difficulty Level not found', Response::HTTP_NOT_FOUND);
        }
    }
}
