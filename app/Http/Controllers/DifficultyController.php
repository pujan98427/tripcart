<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Response\ApiResponse;
use App\Models\DifficultyLevel;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Trip\DifficultyRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\Trip\DifficultyLevelResource;

class DifficultyController extends Controller
{
    public function index()
    {
        $difficultyLevels = auth()->user()->difficulty_levels()->get();
        return ApiResponse::successObject(DifficultyLevelResource::collection($difficultyLevels), 'Difficulty Level loaded successfully', Response::HTTP_OK);
    }

    public function store(DifficultyRequest $request)
    {
        $difficulty_levels = $request->validated();
        foreach ($difficulty_levels['difficulty_levels'] as $key => $difficulty_level) {
            $difficulty_level = DifficultyLevel::updateOrCreate([
                'slug' => $difficulty_level['slug'],
                'user_id' => auth()->user()->id,
            ], [
                'title' => $difficulty_level['title'],
                'slug' => $difficulty_level['slug'] ?: Str::slug($difficulty_level['title']),
                'icon' => $difficulty_level['icon'],
                'description' => $difficulty_level['description'],
                'user_id' => auth()->user()->id
            ]);
        }
        return ApiResponse::created('Difficulty Level created successfully');
    }

    public function destroy(string $slug)
    {
        if ($difficulty = auth()->user()->difficulty_levels()->whereSlug($slug)->first()) {
            $difficulty->delete();
            return ApiResponse::created('Difficulty Level deleted successfully');
        } else {
            return ApiResponse::error([], 'Difficulty Level not found', Response::HTTP_NOT_FOUND);
        }
    }
}
