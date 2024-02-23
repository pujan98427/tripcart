<?php

namespace App\Http\Controllers\Travel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Travel\AgencyStoreRequest;
use App\Models\Agency;
use App\Models\TravelCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use Illuminate\Support\Str;
use Psy\Util\Json;
use Symfony\Component\HttpFoundation\Response;

class AgencyController extends Controller
{
    public function store(AgencyStoreRequest $request): JsonResponse
    {
        $category = TravelCategory::where('slug', $request->category)->first();

        if (!$category) {
            return ApiResponse::error([], 'Category not found');
        }

        $domain = Str::slug($request->title);
        $domainConfigured = true;
        $loopCount = 1;

        while ($domainConfigured) {
            $domainCount = Agency::where('domain', $domain)->count();
            if ($domainCount === 0) {
                $domainConfigured = false;
            } else {
                $domain .= '-' . $loopCount;
                $loopCount++;
            }
        }

        Agency::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'travel_category_id' => $category->id,
            'domain' => $domain
        ]);

        return ApiResponse::noContent();
    }

    public function getCurrencyList()
    {
        $path = public_path('js/currencies.json');
        $currencies = \File::get($path);
        return json_decode($currencies, true);
    }

    public function saveCurrency(Request $request)
    {
        $validated = $request->validate([
            'currency' => 'string|min:1|max:7|nullable',
        ]);

        if(!$validated){
            return ApiResponse::error([], "Currency Not Detected");
        }

        $agency = Agency::where('user_id', auth()->id())->first();

        if(!$agency){
            return ApiResponse::error([], "User Not Found");
        }

        $agency->currency = $request->currency;

        $agency->save();

        return ApiResponse::success([], "Saved Successfully");
    }

    public function getSavedCurrency()
    {
        $agency = Agency::where('user_id', auth()->id())->first();

        if(!$agency){
            return ApiResponse::error([], "User Not Found");
        }

        return ApiResponse::success(['currency' => $agency->currency], 'Fetched Successfully');
    }
}
