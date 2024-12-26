<?php

namespace App\Http\Controllers;

use App\Http\Resources\Dashboard\DashboardResource;
use App\Models\Booking;
use App\Response\ApiResponse;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function getRecords(): JsonResponse
    {
        $data = [];
        try {
//            bookings
            $bookings                   = Booking::query()
                ->where("agency_id", userAgency('id'))
                ->has("completedPayment")
                ->get();
            $last_month_bookings        = $this->filterBookings($bookings, now()->subMonth()->startOfMonth(),
                now()->subMonth()->endOfMonth());
            $current_month_bookings     = $this->filterBookings($bookings, now()->startOfMonth(), now()->endOfMonth());
            $data["total_bookings"]     = $bookings->count();
            $data["booking_difference"] = $this->getDifferenceVsLastMonth($last_month_bookings->count(),
                $current_month_bookings->count());

//            completed tours
            $completed_tours                    = $bookings->where("ends_at", "<=", now()->format("Y-m-d"));
            $last_month_completed_tours         = $this->filterCompletedTours($completed_tours,
                now()->subMonth()->startOfMonth()->format("Y-m-d"), now()->subMonth()->endOfMonth()->format("Y-m-d"));
            $current_month_completed_tours      = $this->filterCompletedTours($completed_tours,
                now()->startOfMonth()->format("Y-m-d"), now()->format("Y-m-d"));
            $data["completed_tours_difference"] = $this->getDifferenceVsLastMonth($last_month_completed_tours->count(),
                $current_month_completed_tours->count());
            $data["completed_tours"]            = $completed_tours->count();

//            booking value
            $data["booking_value"]            = $bookings->sum("amount");
            $data["booking_value_difference"] = $this->getDifferenceVsLastMonth($last_month_bookings->sum("amount"),
                $current_month_bookings->sum("amount"));

            $data["recent_bookings"]     = DashboardResource::collection($bookings->sortByDesc("id")->take(10));
            $data["upcoming_departures"] = DashboardResource::collection($bookings->where("starts_at", ">=", now()->format("Y-m-d"))->sortBy("starts_at")->take(10));

//            get array of year to date bookings
            $data = $this->getDashboardBookingsRevenues("year_to_date", $bookings) + $data;

            //Admin notification
            $data["admin_notification"] = DB::table("admin_notifications")
                ->where("status", true)
                ->first();

            if ($data["admin_notification"]) {
                $data["admin_notification"]->description = json_decode($data["admin_notification"]->description);
            }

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
     * @param  float|int  $last_month_total
     * @param  float|int  $this_month_total
     * @return float|int
     */
    public function getDifferenceVsLastMonth(float|int $last_month_total, float|int $this_month_total): int|float
    {
        return round(($last_month_total > 0 ? (($this_month_total - $last_month_total) / $last_month_total) * 100 : $this_month_total * 100),
            2);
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
     * @param  Collection|array  $bookings
     * @param  int  $endAt
     * @param  string  $timeFrame
     * @param  array  $data
     * @return array
     */
    public function getBookingsAndRevenues(
        Collection|array $bookings,
        int $startAt,
        int $endAt,
        string $timeFrame,
        Carbon $startTime,
        string $period,
        array $data = []
    ): array {
        if ($bookings instanceof Collection) {
            $bookings = $bookings->filter(function ($booking) {
                return $booking->completedPayment;
            });
        }
        $data["chart_bookings"] = [];
        $data["chart_labels"]   = [];
        $data["chart_revenues"] = [];
        for ($i = $startAt, $j = 1; $i <= $endAt; $i++, $j++) {
            if ($timeFrame == "hour") {
                $hour                   = $startTime->clone()->addHours($j - 1);
                $data["chart_labels"][] = $hour->format("g");
                $filteredBookings       = $this->filterBookings($bookings, $hour->startOfHour()->format("Y-m-d H:i:s"),
                    $hour->endOfHour()->format("Y-m-d H:i:s"));
            } elseif ($timeFrame == "day") {
                if ($period == "this_week" || $period == "last_week") {
                    $day                    = $startTime->clone()->addDays($j - 1);
                    $data["chart_labels"][] = $day->format("l");
                } else {
                    $day                    = $startTime->clone()->addDays($j - 1);
                    $data["chart_labels"][] = $day->format("j");
                }
                $filteredBookings = $this->filterBookings($bookings, $day->startOfDay()->format("Y-m-d H:i:s"),
                    $day->endOfDay()->format("Y-m-d H:i:s"));
            } elseif ($timeFrame == "month") {
                $month                  = $startTime->clone()->addMonths($j - 1);
                $data["chart_labels"][] = $month->format("F");
                $filteredBookings       = $this->filterBookings($bookings,
                    $month->startOfMonth()->format("Y-m-d H:i:s"), $month->endOfMonth()->format("Y-m-d H:i:s"));
            } else { //year
                $year                   = $startTime->clone()->addYears($j - 1);
                $data["chart_labels"][] = $year->format("Y");
                $filteredBookings       = $this->filterBookings($bookings, $year->startOfYear()->format("Y-m-d H:i:s"),
                    $year->endOfYear()->format("Y-m-d H:i:s"));
            }

            $data["chart_bookings"][] = $filteredBookings->count();
            $data["chart_revenues"][] = $filteredBookings->sum("amount");
        }
        return $data;
    }

    public function getDashboardBookingsRevenues($period, Collection $bookings = null): array
    {
        $bookings = $bookings ?? Booking::query()
            ->where("agency_id", userAgency('id'))
            ->get();

        $timeFrame = "month";
        $endAt     = now()->month;
        $time      = now();
        if ($period == "today") {
            $filteredBookings = $this->filterBookings($bookings, now()->startOfDay(), now()->endOfDay());
            $timeFrame        = "hour";
            $time             = now()->startOfDay();
            $endAt            = 24;
        }
        if ($period == "yesterday") {
            $timeFrame        = "hour";
            $endAt            = 24;
            $time             = now()->subDay()->startOfDay();
            $filteredBookings = $this->filterBookings($bookings, now()->subDay()->startOfDay(),
                now()->subDay()->endOfDay());
        }
        if ($period == "this_week") {
            $timeFrame        = "day";
            $endAt            = 7;
            $time             = now()->startOfWeek();
            $filteredBookings = $this->filterBookings($bookings, now()->startOfWeek(), now()->endOfWeek());
        }
        if ($period == "last_week") {
            $timeFrame        = "day";
            $endAt            = 7;
            $time             = now()->subWeek()->startOfWeek();
            $filteredBookings = $this->filterBookings($bookings, now()->subWeek()->startOfWeek(),
                now()->subWeek()->endOfWeek());
        }
        if ($period == "this_month") {
            $timeFrame        = "day";
            $endAt            = now()->endOfMonth()->day;
            $time             = now()->startOfMonth();
            $filteredBookings = $this->filterBookings($bookings, now()->startOfMonth(), now()->endOfMonth());
        }
        if ($period == "last_month") {
            $timeFrame        = "day";
            $endAt            = now()->subMonth()->endOfMonth()->day;
            $time             = now()->subMonth()->startOfMonth();
            $filteredBookings = $this->filterBookings($bookings, now()->subMonth()->startOfMonth(),
                now()->subMonth()->endOfMonth());
        }
        if ($period == "year_to_date") {
            $timeFrame        = "month";
            $endAt            = now()->month;
            $time             = now()->startOfYear();
            $filteredBookings = $this->filterBookings($bookings, now()->startOfYear(), now());
        }
        if ($period == "last_year") {
            $timeFrame        = "month";
            $endAt            = 12;
            $time             = now()->subYear()->startOfYear();
            $filteredBookings = $this->filterBookings($bookings, now()->subYear()->startOfYear(),
                now()->subYear()->endOfYear());
        }
        if ($period == "custom") {
            $startDate = request("dates")[0] ?? $bookings->min("created_at");
            $endDate   = request("dates")[1] ?? now();
            $startDate = $startDate ? Carbon::parse($startDate) : null;
            $endDate   = $endDate ? Carbon::parse($endDate) : null;

//            if start date and end date is not in the same year
            if ($startDate->year != $endDate->year) {
                $timeFrame = "year";
                $startAt   = $startDate->year;
                $endAt     = $endDate->year;
                $time      = $startDate->startOfYear();
            } elseif ($startDate->diffInMonths($endDate) > 1) { // if start date and end date is not in the same month but same year
                $timeFrame = "month";
                $startAt   = $startDate->month;
                $endAt     = $endDate->month;
                $time      = $startDate->startOfMonth();
            } elseif ($startDate->diffInDays($endDate) > 1) { // if start date and end date is not in the same day but same month
                $timeFrame = "day";
                $startAt   = $startDate->day;
                $endAt     = $endDate->day;
                $time      = $startDate->startOfDay();
            } else { // if start date and end date is not in the same hour but same day
                $timeFrame = "hour";
                $startAt   = $startDate->hour;
                $endAt     = $endDate->hour;
                $time      = $startDate->startOfDay();
            }
            $filteredBookings = $this->filterBookings($bookings, $startDate, $endDate);
        }
        return $this->getBookingsAndRevenues($filteredBookings ?? $bookings, $startAt ?? 1, $endAt, $timeFrame, $time,
            $period);
    }

    public function markSetupWidgetComplete(): JsonResponse
    {
        $agency = userAgency();
        $agency->update(["setup_widget_complete" => true]);
        return ApiResponse::success([], 'success', 200);
    }
}
