<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Language;
use App\Models\Timezone;
use App\Response\ApiResponse;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function getCountries(): \Illuminate\Http\JsonResponse
    {
        try {
            $countries = Country::select('id', 'name', 'iso3', 'iso2', 'phone_code', 'currency_name', 'timezones', 'flag_emoji')->get();
            return ApiResponse::success($countries, 'success', 200);
        } catch (\Exception $exception) {
            return ApiResponse::error([], $exception->getMessage(), 500);
        }
    }

    public function getLanguages(): \Illuminate\Http\JsonResponse
    {
        try {
            $languages = Language::select('id', 'name', 'flag_emoji')->get();
            return ApiResponse::success($languages, 'success', 200);
        } catch (\Exception $exception) {
            return ApiResponse::error([], $exception->getMessage(), 500);
        }
    }

    public function getTimezones(): \Illuminate\Http\JsonResponse
    {
        try {
            $timezones = Timezone::select('id', 'text', 'value')->get();
            return ApiResponse::success($timezones, 'success', 200);
        } catch (\Exception $exception) {
            return ApiResponse::error([], $exception->getMessage(), 500);
        }
    }
}
