<?php

namespace App\Http\Controllers\Trip;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use App\Models\CustomTripInfo;
use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\GlobalInfoRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\Trip\GlobalTripInfoResource;


class GlobalTripInfoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tripinfos = CustomTripInfo::where('user_id', auth()->user()->id)->get();
        return ApiResponse::successObject(GlobalTripInfoResource::collection($tripinfos), 'Trip Info loaded');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GlobalInfoRequest $request)
    {
        try {
            $infos = $request->validated();
            foreach ($infos['infos'] as $key => $info) {
                $slug = $info['slug'] ?: Str::slug($info['name']);
                $info = CustomTripInfo::updateOrCreate([
                    'slug' => $slug,
                    'user_id' => auth()->user()->id,
                ], [
                    'name' => $info['name'],
                    'order' => $key,
                    'icon' => $info['icon'],
                    'status' => $info['status'],
                ]);
            }
            return ApiResponse::created('Saved successfully !', Response::HTTP_OK);
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage(), Response::HTTP_UNPROCESSABLE_ENTITY);
        }
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        $const_infos = [
            'minimum-age',
            'maximum-age',
            'group-size',
            'activities',
            'difficulty',
        ];

        $customTripInfo = CustomTripInfo::with('tripinfo')
            ->whereSlug($slug)
            ->whereUserId(auth()->user()->id)
            ->whereNotIn('slug', $const_infos)
            ->first();

        if ($customTripInfo) {
            if ($customTripInfo->tripinfo) {
                return ApiResponse::error([], 'Cannot delete because TripInfo exists.', Response::HTTP_UNPROCESSABLE_ENTITY);
            } else {
                $customTripInfo->delete();
                return ApiResponse::created('Deleted successfully', Response::HTTP_OK);
            }
        }

        return ApiResponse::error([], 'Info Not Found', Response::HTTP_NOT_FOUND);
    }

}
