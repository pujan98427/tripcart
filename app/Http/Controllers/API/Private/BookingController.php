<?php

namespace App\Http\Controllers\API\Private;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $agencyId = $request->header('X-Agency-ID');
        $bookings = Booking::where('agency_id', $agencyId)->paginate();
        return response()->json($bookings);
    }

    public function show($id)
    {
        return response()->json(Booking::findOrFail($id));
    }

}
