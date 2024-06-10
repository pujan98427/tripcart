<?php

namespace App\Http\Controllers;

use App\Http\Resources\Dashboard\DashboardResource;
use App\Models\Booking;
use App\Response\ApiResponse;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Config;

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
            $completed_tours = $bookings->where("ends_at", "<=", now()->format("Y-m-d"));
            $last_month_completed_tours = $this->filterCompletedTours($completed_tours, now()->subMonth()->format("Y-m-d"), now()->subMonth()->endOfMonth()->format("Y-m-d"));
            $current_month_completed_tours = $this->filterCompletedTours($completed_tours, now()->startOfMonth()->format("Y-m-d"), now()->format("Y-m-d"));
            $data["completed_tours_difference"] = $this->getDifferenceVsLastMonth($last_month_completed_tours->count(), $current_month_completed_tours->count());
            $data["completed_tours"] = $completed_tours->count();

//            booking value
            $data["booking_value"] = $bookings->sum("amount");
            $data["booking_value_difference"] = $this->getDifferenceVsLastMonth($last_month_bookings->sum("amount"), $current_month_bookings->sum("amount"));

            $data["recent_bookings"] = DashboardResource::collection($bookings->sortByDesc("created_at")->take(10));
            $data["upcoming_departures"] = DashboardResource::collection($bookings->where("starts_at", ">=", now()->format("Y-m-d"))->sortBy("starts_at"));

//            get array of year to date bookings
            $data = $this->getBookingsAndRevenues($bookings, now()->month, "month", $data);

            return ApiResponse::success($data, 'success', 200);
        } catch (Exception $exception) {
            return ApiResponse::error([], $exception->getMessage(), 500);
        }
    }


    public function filterBookings(Collection $bookings, $startDate = null, $endDate = null): array|Collection
    {
        $filteredBookings = $bookings;
        if ($startDate) {
            $filteredBookings = $filteredBookings->where("created_at", ">=", $startDate);
        }
        if ($endDate) {
            $filteredBookings = $filteredBookings->where("created_at", "<=", $endDate);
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
        return $last_month_total > 0 ? (($this_month_total - $last_month_total) / $last_month_total) * 100 : $this_month_total * 100;
    }

    /**
     * @return Collection
     */
    public function filterCompletedTours($tours, $startDate = null, $endDate = null): Collection
    {
        $filteredTours = [];
        if ($startDate) {
            $filteredTours = $tours->where("ends_at", ">=", $startDate);
        }
        if ($endDate) {
            $filteredTours = $tours->where("ends_at", "<=", $endDate);
        }
        return $filteredTours;
    }

    /**
     * @param Collection|array $bookings
     * @param int $endAt
     * @param string $timeFrame
     * @param array $data
     * @param string $period
     * @return array
     */
    public function getBookingsAndRevenues(Collection|array $bookings, int $endAt, string $timeFrame, array $data = [], $period = "month"): array
    {
        $data["chart_bookings"] = [];
        $data["chart_labels"] = [];
        $data["chart_revenues"] = [];

        for ($i = 1; $i <= $endAt; $i++) {
            if ($timeFrame == "hour") {
                $hour = now()->startOfDay()->addHours($i - 1);
                $data["chart_labels"][] = $hour->format("g");

                $filteredBookings = $this->filterBookings($bookings, $hour->startOfHour()->format("Y-m-d H:i:s"), $hour->endOfHour()->format("Y-m-d H:i:s"));
            } elseif ($timeFrame == "day") {
                if ($period == "this_month" || $period == "last_month") {
                    $day = now()->startOfMonth()->addDays($i - 1);
                    $data["chart_labels"][] = $day->format("j");
                } else {
                    $day = now()->startOfWeek()->addDays($i - 1);
                    $data["chart_labels"][] = $day->format("l");
                }
                $filteredBookings = $this->filterBookings($bookings, $day->startOfDay()->format("Y-m-d H:i:s"), $day->endOfDay()->format("Y-m-d H:i:s"));
            } else {
                $month = now()->startOfYear()->addMonths($i - 1);
                $data["chart_labels"][] = $month->format("F");
                $filteredBookings = $this->filterBookings($bookings, $month->startOfMonth()->format("Y-m-d H:i:s"), $month->endOfMonth()->format("Y-m-d H:i:s"));
            }

            $data["chart_bookings"][] = $filteredBookings->count();
            $data["chart_revenues"][] = $filteredBookings->sum("amount");
        }
        return $data;
    }

    public function getDashboardBookingsRevenues($period)
    {
        $bookings = Booking::whereHas("user", function ($query) {
                $query->where("agency_id", auth()->user()->agency_id);
            })->get();

        $timeFrame = "month";
        $endAt = now()->month;

        if ($period == "today") {
            $filteredBookings = $this->filterBookings($bookings, now()->startOfDay(), now()->endOfDay());
            $timeFrame = "hour";
            $endAt = 24;
        }
        if ($period == "yesterday") {
            $timeFrame = "hour";
            $endAt = 24;
            $filteredBookings = $this->filterBookings($bookings, now()->subDay()->startOfDay(), now()->subDay()->endOfDay());
        }
        if ($period == "this_week") {
            $timeFrame = "day";
            $endAt = 7;
            $filteredBookings = $this->filterBookings($bookings, now()->startOfWeek(), now()->endOfWeek());
        }
        if ($period == "last_week") {
            $timeFrame = "day";
            $endAt = 7;
            $filteredBookings = $this->filterBookings($bookings, now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek());
        }
        if ($period == "this_month") {
            $timeFrame = "day";
            $endAt = now()->endOfMonth()->day;
            $filteredBookings = $this->filterBookings($bookings, now()->startOfMonth(), now()->endOfMonth());
        }
        if ($period == "last_month") {
            $timeFrame = "day";
            $endAt = now()->subMonth()->endOfMonth()->day;
            $filteredBookings = $this->filterBookings($bookings, now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth());
        }
        if ($period == "year_to_date") {
            $timeFrame = "month";
            $endAt = now()->month;
            $filteredBookings = $this->filterBookings($bookings, now()->startOfYear(), now());
        }
        if ($period == "last_year") {
            $timeFrame = "month";
            $endAt = 12;
            $filteredBookings = $this->filterBookings($bookings, now()->subYear()->startOfYear(), now()->subYear()->endOfYear());
        }
        return $this->getBookingsAndRevenues($filteredBookings ?? $bookings, $endAt, $timeFrame, [], $period);
    }
}
