<?php

namespace App\Http\Controllers;

use App\Http\Requests\Trip\GlobalRoomSettingRequest;
use App\Http\Resources\GlobalRoomSettingResource;
use App\Models\GlobalRoomSetting;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class GlobalRoomSettingController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return GlobalRoomSettingResource::collection(
            GlobalRoomSetting::query()
                ->get()
        );
    }

    public function store(GlobalRoomSettingRequest $globalRoomSettingRequest): JsonResponse
    {
        foreach ($globalRoomSettingRequest->validated() as $value) {
            if (!isset($value['id'])) {
                $value['slug'] = strtolower(str_replace(' ', '-', $value['room_type']));
                $value['agency_id'] = userAgency()->id;
                GlobalRoomSetting::query()->create($value);
            }else{
                GlobalRoomSetting::query()
                    ->where('id', $value['id'])
                    ->update($value);
            }
        }

        return ApiResponse::success([], 'Global Room Setting updated successfully');
    }

    public function getSelectedRooms(): AnonymousResourceCollection
    {
        return GlobalRoomSettingResource::collection(
            GlobalRoomSetting::query()
                ->where("status", true)
                ->get()
        );
    }

    public function updateStatus($slug): JsonResponse
    {
        $globalRoomSetting = GlobalRoomSetting::query()->where('slug', $slug)->first();
        if ($globalRoomSetting) {
            $globalRoomSetting->update(['status' => !$globalRoomSetting->status]);
            return ApiResponse::success([], 'Status updated successfully');
        } else {
            return ApiResponse::error([], 'Global Room Setting not found', Response::HTTP_NOT_FOUND);
        }
    }

    public function destroy($slug): JsonResponse
    {
        $globalRoomSetting = GlobalRoomSetting::query()->where('slug', $slug)->first();
        if ($globalRoomSetting) {
            $globalRoomSetting->delete();
            return ApiResponse::success([], 'Global Room Setting deleted successfully');
        } else {
            return ApiResponse::error([], 'Global Room Setting not found', Response::HTTP_NOT_FOUND);
        }
    }
}
