<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Response\ApiResponse;
use Illuminate\Http\Request;

class CountryColtroller extends Controller
{
    public function getCountries(): \Illuminate\Http\JsonResponse
    {
        try{
            $countries = Country::select('name', 'iso3', 'phone_code', 'currency_name', 'timezones', 'flag_emoji')->get();
            return ApiResponse::success($countries, 'success', 200);
        }catch (\Exception $exception){
            return ApiResponse::error([], $exception->getMessage(), 500);
        }
    }
}
