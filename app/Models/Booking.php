<?php

namespace App\Models;

use App\Enums\PaymentStatusType;
use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Routing\Pipeline;

class Booking extends Model
{
    use Cacheable;

    protected $fillable = [
        'user_id',
        'agency_id',
        'booking_id',
        'trip_id',
        'session_id',
        'slug',
        'subtotal',
        'discount',
        'amount',
        'paid_amount',
        'starts_at',
        'ends_at',
        'is_payment_settled',
        'note',
        'booking_fee',
        'deposit_amount',
        'manually_completed',
        'manually_completed_by',
        'manually_completed_at',
        'coupon_discount',
        'customer_note',
        'group_size',
        'package_name',
        'discount_on_full_payment',
        'is_manual_booking',
        'price_per_traveller',
        'booked_date',
        'traveler_size',
        'need_insurance'
    ];

    protected $casts = [
        'starts_at'             => 'datetime',
        'ends_at'               => 'datetime',
        'manually_completed_at' => 'datetime',
        'paid_amount'           => 'float',
        'deposit_amount'        => 'float',
    ];


    public static function filteredBookingList($agencyId)
    {
        $bookings = (new Booking())->getAllBookings()->where("agency_id", $agencyId)->withCount('travellers');
        return app(Pipeline::class)
            ->send($bookings)
            ->through([
                \App\QueryFilters\SearchBooking::class,
                \App\QueryFilters\StatusFilter::class,
                \App\QueryFilters\SortBy::class,
            ])
            ->thenReturn()->paginate(request()->input('perpage', 10));
    }

    public function getAllBookings()
    {
        return Booking::with([
            'completedPayment',
            'leadTraveller',
            'bookkeepings',
            'trip',
            'incompletedPayment'
        ]);
    }

    public function processingPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany()->where('status', PaymentStatusType::PROCESSING);
    }
    public function completedPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->where('status', PaymentStatusType::COMPLETED)->latestOfMany();
    }

    public function incompletedPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->whereIn('status', [PaymentStatusType::PENDING, PaymentStatusType::CANCELED, PaymentStatusType::STARTED, PaymentStatusType::PROCESSING])->latestOfMany();
    }

    public function bookingDate(): HasOne
    {
        return $this->hasOne(BookingDate::class, 'booking_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function travellers(): HasMany
    {
        return $this->hasMany(BookingTraveller::class);
    }

    public function leadTraveller(): HasOne
    {
        return $this->hasOne(BookingTraveller::class)->whereNotNull('email');
    }

    public function bookkeepings(): HasMany
    {
        return $this->hasMany(Bookkeeping::class);
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function getStatusAttribute(): string
    {
        if ($this->completedPayment) {
            return $this->is_payment_settled ? ucfirst($this->completedPayment->status->value) : "Partial Paid";
        }
        if ($this->processingPayment) {
            return 'Processing';
        }
        return 'Pending';
    }

    public function manuallyCompletedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manually_completed_by');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function manualBookkeepings(): HasMany
    {
        return $this->hasMany(ManualBookkeeping::class);
    }

    public function bookingInsurance()
    {
        return $this->hasOne(BookingInsurance::class, 'booking_id', 'id');
    }
}
