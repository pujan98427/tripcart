<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\TripPriceCategory;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with([
            'completedPayment', 'travellers' => fn ($query) => $query->whereNotNull('email'), 'bookkeepings', 'trip'
        ])
            ->withCount('travellers')
            ->where('user_id', auth()->id())
            ->get();


        return BookingResource::collection($bookings);
    }
}
