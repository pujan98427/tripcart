<?php

namespace App\Http\Controllers;

use App\Http\Requests\Coupon\CreateCouponRequest;
use App\Http\Resources\Coupon\CouponResource;
use App\Models\Coupon;
use App\Models\Trip;
use App\Response\ApiResponse;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        return CouponResource::collection(Coupon::filteredList());
    }

    public function store(CreateCouponRequest $request)
    {
        if ($request->id) {
            $coupon = Coupon::findOrFail($request->id);
        } else {
            $coupon = new Coupon();
        }
        $coupon->title = $request->title;
        $coupon->code = $request->code;
        $coupon->value = $request->value;
        $coupon->value_type = $request->value_type;
        $coupon->start_date = $request->start_date;
        $coupon->end_date = $request->end_date;
        $coupon->usage_limit = $request->usage_limit;
        $coupon->usage_limit_per_user = $request->usage_limit_per_user;
        $coupon->status = (bool)$request->status;
        $coupon->created_by = auth()->id();
        $coupon->save();

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon created successfully.');
    }

    public function checkUniqueCoupon(Request $request)
    {
        try {
            $coupon = Coupon::where('code', $request->code)->first();
            if ($coupon) {
                return ApiResponse::error([], 'Coupon code already exists.', 422);
            }
            return ApiResponse::successObject($coupon, 'Coupon code is available.', 200);
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage(), 500);
        }
    }

    public function getCreateMeta()
    {
        $agency = userAgency();
        $currency = $agency->currency;
        $tours = Trip::select('id', 'name')->where('agency_id', $agency->id)->get();
        return response()->json(['currency' => $currency, 'tours' => $tours]);
    }
}
