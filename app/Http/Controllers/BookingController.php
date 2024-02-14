<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookingResource;
use App\Http\Resources\BookingShowResource;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Response\ApiResponse;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with([
            'completedPayment', 'leadTraveller', 'bookkeepings', 'trip'
        ])
            ->withCount('travellers')
            ->where('user_id', auth()->id())
            ->get();


        return BookingResource::collection($bookings);
    }

    public function show(string $slug)
    {
        $booking = Booking::with(['trip', 'leadTraveller', 'completedPayment' => fn ($q) => $q->with('paymentGateway')])
            ->withCount('travellers')
            ->where('user_id', auth()->id())
            ->where('slug', $slug)
            ->first();

        if (!$booking) {
            return ApiResponse::error(message: 'Booking not found', statusCode: 404);
        }

        return new BookingShowResource($booking);
    }
}
