<?php

namespace App\Livewire;

use App\Enums\DepositType;
use App\Enums\IntegrationType;
use App\Http\Resources\Coupon\CouponResource;
use App\Models\BookingFee;
use App\Models\Coupon;
use App\Models\CouponUseLog;
use App\Models\GatewayMethodConset;
use App\Models\Trip;
use App\Models\TripDate;
use App\Services\Booking\BookingService;
use App\Services\UserPaymentGatewayCredential\UserPaymentGatewayCredentialService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;
use App\Traits\Checkout\CheckoutTraits;
use DateTime;
use Illuminate\Auth\Access\Gate;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Session;

class TripSummary extends Component
{
    use CheckoutTraits;

    public $type = 'desktop';
    public $trip = [];
    public $params = [];
    public $tripDates = [];
    public array $categoryId = [];
    public $priceCategories = [];
    public $dateWithPrice = [];
    public $maxPax = 0;
    public array $travellerDetail = [];
    public array $initialPriceForReference = [];
    public array $initialServicesForReference = [];
    public int $travellerSubtotal = 0;
    public int $bookingFeePrice = 0;
    public int $travellerDiscount = 0;
    public $extraServices = [];
    public array $tripRoomsSummary = [];
    public int $tripRoomPriceTotal = 0;
    public int $extraServiceSubtotal = 0;
    public int $coupon_count = 0;
    public $currency = '';
    public $oldData = [];
    public $bookingFee = [];
    public $partialPayment = false;
    public $depositAmount = 0;
    public $paymentOption = 'full';
    public $depositType;
    public $depositValue;
    public $isMaxPaxReached = false;
    public $couponCode = '';
    public $selectedCoupon = null;
    public $couponDiscount = 0;
    public $couponAlertMessage = null;
    public $tripPackageName = '';
    // Full payment Discount
    public $fullPaymentDiscountValue = 0;
    public $fullPaymentDiscountPercent = 0;
    public $fullPaymentDiscountApplied = false;
    public $trip_package_id = null;
    public $paymentGateway = null;
    public int $nomadTraveller = 0;
    public bool $initialized = false;
    public bool $displayToast = false;

    // Insurance related properties
    public $selectedInsurancePlan = null;
    public $insuranceTotal = 0;
    public $insurancePricePerTraveler = 0;
    public $selectedInsurancePlanName = '';

    // Store last insurance plan ID for restoration
    public $lastInsurancePlanId = null;

    public function mount(
        Trip $trip,
        $params,
        Collection $tripDates,
        Collection $categories,
        TripDate $date,
        $extraServices,
        string $type,
        $currency,
        $oldData,
        $bookingFee,
        $tripRooms,
        $coupon_count,
    ): void {
        $this->trip          = $trip;
        $this->params          = $params;
        $this->tripDates     = $tripDates;
        $this->dateWithPrice = $date;
        $categories->each(fn($category) => $this->travellerDetail[$category->id] = $category->counter);
        $this->priceCategories = $categories;
        $this->extraServices   = $extraServices;
        $this->type            = $type;
        $this->coupon_count    = $coupon_count;
        $formattedStartDate    = isset($params['on']) ? $params['on'] : DateTime::createFromFormat('d M, Y (D)', $this->tripDates['start'])->format('Y-m-d');
        if ($trip->type == "single day" && isset($params['time'])) {
            $formattedStartDate = "$formattedStartDate " . $params['time'] . ":00";
        } else {
            $formattedStartDate = "$formattedStartDate 00:00:00";
        }
        $bookingsCount         = BookingService::getAvailableBookingCount(
            $trip->id,
            $this->dateWithPrice->id,
            $formattedStartDate
        );
        $this->maxPax          = $this->dateWithPrice->total_pax ? $this->dateWithPrice->total_pax - $bookingsCount : null;
        $this->currency        = $currency;
        $this->bookingFee      = $bookingFee;
        $this->generateInitialPrice();


        if ($oldData && $oldData['category']) {
            foreach ($oldData['category'] as $index => $category) {
                if ($index == 0) {
                    if ($category['quantity'] > 1) {
                        for ($i = 1; $i < $category['quantity']; $i++) {
                            $this->updateTravelerCount($category['category']);
                        }
                    } else {
                        $this->updateTravelerCount($categories[0]['id'], 'update');
                    }
                } else {
                    for ($i = 0; $i < $category['quantity']; $i++) {
                        $this->updateTravelerCount($category['category']);
                    }
                }
            }
        } else {
            $this->updateTravelerCount($categories[0]['id'], 'update');
        }
        if ($oldData && isset($oldData['extra'])) {
            foreach ($oldData['extra'] as $extraservice) {
                foreach ($this->extraServices as $key => $service) {
                    foreach ($service->extra_service_items as $service_item) {
                        if ($extraservice['extra'] == $service_item->slug) {
                            $this->updateExtraServicePrice($service_item->toArray(), $extraservice['quantity']);
                        }
                    }
                }
            }
        }
        if (isset($oldData["trip_rooms"])) {
            $this->updateTripRoomPrice($tripRooms->toArray());
        }

        // Handle insurance data from old form data
        if (isset($oldData["travel_insurance_plan_id"])) {
            $this->selectedInsurancePlan = $oldData["travel_insurance_plan_id"];
            if (isset($oldData["insurance_total"])) {
                $this->insuranceTotal = $oldData["insurance_total"];
            }
            if (isset($oldData["insurance_price_per_traveler"])) {
                $this->insurancePricePerTraveler = $oldData["insurance_price_per_traveler"];
            }
        }

        if (request()->has('discount')) {
            $this->couponCode = request()->discount;
            $this->applyDiscountCoupon();
        }

        if (!$this->paymentGateway) {
            $this->updateDefaultPaymentGatewayConsent();
        }
    }

    #[On('initialized-successfully')]
    public function initializedSuccessfully()
    {
        $this->initialized = true;
    }

    public function updateDefaultPaymentGatewayConsent()
    {
        $defaultPaymentGateway = GatewayMethodConset::with('paymentGateway')->where('agency_id', agency('id'))->where('is_default', 1)->first();
        if ($defaultPaymentGateway) {
            $defaultPaymentGatewayType = $defaultPaymentGateway->paymentGateway->type;
            $this->paymentGateway = $defaultPaymentGatewayType->name;
            if ($defaultPaymentGatewayType->name !== 'BOOK_NOW_AND_PAY_LATER') {
                $this->dispatch('update-full-payment-discount', 'full');
            }
        }
    }

    #[On('update-payment-gateway')]
    public function updatePaymentGateway($type)
    {
        $this->paymentGateway = $type;
    }

    #[On('update-traveller-count')] public function updateTravelerCount(int $id, string $type = 'add'): void
    {
        if (!$this->paymentGateway) {
            $this->updateDefaultPaymentGatewayConsent();
        }
        $this->dispatch('update-deposit-amount');
        $this->dispatch('update-full-payment-discount', 'full', $this->paymentGateway ?? null, true);

        if ($type === 'update') {
            if (isset($this->params["group_size"])) {
                $this->calculateGroupDiscount($id, $this->params["group_size"]);
            } else {
                $this->calculateGroupDiscount($id);
            }
            $this->generateSubtotalAndDiscount();
            // Dispatch subtotal update for insurance calculations
            $this->updateSubtotalForInsurance();
            return;
        }
        if ($type === 'add') {
            $this->travellerDetail[$id] += 1;
            if (isset($this->params["group_size"])) {
                $this->calculateGroupDiscount($id, $this->params["group_size"]);
            } else {
                $this->calculateGroupDiscount($id);
            }
            $this->generateSubtotalAndDiscount();
            $this->applyDiscountCoupon();
            // Dispatch event when traveller count is updated in trip summary
            $this->dispatch('traveller-count-updated-in-summary', $id, $this->travellerDetail[$id]);
            // Dispatch subtotal update for insurance calculations
            $this->updateSubtotalForInsurance();
            return;
        }
        if ($this->travellerDetail[$id] > 0) {
            $this->travellerDetail[$id] -= 1;
            if (isset($this->params["group_size"])) {
                $this->calculateGroupDiscount($id, $this->params["group_size"]);
            } else {
                $this->calculateGroupDiscount($id);
            }
            $this->generateSubtotalAndDiscount();
            $this->applyDiscountCoupon();
            // Dispatch event when traveller count is updated in trip summary
            $this->dispatch('traveller-count-updated-in-summary', $id, $this->travellerDetail[$id]);
            // Dispatch subtotal update for insurance calculations
            $this->updateSubtotalForInsurance();
        }
    }

    #[On('update-extra-service')] public function updateExtraServicePrice(array $service_item, int $quantity): void
    {
        if (count($this->initialServicesForReference) < 1) {
            $this->generateServicePrice();
        }
        $this->extraServiceSubtotal = 0;
        foreach ($this->initialServicesForReference as $index => $service_reference) {
            if ($service_reference['id'] == $service_item['extra_service_id']) {
                $service_reference['service_title']               = $service_item['title'];
                $service_reference['price']                       = $service_item['price'];
                $service_reference['quantity']                    = $quantity;
                $service_reference['service_id']                  = $service_item['extra_service_id'];
                $service_reference['service_item_slug']           = $service_item['slug'];
                $service_reference['initialServicesForReference'] = intval($service_reference['price']) * intval($service_reference['quantity']);
                $this->initialServicesForReference[$index]        = $service_reference;
                $this->extraServiceSubtotal                       += intval($service_reference['price']) * intval($service_reference['quantity']);
            } else {
                $this->extraServiceSubtotal += intval($service_reference['price']) * intval($service_reference['quantity']);
            }
        }
        $this->dispatch('update-deposit-amount');
        $this->dispatch('update-full-payment-discount', 'full', $this->paymentGateway ?? null, true);
        $this->applyDiscountCoupon();
        // Dispatch subtotal update for insurance calculations
        $this->updateSubtotalForInsurance();

        // Dispatch payingAmount event to re-enable the "Book Now" button after calculations
        $total = $this->actualSubTotal() - $this->fullPaymentDiscountValue - $this->couponDiscount + $this->travellerBookingFee();
        if ($this->partialPayment) {
            $this->dispatch('payingAmount', $this->depositAmount());
        } else {
            $this->dispatch('payingAmount', $total);
        }
    }

    #[On('update-total-rooms')] public function updateTripRoomPrice(array $trip_rooms, int $nomadTraveller = 0): void
    {
        $this->tripRoomsSummary   = [];
        $this->tripRoomPriceTotal = 0;
        $this->nomadTraveller = $nomadTraveller;
        foreach ($trip_rooms as $trip_room) {
            if ($trip_room['quantity'] > 0) {
                $room["room_type"]                = $trip_room['global_room_setting']['room_type'];
                $room["global_room_setting_slug"] = $trip_room['global_room_setting']['slug'];
                $room["price"]                    = $trip_room['price'];
                $room["quantity"]                 = $trip_room['quantity'];
                $room["travellers_count"]         = $trip_room['travellers_count'];
                $this->tripRoomsSummary[]         = $room;
                $this->tripRoomPriceTotal         += intval($trip_room['price']) * $trip_room['quantity'];
            }
        }
        $this->dispatch('update-deposit-amount');
        $this->dispatch('update-full-payment-discount', 'full', null, true);
        $this->applyDiscountCoupon();
        // Dispatch subtotal update for insurance calculations
        $this->updateSubtotalForInsurance();
    }

    #[Computed] public function totalTraveller(): int
    {
        $total = 0;
        foreach ($this->travellerDetail as $count) {
            $total += $count;
        }
        if ($this->maxPax) {
            if ($total == $this->maxPax) {
                // add condition for toast
                $this->isMaxPaxReached = true;
                $this->dispatch('maxPaxReached');
                $this->dispatch('update-is-allowed', false, 'add');
                $this->dispatch('update-is-allowed', true, 'sub');
                $this->dispatch('update-limit-status', true);
            } else {
                $this->isMaxPaxReached = false;
                if ($total < $this->maxPax) {
                    $this->dispatch('update-is-allowed', true, 'add');
                    $this->dispatch('update-is-allowed', true, 'sub');
                    $this->dispatch('update-limit-status', false);
                }
            }
        } else {
            $this->dispatch('update-is-allowed', true, 'add');
            $this->dispatch('update-is-allowed', true, 'sub');
            $this->dispatch('update-limit-status', false);
        }
        $this->dispatch('update-is-disabled', 'add', false);
        $this->dispatch('update-is-disabled', 'sub', false);
        return $total;
    }

    #[Computed]
    public function travellerTotalPrice(): int
    {
        return $this->travellerSubtotal - $this->travellerDiscount + $this->extraServiceSubtotal + $this->tripRoomPriceTotal;
    }

    #[Computed]
    public function travellerSubTotalPrice(): int
    {
        return $this->travellerSubtotal - $this->travellerDiscount;
    }

    #[Computed]
    public function travellerBookingFee(): int
    {
        $this->bookingFeePrice = 0;
        if (!$this->bookingFee || ($this->bookingFee && $this->bookingFee->show_booking_fee == false)) {
            return 0;
        }
        return ($this->travellerSubtotal - $this->travellerDiscount + $this->extraServiceSubtotal + $this->tripRoomPriceTotal + $this->insuranceTotal) * $this->bookingFee->booking_fee_percentage / 100;
    }

    #[Computed] public function travellerTotalGrandPrice(): int
    {
        if ($this->partialPayment) {
            $this->fullPaymentDiscountValue = 0;
        }
        $total = $this->actualSubTotal() - $this->fullPaymentDiscountValue - $this->couponDiscount + $this->travellerBookingFee();

        if ($this->partialPayment) {
            $this->dispatch('payingAmount', $this->depositAmount());
        } else {
            $this->dispatch('payingAmount', $total);
        }



        return $total;
    }

    public function generateInitialPrice(): void
    {
        $tempPrice = [];
        $datePrices = $this->dateWithPrice->prices;
        //        if multi package
        if (isset($this->params['pkg'])) {
            $tripPackage = $this->trip->packages->where('slug', $this->params['pkg'])->first();
            if ($tripPackage) {
                $datePrices = $datePrices->where('trip_package_id', $tripPackage->id);
                $this->dateWithPrice->prices = $datePrices;
                $this->trip->prices = $this->trip->prices->where('trip_package_id', $tripPackage->id);
                $this->trip_package_id = $tripPackage->id;
                $this->tripPackageName = $tripPackage->name;
            }
        }

        if ($datePrices->count() > 0) {
            foreach ($datePrices as $price) {
                $tempPrice[] = [
                    'category_id'   => $price->trip_price_category_id,
                    'selling_price' => $price->selling_price,
                    'crossed_price' => $price->crossed_price
                ];
            }
            foreach ($tempPrice as $temp) {
                foreach ($this->priceCategories as $category) {
                    if ($category->id === $temp['category_id']) {
                        $discount_condition_check         = $temp['selling_price'] < $temp['crossed_price'] && $temp['crossed_price'] !== 0;
                        $this->initialPriceForReference[] = [
                            'label'                 => $category->localized ?? $category->label,
                            'category'              => $category->id,
                            'initial_selling_price' => $temp["crossed_price"] ?? $temp['selling_price'],
                            'selling_price'         => $temp['selling_price'],
                            'crossed_price'         => $temp['crossed_price'],
                            'discount_amount'       => $discount_condition_check ? $temp['crossed_price'] - $temp['selling_price'] : 0,
                            'discount_percentage'   => $discount_condition_check ? roundOff((($temp['crossed_price'] - $temp['selling_price']) / $temp['crossed_price']) * 100) : null,
                        ];
                    }
                }
            }
            return;
        }

        //        if there is no price for the date
        foreach ($this->trip->prices as $price) {
            $tempPrice[] = [
                'category_id'   => $price->trip_price_category_id,
                'selling_price' => $price->selling_price,
                'crossed_price' => $price->crossed_price
            ];
        }
        foreach ($tempPrice as $temp) {
            foreach ($this->priceCategories as $category) {
                if ($category->id === $temp['category_id']) {
                    $discount_condition_check         = $temp['selling_price'] < $temp['crossed_price'] && $temp['crossed_price'] !== 0;
                    $this->initialPriceForReference[] = [
                        'label'                 => $category->localized ?? $category->label,
                        'category'              => $category->id,
                        'initial_selling_price' => $temp['selling_price'],
                        'selling_price'         => $temp['selling_price'],
                        'crossed_price'         => $temp['crossed_price'],
                        'discount_amount'       => $discount_condition_check ? $temp['crossed_price'] - $temp['selling_price'] : 0,
                        'discount_percentage'   => $discount_condition_check ? ceil((($temp['crossed_price'] - $temp['selling_price']) / $temp['crossed_price']) * 100) : null,
                    ];
                }
            }
        }
    }

    public function generateServicePrice()
    {
        foreach ($this->extraServices as $service) {
            $item                                = $service->extra_service_items->first();
            $this->initialServicesForReference[] = [
                'id'                => $service->id,
                'title'             => $service->title,
                'service_title'     => $item->title,
                'price'             => $item->price,
                'quantity'          => 0,
                'service_item_slug' => $item->slug
            ];
        }
        foreach ($this->initialServicesForReference as $service) {
            $this->extraServiceSubtotal += intval($service['price']) * intval($service['quantity']);
        }
    }

    public function render(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        if ($this->isMaxPaxReached) {
            $this->dispatch('max-pax-reached');  // Dispatch event if condition met
        }
        return view('livewire.trip-summary');
    }

    #[On('update-deposit-amount')]
    public function updateTotalPayment($type = null)
    {
        $this->togglePaymentOption($type);
        $this->setDepositData();

        if ($this->depositType === DepositType::FIXED_AMOUNT->value) {
            $this->depositAmount = $this->totalTraveller * $this->depositValue;
        } else {
            $this->depositAmount = ($this->depositValue / 100) * $this->travellerTotalGrandPrice;
        }

        $this->dispatch('update-deposit', $this->depositAmount);
    }

    #[Computed] public function depositAmount()
    {
        return $this->depositAmount;
    }

    #[On('update-full-payment-discount')]
    public function updateFullPaymentDiscount($paymentOption = 'full', $paymentMethod = null, $nextUpdate = false)
    {
        $agency = agency();
        $agencyUsages = agencyUsages($agency->id);
        $depositPayment = data_get($agencyUsages, 'deposit_payment');
        $discountOnFullValue = $agency->discount_on_full_payment_value;
        // get the discount on subtotal price
        $discount = ceil($this->actualSubTotal() * ($discountOnFullValue / 100));
        if (!$agency->discount_on_full_payment || !$depositPayment) {
            return;
        }

        // checking all the possible values for book now and pay later
        if (in_array($paymentMethod, ['book_now_and_pay_later', 'BOOK_NOW_AND_PAY_LATER']) || in_array($this->paymentGateway, ['book_now_and_pay_later', 'BOOK_NOW_AND_PAY_LATER'])) {
            if ($this->fullPaymentDiscountApplied) {
                $this->fullPaymentDiscountApplied = false;
                $this->fullPaymentDiscountValue = 0;
                $this->fullPaymentDiscountPercent = 0;
            }
            return;
        }

        if ($paymentOption === 'partial') {
            if ($this->fullPaymentDiscountApplied) {
                $this->fullPaymentDiscountApplied = false;
            }
        }
        if ($paymentOption === 'full' && !$this->partialPayment) {
            if ($this->fullPaymentDiscountApplied) {
                if ($this->fullPaymentDiscountValue !== $discount && $nextUpdate) {
                    $this->fullPaymentDiscountValue = $discount;
                    $this->fullPaymentDiscountPercent = $discountOnFullValue;
                    $this->fullPaymentDiscountApplied = true;
                    $this->dispatch('update-discount-on-full-payment', $this->fullPaymentDiscountValue);
                }
                return;
            }
            $this->fullPaymentDiscountValue = $discount;
            $this->fullPaymentDiscountPercent = $discountOnFullValue;
            $this->fullPaymentDiscountApplied = true;
            $this->dispatch('update-discount-on-full-payment', $this->fullPaymentDiscountValue);
        }
    }

    public function togglePaymentOption()
    {
        $type = Session::get('paymentOption');
        if ($type == 'partial') {
            $this->partialPayment = true;
        } else {
            $this->partialPayment = false;
        }
    }

    public function setDepositData()
    {
        if ($this->trip->deposit_value) {
            $this->depositType  = $this->trip->deposit_type;
            $this->depositValue = $this->trip->deposit_value;
        } else {
            $this->depositType  = agency()->deposit_type;
            $this->depositValue = agency()->deposit_value;
        }

        if ($this->depositType === DepositType::FIXED_AMOUNT->value) {
            $this->depositAmount = $this->depositValue;
        } elseif ($this->depositType === DepositType::PERCENTAGE->value) {
            $this->depositAmount = ($this->depositValue / 100) * $this->trip->selling_price;
        }
    }

    public $leadEmail;
    #[On('set-lead-email')]
    public function setLeadEmail($email)
    {
        $this->leadEmail = $email;
    }
    /**
     * Discount Coupon code
     */
    public function applyDiscountCoupon()
    {
        $this->dispatch('coupon-applying');
        try {
            if (empty($this->couponCode)) {
                return;
            }

            $this->couponCode = strtoupper($this->couponCode);
            $coupon = Coupon::query()
                ->where('agency_id', agency('id'))
                ->where('code', $this->couponCode)->firstOrFail();
            $value = $coupon->getDiscountValue($this->trip);

            if (isset($coupon->one_time_use) and $coupon->one_time_use) {
                $couponUseLog = CouponUseLog::where('coupon_id', $coupon->id)
                    ->where('traveller_email', $this->leadEmail)->where('is_used', true)
                    ->first();

                if ($couponUseLog) {
                    $this->couponAlertMessage = "The coupon code has already been used by this user.";
                    return;
                }
            }

            //           // Check if the coupon value exceeds the actual subtotal and show an alert if so
            if ($value > $this->travellerTotalPrice()) {
                $this->couponAlertMessage = "The coupon code is only applicable for amount more than $this->currency$value";
                $this->couponDiscount = 0;
                return;
            }

            if (isset($coupon->min_amount) and !blank($coupon->min_amount) and ($this->travellerTotalPrice() < $coupon->min_amount)) {
                $this->couponAlertMessage = "The coupon code is only applicable for amount more than $this->currency$coupon->min_amount";
                $this->couponDiscount = 0;
            } else {
                if ($value) {
                    $this->selectedCoupon = json_encode(new CouponResource($coupon));
                    $totalPrice = $this->actualSubTotal();

                    if ($coupon->value_type === 'percentage') {
                        $discount = $totalPrice * ($value / 100);
                    } elseif ($coupon->value_type === 'fixed') {
                        $discount = $value;
                    } else {
                        $discount = 0;
                    }
                    // Set the coupon discount
                    $this->couponDiscount = ceil($discount);
                    $this->couponAlertMessage = null;

                    // Now dispatch the event after recalculation
                    $this->dispatch('coupon-applied', [
                        'coupon_code' => $this->couponCode,
                        'coupon_discount' => $this->couponDiscount
                    ]);
                } else {
                    $this->couponAlertMessage = 'The coupon code is invalid.';
                }
            }
        } catch (ModelNotFoundException $e) {
            $this->couponAlertMessage = 'The coupon code is invalid.';
        }
    }

    public function removeCoupon()
    {
        $this->selectedCoupon = null;
        $this->couponDiscount = 0;
        $this->couponCode = '';
        $this->couponAlertMessage = null;
        $this->generateSubtotalAndDiscount();
        $this->dispatch('coupon-removed');
    }

    /**
     * Handle insurance plan selection
     */
    #[On('insurance-plan-selected')]
    public function handleInsurancePlanSelected($planId, $insuranceTotal, $insurancePricePerTraveler, $planName = '')
    {
        $this->selectedInsurancePlan = $planId;
        $this->insuranceTotal = $insuranceTotal;
        $this->insurancePricePerTraveler = $insurancePricePerTraveler;
        $this->selectedInsurancePlanName = $planName;

        // Store last insurance plan ID for restoration
        $this->lastInsurancePlanId = $planId;

        // Dispatch event to update deposit and payment calculations
        $this->dispatch('update-deposit-amount');
        $this->dispatch('update-full-payment-discount', 'full', $this->paymentGateway ?? null, true);
    }

    /**
     * Clear insurance selection when user selects "No"
     */
    #[On('clear-insurance-selection')]
    public function clearInsuranceSelection()
    {
        // Clear current selection
        $this->selectedInsurancePlan = null;
        $this->insuranceTotal = 0;
        $this->insurancePricePerTraveler = 0;
        $this->selectedInsurancePlanName = '';

        // Dispatch event to update deposit and payment calculations
        $this->dispatch('update-deposit-amount');
        $this->dispatch('update-full-payment-discount', 'full', $this->paymentGateway ?? null, true);
    }

    /**
     * Restore insurance selection when user selects "Yes" again
     */
    #[On('restore-insurance-selection')]
    public function restoreInsuranceSelection()
    {
        // Only restore if there was a previous selection
        if ($this->lastInsurancePlanId) {
            // Dispatch event to trigger click on the last selected plan
            $this->dispatch('trigger-insurance-plan-click', $this->lastInsurancePlanId);
        }
    }

    /**
     * Update subtotal for insurance calculations
     */
    public function updateSubtotalForInsurance()
    {
        $subtotal = $this->actualSubTotal();
        $insuranceTotal = $this->insuranceTotal;
        $subtotalWithOutInsurance = $subtotal - $insuranceTotal;
        $this->dispatch('update-subtotal-for-insurance', $subtotalWithOutInsurance);
    }

    /**
     * Actual subtotal: get the total price of traveller, extra service, trip room and booking fee
     */
    #[Computed]
    public function actualSubTotal($showInFrontend = false)
    {
        $subTotal = $this->travellerSubtotal + $this->extraServiceSubtotal + $this->tripRoomPriceTotal - $this->travellerDiscount;

        // Add insurance total if selected
        if ($this->selectedInsurancePlan && $this->insuranceTotal > 0) {
            $subTotal += $this->insuranceTotal;
        }

        if ($showInFrontend) {
            return $subTotal + $this->travellerBookingFee();
        }
        return $subTotal;
    }

    // Show the toast when the add button is disabled
    #[On('check-max-pax-reached')]
    public function checkMaxPaxReached($hasReached = false)
    {
        $this->displayToast = $hasReached;
    }
}
