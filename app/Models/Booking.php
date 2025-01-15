<?php

namespace App\Models;

use App\Enums\PaymentStatusType;
use App\Services\Cache\TripCacheService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Routing\Pipeline;

class Booking extends Model
{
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
        'coupon_discount'
    ];

    protected $casts = [
        'starts_at'             => 'datetime',
        'ends_at'               => 'datetime',
        'manually_completed_at' => 'datetime',
        'paid_amount'           => 'float',
        'deposit_amount'        => 'float',
    ];


    public static function filteredBookingList()
    {
        $bookings = (new Booking())->getAllBookings()->where("agency_id", userAgency('id'))->withCount('travellers');
        return app(Pipeline::class)
            ->send($bookings)
            ->through([
                \App\QueryFilters\SearchBooking::class,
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

    public function completedPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->where('status', PaymentStatusType::COMPLETED);
    }

    public function incompletedPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->whereIn('status', [PaymentStatusType::PENDING, PaymentStatusType::CANCELED]);
    }

    public function bookingDate(): HasOne
    {
        return $this->hasOne(BookingDate::class, 'booking_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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
        return 'Pending';
    }

    protected static function booted()
    {
        static::saved(function ($model) {
            TripCacheService::clearCacheByTrip($model->trip);
        });
        static::deleted(function ($model) {
            TripCacheService::clearCacheByTrip($model->trip);
        });
    }

    public function manuallyCompletedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manually_completed_by');
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
}
