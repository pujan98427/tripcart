<?php

namespace App\Http\Controllers;

use App\Http\Resources\Dashboard\DashboardResource;
use App\Models\Booking;
use App\Models\Trip;
use App\Response\ApiResponse;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function getRecords(): JsonResponse
    {
        $data = [];
        try {
            $bookings_for_last_month = $this->getBookings(now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth());
            $bookings_for_current_month = $this->getBookings(now()->startOfMonth(), now()->endOfMonth());

//            find out the difference of bookings between last month and current month in percentage
            $data["booking_difference"] = $this->getDifferenceVsLastMonth($bookings_for_last_month->count(), $bookings_for_current_month->count());
            $last_month_completed_tours = $this->getCompletedTours(now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth());

            $data["no_of_bookings"] = $bookings_for_current_month->count();
            $data["booking_value"] = $bookings_for_current_month->sum("amount");
            $data["completed_tours"] = $this->getCompletedTours(now()->startOfMonth(), now()->endOfMonth());

            $data["recent_bookings"] = DashboardResource::collection($this->getBookings()->sortByDesc("created_at"));
            $data["upcoming_departures"] = DashboardResource::collection($this->getBookings(now()->format("Y-m-d"))->sortBy("starts_at"));

            return ApiResponse::success($data, 'success', 200);
        } catch (Exception $exception) {
            return ApiResponse::error([], $exception->getMessage(), 500);
        }
    }

    /**
     * @return Builder[]|Collection
     */
    public function getBookings($startDate = null, $endDate = null): array|Collection
    {
        $BookingQuery = Booking::query()
            ->whereHas("trip", function ($query) use ($startDate, $endDate) {
                $query->whereHas("user", function ($q) use ($startDate, $endDate) {
                    $q->where("agency_id", auth()->user()->agency_id);
                });
            });
        if ($startDate) {
            $BookingQuery->whereDate("starts_at", ">=", $startDate);
        }
        if ($endDate){
            $BookingQuery->whereDate("starts_at", "<=", $endDate);
        }
        return $BookingQuery->get();
    }

    /**
     * @return int
     */
    public function getCompletedTours($startDate, $endDate): int
    {
        return Trip::query()
            ->whereDate("starting_date_time", ">=", $startDate)
            ->whereDate("starting_date_time", "<=", $endDate)
            ->whereHas("user", function ($query) {
                $query->where("agency_id", auth()->user()->agency_id);
            })->count();
    }

    /**
     * @param float|int $last_month_total
     * @param float|int $this_month_total
     * @return float|int
     */
    public function getDifferenceVsLastMonth(float|int $last_month_total, float|int $this_month_total): int|float
    {
        return $last_month_total > 0 ? (($this_month_total - $last_month_total) / $last_month_total) * 100 : 0;
    }
}
