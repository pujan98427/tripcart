<?php

namespace App\Http\Controllers;

use App\Http\Requests\Coupon\CreateCouponRequest;
use App\Http\Resources\Coupon\CouponResource;
use App\Models\Coupon;
use App\Models\Trip;
use App\Response\ApiResponse;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        return CouponResource::collection(Coupon::filteredList());
    }

    public function display()
    {
        try {
            $coupon = Coupon::where('id', request()->id)->where('agency_id', userAgency('id'))->firstOrFail();
            return ApiResponse::successObject(new CouponResource($coupon), 'success', 200);
        } catch (ModelNotFoundException $e) {
            return ApiResponse::error([], 'Coupon not found.', 404);
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage(), 500);
        }
    }

    public function store(CreateCouponRequest $request)
    {
        $agency = userAgency();

        /**
         * Check if coupon code is unique for this agency
         */
        if (!$request->id) {
            $coupon = Coupon::where('code', $request->code)->where('agency_id', $agency->id)->exists();
            if ($coupon) {
                return ApiResponse::error([], 'Coupon code already exists.', 422);
            }
        }

        /**
         * Check if coupon is used in any booking
         */
        if ($request->id) {
            $coupon = Coupon::findOrFail($request->id);
            if ($coupon->usage_count > 0) {
                return ApiResponse::error([], 'Cannot update.', 500);
            }
        } else {
            $coupon = new Coupon();
        }

        /**
         * Ensure no ID is in both arrays
         * Remove common IDs from excluded_trips to prioritize required_trips
         */
        $requiredTrips = $request->required_trips ? array_unique($request->required_trips) : [];
        $excludedTrips = $request->excluded_trips ? array_unique($request->excluded_trips) : [];
        $commonTrips = array_intersect($requiredTrips, $excludedTrips);
        if (!empty($commonTrips)) {
            $excludedTrips = array_diff($excludedTrips, $commonTrips);
        }

        $coupon->title = $request->title;
        $coupon->code = $request->code;
        $coupon->value = $request->value;
        $coupon->value_type = $request->value_type;
        $coupon->start_date = !blank($request->start_date) ? Carbon::parse($request->start_date)->format('Y-m-d') : null;
        $coupon->end_date = !blank($request->end_date) ? Carbon::parse($request->end_date)->format('Y-m-d') : null;
        $coupon->usage_limit = $request->usage_limit;
        $coupon->required_trips = !blank($requiredTrips) ? json_encode($requiredTrips) : null;
        $coupon->excluded_trips = !blank($excludedTrips) ? json_encode($excludedTrips) : null;
        $coupon->min_amount = $request->min_amount !== null ? (int)$request->min_amount : null;;
        $coupon->one_time_use = (bool)$request->one_time_use;
        $coupon->status = $request->status;
        $coupon->created_by = auth()->id();
        $coupon->agency_id = $agency->id;
        $coupon->save();

        return ApiResponse::successObject(new CouponResource($coupon), 'Saved', 200);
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

    public function deleteCoupon(Request $request)
    {
        $request->validate([
            'couponId' => 'required|array',
        ]);

        foreach ($request->couponId as $couponId) {
            $coupon = Coupon::findOrFail($couponId);
            if ($coupon->usage_count > 0) {
                return ApiResponse::error([], 'Cannot delete.', 500);
            }
            $coupon->delete();
        }
        return ApiResponse::success([], 'Deleted', 200);
    }
}
