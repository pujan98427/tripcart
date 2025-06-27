<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatusType;
use App\Http\Requests\Booking\BookingUpdateRequest;
use App\Http\Requests\Booking\ManualBookingRequest;
use App\Http\Resources\BookingResource;
use App\Http\Resources\BookingShowResource;
use App\Http\Resources\Email\EmailSequenceGlobalResource;
use App\Http\Resources\UpcomingTourResource;
use App\Mail\AccountCreationNotification;
use App\Models\Booking;
use App\Models\Builder\CheckoutFormTraveler;
use App\Models\Client\ClientUser;
use App\Models\EmailIntegration;
use Illuminate\Support\Str;
use App\Models\EmailSequenceEmail;
use App\Models\EmailSequenceGlobal;
use App\Models\ExtraServiceItem;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\SequenceEntry;
use App\Models\Trip;
use App\Models\TripBookingStatus;
use App\Models\TripPriceCategory;
use App\Models\TripRoomSetting;
use App\Response\ApiResponse;
use App\Services\Booking\BookingService;
use App\Services\Email\AccountEmailTemplateFormattingService;
use App\Services\Email\DelayDateTimeService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Mail\Mailer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        return BookingResource::collection(Booking::filteredBookingList(userAgency('id')));
    }

    public function show(string $slug)
    {
        $agency = userAgency();
        $booking = Booking::with([
            'trip',
            'bookingDate',
            'travellers.category',
            'leadTraveller',
            'completedPayment' => fn($q) => $q->with('paymentGateway'),
            'manualBookkeepings'
        ])
            ->where('agency_id', $agency->id)
            ->where('slug', $slug)
            ->first();

        if (!$booking) {
            return ApiResponse::error(message: 'Booking not found', statusCode: 404);
        }

        //        nationalities
        $path          = public_path('js/nationalities.json');
        $nationalities = File::get($path);
        $nationalities = json_decode($nationalities, true);

        $price_details    = [];
        $extra_services   = [];
        $rooms   = [];
        $price_categories = TripPriceCategory::select("id", "slug", "label", "agency_id", "status")->where(
            'agency_id',
            $agency->id
        )->where("status", 1)->get();
        $trip_prices      = $booking->trip->prices;

        // differentiating the data for manual booking and normal bookings
        $isManualBooking = $booking->is_manual_booking;
        $allBookkeepings = $isManualBooking ? $booking->manualBookkeepings : $booking->bookkeepings;
        foreach ($allBookkeepings as $bookkeeping) {
            if ($bookkeeping->accountable_type == "App\Models\TripPriceCategory") {
                if($isManualBooking){
                    $price_details['Traveller'] = [
                        "label"      => "Traveller",
                        "slug"       => "Traveller",
                        "quantity"   => (float) $bookkeeping->quantity,
                        "price"      => (float) $bookkeeping->base_price,
                        "cost"       => (float) ($bookkeeping->base_price * $bookkeeping->quantity),
                        'discount'   => (float) 0,
                        'base_price' => (float) $bookkeeping->base_price,
                    ];
                }else{
                    $price_details[$bookkeeping->accountable->slug] = [
                        "label"      => $bookkeeping->accountable->label,
                        "slug"       => $bookkeeping->accountable->slug,
                        "quantity"   => (float) $bookkeeping->quantity,
                        "price"      => (float) $bookkeeping->base_price,
                        "cost"       => (float) ($bookkeeping->base_price * $bookkeeping->quantity),
                        'discount'   => (float) $bookkeeping->discount_amount,
                        'base_price' => (float) $bookkeeping->base_price,
                    ];
                }
            }
            if ($bookkeeping->accountable_type == "App\Models\ExtraServiceItem") {
                $extra_services[] = [
                    "title"      => ($bookkeeping?->accountable?->title) ?? ($bookkeeping->accountable_name) ?? ("Deleted Add On"),
                    "cost"       => (float) ($bookkeeping->base_price * $bookkeeping->quantity),
                    "quantity"   => (float) $bookkeeping->quantity,
                    "base_price" => (float) $bookkeeping->base_price,
                ];
            }

            if ($bookkeeping->accountable_type == "App\Models\TripRoomSetting") {
                $rooms[] = [
                    "title"      => ($bookkeeping?->accountable?->globalRoomSetting?->room_type) ?? ($bookkeeping->accountable_name) ?? ("Deleted Room"),
                    "cost"       => $bookkeeping->base_price * $bookkeeping->quantity,
                    "quantity"   => $bookkeeping->quantity,
                    "base_price" => $bookkeeping->base_price,
                ];
            }
        }

        $currency     = $agency->currency;
        $bookingFeeData = $agency->bookingfee;
        if ($bookingFeeData) {
            $booking_fee  = [
                "show_booking_fee" => $bookingFeeData->show_booking_fee,
                "amount" => $booking->booking_fee,
                "label"    => $bookingFeeData->booking_fee_label,
                'tooltip'  => $bookingFeeData->booking_fee_tooltip,
            ];
        } else {
            $booking_fee  = [
                "show_booking_fee" => false,
                "amount" => 0,
                "label"    => null,
                'tooltip'  => null,
            ];
        }
        $partialPaymentLink = $booking->status == 'Partial Paid' ? url(userDomain() . "/" . data_get($agency->seo, 'client_account') . "/dashboard/?booking=" . $booking->slug) : null;
        $isDynamicTraveller = (bool) ($booking->travellers->isNotEmpty() && $booking->travellers->first()->is_dynamic_traveller);
        return ApiResponse::success(data: [
            "booking"          => new BookingShowResource($booking),
            "currency"         => $currency,
            'round_off_discount' => $agency->getValue("round_off_discount"),
            "nationalities"    => $nationalities,
            "extra_services"   => $extra_services,
            'rooms'            => $rooms,
            "price_details"    => $price_details,
            "price_categories" => $price_categories,
            "trip_prices"      => $trip_prices,
            "booking_fee"      => $booking_fee,
            "payment_link"     => $partialPaymentLink,
            'is_dynamic_traveller' => $isDynamicTraveller
        ]);
    }

    public function update(BookingUpdateRequest $request, $slug)
    {
        $booking = Booking::where("slug", $slug)->first();
        if (is_null($booking)) {
            abort(404);
        }
        $bookkeepings          = $booking->bookkeepings;
        $trip_price_categories = TripPriceCategory::whereIn("slug", array_keys($request["price_details"]))
            ->where('agency_id', userAgency('id'))
            ->get();
        $requestStatus = data_get($request, 'booking.status');

        $isStatusChanged = $booking->status !== $request['booking']['status'];

        try {
            DB::beginTransaction();
            // manual booking updates and remaining as previous data
            if ($booking->is_manual_booking) {
                $booking->booked_date = Carbon::parse($request["booking"]["date"]["booked"]);
                $booking->price_per_traveller = $request["booking"]["travelers"]["price_per_traveller"];
            } else {
                $booking->created_at = Carbon::parse($request["booking"]["date"]["booked"]);
                foreach ($request["price_details"] as $price_category_slug => $price_detail) {
                    $trip_price_category = $trip_price_categories->where("slug", $price_category_slug)->first();
                    $bookkeeping         = $bookkeepings->where("accountable_id", $trip_price_category->id)->first();
                    if ($bookkeeping) {
                        $bookkeeping->quantity        = $price_detail["quantity"];
                        $bookkeeping->discount_amount = $bookkeeping->base_price - floatval($price_detail["price"]);
                        $bookkeeping->save();
                    }
                }
                $bookkeepings = $booking->bookkeepings->map(function ($bookkeeping) {
                    $bookkeeping->subtotal = $bookkeeping->quantity * $bookkeeping->base_price;
                    $bookkeeping->discount = $bookkeeping->quantity * ($bookkeeping->discount_amount ?? 0);

                    return $bookkeeping;
                });
            }

            $booking->subtotal   = $bookkeepings->sum("subtotal");
            $booking->discount   = $bookkeepings->sum("discount");
            if(!$isStatusChanged){
                $booking->amount     = $bookkeepings->sum("subtotal") - $bookkeepings->sum("discount");
            }
            // update date only if its changed
            if(Carbon::hasFormat($request["booking"]["date"]["start"], 'Y-m-d')){
                $booking->starts_at  = Carbon::createFromFormat('Y-m-d', $request["booking"]["date"]["start"])->format('Y-m-d H:i:s');
            }
            if(Carbon::hasFormat($request["booking"]["date"]["end"], 'Y-m-d')){
                $booking->ends_at    = Carbon::createFromFormat('Y-m-d', $request["booking"]["date"]["end"])->format('Y-m-d H:i:s');
            }
            $booking->note       = $request["booking"]["note"] ?? "";
            $booking->save();

            $travellersData = collect($request["booking"]["travelers"]["list"])->map(function (
                $traveller, $key
            ) use ($request, $booking) {

                if($request->has('is_dynamic_traveller') && $request->input('is_dynamic_traveller') == true){
                    return [
                        'id' => $traveller['id'] ?? null,
                        'trip_price_category_id' => $traveller['trip_price_category_id'] ?? null,
                        'honorific' => $traveller['honorific'] ?? null,
                        'full_name' => (isset($traveller["firstName"]) ? $traveller["firstName"] : '') . " " . (isset($traveller["lastName"]) ? $traveller["lastName"] : ''),
                        'email' => $traveller['email'] ?? null,
                        'phone' => $traveller['phone'] ?? null,
                        'dob' => $traveller['dob'] ?? null,
                        'nationality' => $traveller['nationality'] ?? null,
                        'is_dynamic_traveller' => true,
                        'other_info' => array_filter(
                            array_diff_key($traveller, array_flip(['honorific', 'name', 'firstName', 'lastName', 'email', 'phone', 'dob', 'nationality','additional_info','status'])),
                            function($value) {
                                return !is_null($value) && $value !== '';
                            }
                        )
                    ];
                }else{
                    $dob = $traveller["dob"];
                    
                    return [
                        'id' => $traveller['id'] ?? null,
                        "honorific"   => $traveller["honorific"],
                        "full_name"   => $traveller["first_name"] . " " . $traveller["last_name"],
                        "email"       => $traveller["email"],
                        "phone"       => $traveller["phone"],
                        "dob"         => Carbon::createFromFormat(
                            "Y-m-d",
                            $dob["year"] . "-" . $dob["month"] . "-" . $dob["day"]
                        )->toDateTimeString(),
                        "nationality" => $traveller["country"],
                    ];
                }
            })->toArray();

            foreach ($travellersData as $travellerData) {
                $id = $travellerData['id'] ?? null;
                $attributes = $travellerData;
                unset($attributes['id']);
                $booking->travellers()->updateOrCreate(
                    ['id' => $id, 'booking_id' => $booking->id],
                    $attributes
                );
            }

            // Handle payment status updates based on booking status changes
            $paymentStatus = match($requestStatus) {
                'Completed' => function() use ($booking) {
                    if ($booking->incompletedPayment()->exists() || ($booking->completedPayment()->exists() && (!$booking->is_payment_settled))) {
                        $this->markAsComplete(request(), $booking->slug);
                        return ['status' => PaymentStatusType::COMPLETED, 'settled' => true];
                    }
                    return null;
                },
                'Partial Paid' => function() use ($booking) {
                    if ($booking->completedPayment()->exists() || $booking->incompletedPayment()->exists()) {
                        return ['status' => PaymentStatusType::COMPLETED, 'settled' => false];
                    }
                    return null;
                },
                'Pending' => function() use ($booking) {
                    if ($booking->completedPayment()->exists()) {
                        return ['status' => PaymentStatusType::PENDING, 'settled' => false];
                    }
                    return null;
                },
                default => null
            };

            if ($paymentStatus) {
                $result = $paymentStatus();
                if ($result) {
                    if($result['status'] == PaymentStatusType::COMPLETED) {
                        $booking->incompletedPayment()->update(['status' => $result['status'], 'is_status_updated' => true, 'status_updated_at' => now()]);
                    } else {
                        $booking->completedPayment()->update(['status' => $result['status'], 'is_status_updated' => true, 'status_updated_at' => now()]);
                    }
                    $booking->is_payment_settled = $result['settled'];
                    $booking->user_id = auth()->user()->id;
                    $booking->save();
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::error([], $e->getMessage(), 500);
        }

        return ApiResponse::success([], "Updated Successfully");
    }

    public static function getFormInfo($travellerType, $agencyID)
    {
        if (!in_array($travellerType, ['lead_traveller', 'additional_traveller'])) {
            return null;
        }

        $query = CheckoutFormTraveler::where('agency_id', $agencyID);

        $form = match ($travellerType) {
            'lead_traveller' => $query->leadTraveller()->first(),
            'additional_traveller' => $query->additionalTraveller()->first(),
            default => null,
        };

        return $form?->form_fields ?? null;
    }

    public function markAsComplete(Request $request, $slug)
    {
        $booking = Booking::where("slug", $slug)->first();
        if (is_null($booking)) {
            return ApiResponse::error([], "Booking not found", 404);
        }

        $booking->paid_amount           = $booking->amount;
        $booking->manually_completed    = true;
        $booking->manually_completed_by = auth()->user()->id;
        $booking->manually_completed_at = now();

        // check if the payment is an abandon cart payment
        $isAbandonCartEmail = false;
        if ($booking->incompletedPayment && (data_get($booking->incompletedPayment, 'is_abandon_cart_email_sent') || data_get($booking->incompletedPayment, 'abandon_cart_email_sent_at'))) {
            $isAbandonCartEmail = true;
        }

        $booking->incompletedPayment()->update(['status' => PaymentStatusType::COMPLETED]);
        $booking->is_payment_settled = true;
        $booking->save();

        if ($booking->completedPayment->paymentGateway->name == "Book Now & Pay Later") {
            $emailSequence = EmailSequenceEmail::where([
                'agency_id' => userAgency()->id,
                'type' => 'customer',
                'name' => 'Booking Confirmation',
                'is_active' => 1
            ])->first();
            if ($emailSequence) {
                $sequence = SequenceEntry::where([
                    'agency_id' => userAgency()->id,
                    'resourceable_id' => $booking->id,
                    'resourceable_type' => Booking::class,
                    'sequence_email_id' => $emailSequence->id
                ])->first();

                if ($sequence) {
                    $time = DelayDateTimeService::timestamp(now())
                        ->specifyTime($emailSequence->trigger_duration)
                        ->generate(Str::lower(Str::upper($emailSequence->trigger_unit)));

                    SequenceEntry::create([
                        'agency_id' => userAgency()->id,
                        'user_id' => auth()->user()->id,
                        'resourceable_type' => Booking::class,
                        'resourceable_id' => $booking->id,
                        'customer_details' => $sequence->customer_details,
                        'booking_info' => $sequence->booking_info,
                        'sequence_email_id' => $emailSequence->id,
                        'is_pending' => false,
                        'is_executed' => false,
                        'execute_at' => $time,
                    ]);
                }
            }
        }
        //        if not partial paid booking or is an abandon cart payment
        if (!$booking->paid_amount || !$booking->deposit_amount || $isAbandonCartEmail) {
            BookingService::bookingCount($booking);
        }
        return ApiResponse::success([], "Updated Successfully");
    }

    public function getUpcomingTours(Request $request)
    {
        /**
         * Filter input from request
         */
        $filter = $request->filter;
        $customDateFrom = $request->custom_from ? Carbon::parse($request->custom_from)->startOfDay() : null;
        $customDateTo = $request->custom_to ? Carbon::parse($request->custom_to)->endOfDay() : null;

        /**
         * calculate from_date and to_date for filter
         */
        switch ($filter) {
            case 'today':
                $date = [Carbon::now()->startOfDay(), Carbon::now()->endOfDay()]; // today
                break;
            case 'this-week':
                $date = [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]; // this week
                break;
            case 'next-15-days':
                $date = $date = [Carbon::now()->subDay(), Carbon::now()->addDays(15)]; //next 15 days
                break;
            case 'this-month':
                $date = [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]; // this month
                break;
            case 'next-month':
                $date = [Carbon::now()->startOfMonth()->addMonth(), Carbon::now()->endOfMonth()->addMonth()]; // next month
                break;
            default:
                $date = [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]; // this week
        }

        $query = Booking::query();
        $query->with(['trip', 'bookingDate','travellers', 'completedPayment'=>function($q){
                $q->where('status', PaymentStatusType::COMPLETED->value);
            }])
            ->where("agency_id", userAgency('id'))
            ->whereHas(
                'completedPayment',
                    function ($q) {
                        $q->where('status', PaymentStatusType::COMPLETED->value);
                    }
                );

        if (!blank($customDateFrom) or !blank($customDateTo)) {
            $query->whereBetween('starts_at', [$customDateFrom, $customDateTo]);
        } else {
            $query->whereBetween('starts_at', $date);
        }

        $query->withCount('travellers')
            ->orderBy('starts_at');

        // Get unique bookings based on trip_id, date, and time
        $bookings = $query->get()->unique(function ($item) {
            return $item['trip_id'] . $item['bookingDate']['date'] . $item['bookingDate']['time'];
        });
        return UpcomingTourResource::collection($bookings);
    }

    public function destroy($slug)
    {
        // Delete booking with related data
        $status = $this->deleteBookingWithRelatedData($slug);

        if($status == "success") {
            return ApiResponse::success([], 'Booking deleted successfully');
        } else {
            return ApiResponse::error([], 'Failed to delete booking', 500);
        }
    }

    public function multiDelete(Request $request)
    {
        $errorSlugs = [];
        foreach ($request->bookingId as $bookingSlug) {
           $status = $this->deleteBookingWithRelatedData($bookingSlug);
            if ($status == "failed") {
                $errorSlugs[] = $bookingSlug;
            }
        }
        if(count($errorSlugs) > 0) {
            return ApiResponse::error([], 'Failed to delete bookings', 500);
        }
        return ApiResponse::success([], 'Bookings deleted successfully');
    }

    /**
     * Delete booking with related data
     *
     * @param Booking $booking
     * @return string
     */
    public function deleteBookingWithRelatedData(string $slug): string
    {
        $status = "";
        $booking = Booking::where('slug', $slug)
            ->where('agency_id', userAgency('id'))
            ->first();

        if (!$booking) {
            return "failed";
        }
        try {
            DB::beginTransaction();

            $bookingDate = $booking->bookingDate;
            if ($bookingDate) {
                $startsAt = "$bookingDate->date $bookingDate->time";
                $bookingStatus = TripBookingStatus::where('trip_date_id', $bookingDate->trip_date_id)
                    ->where('trip_id', $booking->trip_id)
                    ->where('starts_at', $startsAt)
                    ->first();

                // if the booking is completed and there is a payment, then decrease the booking count
                if ($bookingStatus && $bookingStatus->booking_count > 0 && $booking->completedPayment) {
                    $bookingStatus->booking_count = $bookingStatus->booking_count - $booking->traveler_size;
                    $bookingStatus->save();
                    // if the booking count for a specific date and time is 0, then delete the booking status data
                    if ($bookingStatus->booking_count == 0) {
                        $bookingStatus->delete();
                    }
                }
                $bookingDate->delete();
            }

            // delete the data related to the booking
            $booking->bookkeepings()->delete();
            $booking->travellers()->delete();
            $booking->manualBookkeepings()->delete();

            // delete the payment data
            $booking->completedPayment()->delete();
            $booking->incompletedPayment()->delete();

            // delete the booking data
            $booking->delete();

            DB::commit();
            $status = "success";
        } catch (\Exception $e) {
            DB::rollBack();
            $status = "failed";
        }

        return $status;
    }

    public function getNationalities()
    {
        $path = public_path('js/nationalities.json');
        $nationalities = File::get($path);
        $nationalities = json_decode($nationalities, true);
        return ApiResponse::success($nationalities);
    }

    public function manualBooking(ManualBookingRequest $request)
    {
        $agency = userAgency();
        $priceCategory = $agency->priceCategories()->first();

        // Extract and normalize input
        $bookingData   = $request->booking;
        $paymentData   = $bookingData['payment'];
        $travelersData = $bookingData['travelers'];
        $dateData      = $bookingData['date'];
        $vendorName    = $paymentData['vendor']['name'];
        $isPartialPayment = false;
        $status = 'completed';

        if (in_array($bookingData['status'], ['Partial Paid', 'Pending'])) {
            $isPartialPayment = true;
            $status = $bookingData['status'] === 'Pending' ? 'pending' : 'completed';
        }

        $trip = Trip::where('agency_id', $agency->id)
            ->where('slug', $bookingData['trip']['slug'])
            ->first();

        if (!$trip) {
            return ApiResponse::error([], 'Trip not found', 404);
        }

        $paymentGateway = PaymentGateway::where('name', $vendorName)->first();
        if (!$paymentGateway) {
            return ApiResponse::error([], 'Payment gateway not found', 404);
        }

        DB::beginTransaction();

        try {
            // Create Booking
            $booking = Booking::create([
                'booking_id'          => Booking::where('agency_id', $agency->id)->max('booking_id') + 1,
                'agency_id'           => $agency->id,
                'user_id'             => auth()->user()->id,
                'trip_id'             => $trip->id,
                'slug'                => Str::random(),
                'is_manual_booking'   => true,
                'price_per_traveller' => $travelersData['price_per_traveller'],
                'subtotal'            => (int) $paymentData['total'],
                'discount'            => 0,
                'amount'              => (int) $paymentData['total'],
                'paid_amount'         => (int) $paymentData['total'],
                'starts_at'           => $dateData['start'],
                'ends_at'             => $dateData['end'],
                'booked_date'         => $dateData['booked'],
                'note'                => $bookingData['note'] ?? null,
                'customer_note'       => $bookingData['customer_note'] ?? null,
                'booking_fee'         => (float) $bookingData['booking_fee'],
                'is_payment_settled'  => $isPartialPayment ? 0 : 1,
            ]);

            // Add Travellers
            foreach ($travelersData['list'] as $index => $traveler) {
                $dob = Carbon::createFromFormat(
                    'Y-m-d',
                    "{$traveler['dob']['year']}-{$traveler['dob']['month']}-{$traveler['dob']['day']}"
                );

                $booking->travellers()->create([
                    'honorific'              => $traveler['honorific'],
                    'full_name'              => $traveler['first_name'] . ' ' . $traveler['last_name'],
                    'trip_price_category_id' => $index === 0 && $priceCategory ? $priceCategory->id : null,
                    'email'                  => $index === 0 ? $traveler['email'] : null,
                    'phone'                  => $index === 0 ? $traveler['phone'] : null,
                    'dob'                    => $dob,
                    'nationality'            => $traveler['country'],
                ]);
                $booking->manualBookkeepings()->create([
                    'accountable_type' => TripPriceCategory::class,
                    'accountable_name' => "Traveller",
                    'quantity'         => 1,
                    'base_price'            => $travelersData['price_per_traveller'],
                ]);
            }

            // Handle Room Bookkeeping
            foreach ($request->rooms as $room) {
                if($room['title'] && $room['quantity'] && $room['cost']) {
                    $booking->manualBookkeepings()->create([
                        'accountable_type' => TripRoomSetting::class,
                        'accountable_name' => $room['title'],
                        'quantity'         => $room['quantity'],
                        'base_price'            => $room['cost'],
                    ]);
                }
            }

            // Handle Add-on Bookkeeping
            foreach ($request->add_ons as $addOn) {
                if($addOn['title'] && $addOn['quantity'] && $addOn['cost']) {
                    $booking->manualBookkeepings()->create([
                        'accountable_type' => ExtraServiceItem::class,
                        'accountable_name' => $addOn['title'],
                        'quantity'         => $addOn['quantity'],
                        'base_price'            => $addOn['cost'],
                    ]);
                }
            }

            // Create Payment Record
            Payment::create([
                'payment_gateway_id' => $paymentGateway->id,
                'booking_id'         => $booking->id,
                'status'             => PaymentStatusType::from($status)->value,
                'token'              => null,
                'amount'             => $paymentData['total'],
            ]);

            // Make client user
            $this->makeClientUser($booking);
            
            DB::commit();

            return ApiResponse::success([], 'Booking created successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::error([], $e->getMessage(), 500);
        }
    }

    private function makeClientUser($booking = [])
    {
        try {
            if ($booking) {
                $agency = $booking->agency;
                $traveler = $booking->travellers->first();
                $clientUser = ClientUser::where(['agency_id' => $agency->id, 'email' => $traveler->email])->first();
                if (!$clientUser) {
                    $slug = sha1(Str::beforeLast($traveler->email, '@') . "-$agency->id");
                    $user = ClientUser::create(['agency_id' => $agency->id, 'name' => $traveler->full_name, 'email' => $traveler->email, 'slug' => $slug, 'phone' => $traveler->phone, 'is_active' => false]);
                    $userIntegration = EmailIntegration::select([
                        'integration_type',
                        'sender_name',
                        'sender_email'
                    ])->where('agency_id', $agency->id)->first();
                    if ($userIntegration) {
                        $sender_information['sender_name']    = $userIntegration->sender_name;
                        if ($userIntegration && $userIntegration->integration_type == 'other') {
                            $smtpConfig                           = $agency->smtp;
                            $sender_information['sender_address'] = $userIntegration->sender_email;
                            $encryption = strtolower($smtpConfig->encryption ?? '');
                            $isSsl = $encryption === 'ssl';
                            $port = isset($mail_config['port']) ? intval($mail_config['port']) : ($isSsl ? 465 : 587);

                            $smtpTransport = new EsmtpTransport(
                                $smtpConfig->host,
                                $port,
                                $isSsl
                            );
                            $smtpTransport->setUsername($smtpConfig->username);
                            $smtpTransport->setPassword($smtpConfig->password);
                        } else {
                            $mail_config = config('travel-sass.secondary_smtp_config');
                            $sender_information['sender_address'] = $mail_config['from_address'];
                            $encryption = strtolower($mail_config['encryption'] ?? '');
                            $isSsl = $encryption === 'ssl';
                            $port = isset($mail_config['port']) ? intval($mail_config['port']) : ($isSsl ? 465 : 587);
                            $smtpTransport = new EsmtpTransport(
                                $mail_config['host'],
                                $port,
                                $isSsl
                            );
                            $smtpTransport->setUsername($mail_config['username']);
                            $smtpTransport->setPassword($mail_config['password']);
                        }
                    }
                    $emailService = new AccountEmailTemplateFormattingService();
                    $emailTemplate = $emailService->getTemplate('new-account', (string)$agency->id);
                    // if ($emailTemplate) {
                    $url = route('client.verify.email', $user->slug);
                    $formatedTemplate = $emailService->replaceEmailKeyWords($emailTemplate, $user, $url);

                    $mailer = new Mailer(
                        'dynamic_smtp',
                        app('view'),
                        $smtpTransport,
                        app('events')
                    );
                    $email_header_footer_setting = [
                        'header_image'     => null,
                        'header_text'      => $agency->title,
                        'footer_note'      => null,
                        'redirection_link' => domainToFullURL($agency->custom_domain ?? $agency->sub_domain),
                    ];
                    $globalEmailSequence = null;

                    if ($emailSequenceGlobal = EmailSequenceGlobal::where('agency_id', $agency->id)->with('galleries')->first()) {
                        $globalEmailSequence = new EmailSequenceGlobalResource($emailSequenceGlobal);
                        $globalEmailSequence = $globalEmailSequence->resolve();
                    }
                    $headerImage = $globalEmailSequence ? $globalEmailSequence['image'] : null;
                    $footerNote  = $globalEmailSequence ? $globalEmailSequence['footer_note'] : $agency->title;

                    $email_header_footer_setting = [
                        'header_image'     => $headerImage,
                        'header_text'      => $agency->title,
                        'footer_note'      => $footerNote,
                        'redirection_link' => domainToFullURL($agency->custom_domain ?? $agency->sub_domain),
                    ];
                    $sender_information['to_email'] = $user->email;
                    $sender_information['user_name'] = $userIntegration->sender_name;
                    $sender_information['from_email'] = $userIntegration->sender_email;
                    $mailer->to($user)->send(new AccountCreationNotification($booking->agency, $sender_information, $formatedTemplate, $email_header_footer_setting));
                }
            }
        } catch (\Exception $e) {
            \Log::error('Client User :: ', ['error' => $e]);
            return null;
        }
    }

    public function getFormattedDate($date)
    {
        // dd($date);
        // $a = Carbon::hasFormat($date, 'Y-m-d') ? Carbon::createFromFormat('Y-m-d', $date)->format('Y-m-d H:i:s') : Carbon::createFromFormat('Y-m-d', $date)->format('Y-m-d H:i:s');
        \Log::info($date);
        $d =  Carbon::hasFormat($date, 'Y-m-d') ? Carbon::createFromFormat('Y-m-d', $date)->format('Y-m-d H:i:s') : $date;
        \Log::info($d);
        return $d;
    }
}
