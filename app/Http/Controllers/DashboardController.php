<?php

namespace App\Http\Controllers;

use App\Http\Resources\Dashboard\DashboardResource;
use App\Models\Booking;
use App\Response\ApiResponse;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function getRecords(): JsonResponse
    {
        $data = [];
        try {
//            bookings
            $bookings = Booking::query()
                ->whereHas("user", function ($query) {
                    $query->where("agency_id", auth()->user()->agency_id);
                })->get();
            $last_month_bookings = $this->filterBookings($bookings, now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth());
            $current_month_bookings = $this->filterBookings($bookings, now()->startOfMonth(), now()->endOfMonth());
            $data["total_bookings"] = $bookings->count();
            $data["booking_difference"] = $this->getDifferenceVsLastMonth($last_month_bookings->count(), $current_month_bookings->count());

//            completed tours
            $completed_tours = $bookings->where("ends_at", ">=", now()->format("Y-m-d"));
            $last_month_completed_tours = $this->filterCompletedTours($completed_tours, now()->subMonth()->format("Y-m-d"), now()->subMonth()->endOfMonth());
            $current_month_completed_tours = $this->filterCompletedTours($completed_tours, now()->startOfMonth(), now()->endOfMonth());
            $data["completed_tours_difference"] = $this->getDifferenceVsLastMonth($last_month_completed_tours->count(), $current_month_completed_tours->count());
            $data["completed_tours"] = $completed_tours->count();

//            booking value
            $data["booking_value"] = $bookings->sum("amount");
            $data["booking_value_difference"] = $this->getDifferenceVsLastMonth($last_month_bookings->sum("amount"), $current_month_bookings->sum("amount"));

            $data["recent_bookings"] = DashboardResource::collection($bookings->sortByDesc("created_at")->take(10));
            $data["upcoming_departures"] = DashboardResource::collection($bookings->where("starts_at", ">=", now()->format("Y-m-d"))->sortBy("starts_at"));

//            get array of year to date bookings
            $data = $this->getBookingsAndRevenues($data, $bookings);

            return ApiResponse::success($data, 'success', 200);
        } catch (Exception $exception) {
            return ApiResponse::error([], $exception->getMessage(), 500);
        }
    }


    public function filterBookings(Collection $bookings, $startDate = null, $endDate = null): array|Collection
    {
        $filteredBookings = "";
        if ($startDate) {
            $filteredBookings = $bookings->where("created_at", ">=", $startDate);
        }
        if ($endDate) {
            $filteredBookings = $bookings->where("created_at", "<=", $endDate);
        }
        return $filteredBookings;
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

    /**
     * @return Collection
     */
    public function filterCompletedTours($tours, $startDate = null, $endDate = null): Collection
    {
        if ($startDate) {
            $tours->where("ends_at", ">=", $startDate);
        }
        if ($endDate) {
            $tours->where("ends_at", "<=", $endDate);
        }
        return $tours;
    }

    /**
     * @param array $data
     * @param Collection|array $bookings
     * @return array
     */
    public function getBookingsAndRevenues(array $data, Collection|array $bookings, $period = null): array
    {
        $data["chart_bookings"] = [];
        $data["chart_labels"] = [];
        $data["chart_revenues"] = [];
//        if ($period == "day"){
//            $endPeriod = 24;
//        }elseif ($period == "week"){
//            $endPeriod = 7;
//        }elseif ($period == "month"){
////            weeks in current month
//            $endPeriod = now()->endOfMonth()->weekOfMonth;
//        }elseif ($period == "year"){
//            $endPeriod = 12;
//        }else{
//            $endPeriod = 0;
//        }
        for ($i = 1; $i <= now()->month; $i++) {
            $month = now()->startOfYear()->addMonths($i - 1);
            $filteredBookings = $this->filterBookings($bookings, $month->startOfMonth(), $month->endOfMonth());
            $data["chart_bookings"][] = $filteredBookings->count();
            $data["chart_labels"][] = now()->startOfYear()->addMonths($i - 1)->format("F");
            $data["chart_revenues"][] = $filteredBookings->sum("amount");
        }
        return $data;
    }

    public function getDashboardBookingsRevenues($period)
    {
        $bookings = Booking::query()
            ->whereHas("user", function ($query) {
                $query->where("agency_id", auth()->user()->agency_id);
            })->get();
        if ($period == "today") {
            $filteredBookings = $this->filterBookings($bookings, $period->startOfDay(), $period->endOfDay());
            $data["chart_bookings"][] = $filteredBookings->count();
            $data["chart_months"][] = $period->format("F");
            $data["chart_revenues"][] = $filteredBookings->sum("amount");
        }
        if ($period == "yesterday") {
            $filteredBookings = $this->filterBookings($bookings, $period->startOfDay(), $period->endOfDay());
        }
        if ($period == "this_week") {
            $filteredBookings = $this->filterBookings($bookings, now()->startOfWeek(), now()->endOfWeek());
        }
        if ($period == "last_week") {
            $filteredBookings = $this->filterBookings($bookings, now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek());
        }
        if ($period == "this_month") {
            $filteredBookings = $this->filterBookings($bookings, now()->startOfMonth(), now()->endOfMonth());
        }
        if ($period == "last_month") {
            $filteredBookings = $this->filterBookings($bookings, now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth());
        }
        if ($period == "this_year") {
            $filteredBookings = $this->filterBookings($bookings, now()->startOfYear(), now()->endOfYear());
        }
        if ($period == "last_year") {
            $filteredBookings = $this->filterBookings($bookings, now()->subYear()->startOfYear(), now()->subYear()->endOfYear());
        }

    }
}
