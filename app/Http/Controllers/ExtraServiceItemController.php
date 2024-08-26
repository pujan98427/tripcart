<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExtraServiceItemRequest;
use App\Models\ExtraService;
use App\Models\ExtraServiceItem;
use App\Response\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ExtraServiceItemController extends Controller
{
    public function index()
    {
        //        TODO: to be updated
        return;
    }

    public function destroy($slug)
    {
        if ($extra_service_item = ExtraServiceItem::where("agency_id", userAgency('id'))->whereSlug($slug)->first()) {
            $extra_service_item->delete();
            return ApiResponse::created('Deleted successfully');
        } else {
            return ApiResponse::error([], 'Service item not found', Response::HTTP_NOT_FOUND);
        }
    }
}
