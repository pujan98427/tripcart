<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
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
        $difficultyLevels = auth()->user()->difficulty_levels()->where('agency_id', auth()->user()->agency_id)->get();
        return ApiResponse::successObject(DifficultyLevelResource::collection($difficultyLevels), 'Loaded successfully', Response::HTTP_OK);
    }

    public function store(DifficultyRequest $request)
    {
        $difficulty_levels = $request->validated();
        foreach ($difficulty_levels['difficulty_levels'] as $key => $difficulty_level) {
            $difficulty_level = DifficultyLevel::updateOrCreate([
                'slug' => $difficulty_level['slug'],
                'user_id' => auth()->user()->id,
                'agency_id' => auth()->user()->agency_id
            ], [
                'title' => $difficulty_level['title'],
                'slug' => $difficulty_level['slug'] ?: Str::slug($difficulty_level['title']),
                'icon' => $difficulty_level['icon']['IconName'],
                'description' => $difficulty_level['description'],
                'user_id' => auth()->user()->id,
                'agency_id' => auth()->user()->agency_id,
            ]);
        }
        return ApiResponse::created('Created successfully');
    }

    public function destroy(string $slug)
    {
        if ($difficulty = auth()->user()->difficulty_levels()->whereSlug($slug)->first()) {
            $difficulty->delete();
            return ApiResponse::created('Deleted successfully');
        } else {
            return ApiResponse::error([], 'Difficulty Level not found', Response::HTTP_NOT_FOUND);
        }
    }

    public function getDifficultyLevel(): JsonResponse
    {
        return ApiResponse::success([
            'difficulties' => auth()->user()?->difficulty_levels()->select(['id', 'slug', 'title as label'])->where('agency_id', auth()->user()->agency_id)->get()
        ]);
    }

    public function storeDifficulty(Request $request)
    {
        $request->validate([
            'title' => 'required|min:2',
            'description' => 'nullable|max:5000',
            'icon' => 'required',
        ]);
        $difficulty = DifficultyLevel::create([
            'slug' => Str::slug($request->title),
            'title' => $request->title,
            'description' => $request->description,
            'icon' => $request->icon['IconName'],
            'user_id' => auth()->user()->id,
            'agency_id' => auth()->user()->agency_id,
        ]);
        return ApiResponse::success([
            'difficulty' =>  auth()->user()?->difficulty_levels()->whereSlug($difficulty->slug)->select(['id', 'slug', 'title as label'])->first()
        ]);
    }
}
