@extends('layouts.checkout-master', ['class' => 'trip-checkout-page'])
@section('title')
    Checkout
@endsection
@push('styles')
    @vite('resources/js/editor.js')
    <style>
        .page-loader {
            width: 50px;
            aspect-ratio: 1;
            display: grid;
            color: #fff;
            background: radial-gradient(farthest-side, currentColor calc(100% - 6px), #0000 calc(100% - 5px) 0);
            -webkit-mask: radial-gradient(farthest-side, #0000 calc(100% - 13px), #000 calc(100% - 12px));
            border-radius: 50%;
            animation: l19 2s infinite linear;
        }

        .page-loader::before,
        .page-loader::after {
            content: "";
            grid-area: 1/1;
            background:
                linear-gradient(currentColor 0 0) center,
                linear-gradient(currentColor 0 0) center;
            background-size: 100% 10px, 10px 100%;
            background-repeat: no-repeat;
        }

        .page-loader::after {
            transform: rotate(45deg);
        }

        @keyframes l19 {
            100% {
                transform: rotate(1turn)
            }
        }
    </style>
@endpush
@section('content')
    @php
        $path = public_path('js/nationalities.json');
        $_nationalities = json_decode(\File::get($path), true);
        $order = 1;

        $agency = agency();
        $agencyUsages = agencyUsages($agency->id);
        $accommodation = data_get($agencyUsages, 'accommodation');
        $depositPayment = data_get($agencyUsages, 'deposit_payment');
    @endphp

    <div class="bg-base-20 min-h-full">
        @livewire('checkout-header')
        <div class="container-1200 pb-16 mx-auto mt-8" id="checkout-container">
            <h2 class="text-tc_4xl">{{ $translations['Confirm & Pay'] }}</h2>
            <div class="flex flex-col-reverse lg:flex-row gap-8 mt-6">
                <div class="flex-1 space-y-8">
                    <div
                        class="bg-[rgb(var(--white-color))] shadow-6 rounded-2xl p-6 border border-[rgb(var(--base-color-30))] ">
                        <h3 class="text-tc_xl inline-flex items-center gap-4">
                            <span
                                class="bg-[rgb(var(--primary-color-100))] text-tc_sm align-middle text-[rgb(var(--white-color))] flex items-center justify-center w-10 h-10 rounded-full">
                                {{ $order++ }}
                            </span>
                            {{ $translations['Travellers'] }}
                            <span class="text-alert-red hidden error-element text-[14px] font-normal  items-start my-2 scroll-mt-12" id="traveller-count-error">
                                    <span
                                        class="error-message-label">{{ $translations['Please select at least 1 traveller.'] }}</span>
                                </span>
                        </h3>
                        <div class="border-b border-[rgb(var(--base-color-30))] my-4"></div>
                        <div
                            class="[&>*:not(:first-child)]:border-t md:[&>*:not(:first-child)]:border-0 border-[rgb(var(--base-color-30))] [&>*:not(:first-child)]:pt-4 [&>*:not(:first-child)]:mt-4 lg:[&>*:not(:first-child)]:pt-0 lg:[&>*:not(:first-child)]:mt-6">
                            @foreach ($priceCategories as $index => $category)
                                <livewire:traveller-count :prices="$date->prices" :category="$category" :trip-prices="$trip->prices"
                                    :currency="$currency" :show-category="count($priceCategories) > 1" :is-first-category="$loop->first" :loopIndex="$index"
                                    :oldData="old()" :showGroupDiscount="(bool) !isset($params['group_size']) || !$loop->first" />
                            @endforeach
                        </div>
                    </div>
                    @if (count($tripRooms) > 0 && $trip->type != 'single day' && $accommodation)
                        <div
                            class="bg-[rgb(var(--white-color))] shadow-6 rounded-2xl p-6 border border-[rgb(var(--base-color-30))]">
                            <h3 class="text-tc_xl inline-flex items-center gap-4">
                                <span
                                    class="bg-[rgb(var(--primary-color-100))] text-[rgb(var(--white-color))] flex items-center justify-center w-10 h-10 rounded-full">
                                    {{ $order++ }}
                                </span>
                                {{ $translations['Accommodation'] }}
                            </h3>

                            <livewire:accommodation :trip-rooms="$tripRooms" :oldData="old()" :currency="$currency" />
                        </div>
                    @endif

                    @if (count($extraServices) > 0)
                        <div
                            class="bg-[rgb(var(--white-color))] shadow-6 rounded-2xl p-6 border border-[rgb(var(--base-color-30))]">
                            <h3 class="text-tc_xl inline-flex items-center gap-4">
                                <span
                                    class="bg-[rgb(var(--primary-color-100))] text-[rgb(var(--white-color))] flex items-center justify-center w-10 h-10 rounded-full">
                                    {{ $order++ }}
                                </span>
                                {{ $translations['Add-ons'] }}
                            </h3>

                            <div class="border-b border-[rgb(var(--base-color-30))] my-4"></div>
                            <livewire:extra-service :extra-services="$extraServices" :oldData="old()" :currency="$currency" />
                        </div>
                    @endif

                    <div
                        class="bg-[rgb(var(--white-color))] shadow-6 rounded-2xl p-6 border border-[rgb(var(--base-color-30))]">
                        <h3 class="text-tc_xl inline-flex items-center gap-4">
                            <span
                                class="bg-[rgb(var(--primary-color-100))] text-[rgb(var(--white-color))] flex items-center justify-center w-10 h-10 rounded-full">
                                {{ $order++ }}
                            </span>
                            {{ $translations['Add Traveller Details'] }}
                        </h3>
                        <div class="border-b border-[rgb(var(--base-color-30))] my-4"></div>
                        @if($travellerFormElements['custom_checkout_enabled'])
                            <livewire:dynamic-traveller-detail :formData="$travellerFormElements" :nationalities="$nationalities" :primary_category="$priceCategories->first()->label" :errors="$errors->any() ? $errors->all() : null"
                                :oldData="old()" />
                        @else
                            <livewire:traveller-detail :primary_category="$priceCategories->first()->label" :_nationalities="$_nationalities" :errors="$errors->any() ? $errors->all() : null"
                                :oldData="old()" />
                        @endif
                    </div>
                    @if(\Agent::isMobile())
                    <div
                        class="block lg:hidden bg-[rgb(var(--white-color))] shadow-6 p-6 border border-[rgb(var(--base-color-30))] rounded-2xl">
                        <livewire:trip-summary :trip="$trip" :params="$params" :trip-dates="$tripDates" :categories="$priceCategories"
                            :date="$date" :extra-services="$extraServices" type="mobile" :currency="$currency" :oldData="old()"
                            :bookingFee="$bookingFee" :trip-rooms="$tripRooms" :coupon_count="$coupon_count" />
                    </div>
                    @endif
                    {{-- Special Requests/Comments from customer --}}
                    <div
                        class="bg-[rgb(var(--white-color))] shadow-6 rounded-2xl p-6 border border-[rgb(var(--base-color-30))]">
                        <h3 class="text-tc_xl inline-flex items-center gap-4">
                            <span
                                class="bg-[rgb(var(--primary-color-100))] text-[rgb(var(--white-color))] flex items-center justify-center w-10 h-10 rounded-full">
                                {{ $order++ }}
                            </span>
                            {{ $translations['Special Requests/Comments'] }}
                        </h3>
                        <div class="border-b border-[rgb(var(--base-color-30))] my-4"></div>

                        <textarea rows="2" class="mt-1.5 w-full border border-base-30 min-h-[180px] text-sm rounded shadow-1 py-2.5 px-4"
                            placeholder="{{ $translations['Enter your notes here'] }}..." name="customerNote" form="checkout-form"></textarea>
                    </div>

                    <div
                        class="bg-[rgb(var(--white-color))] shadow-6 rounded-2xl p-6 border border-[rgb(var(--base-color-30))]">
                        <h3 class="text-tc_xl inline-flex items-center gap-4">
                            <span
                                class="bg-[rgb(var(--primary-color-100))] text-[rgb(var(--white-color))] flex items-center justify-center w-10 h-10 rounded-full">
                                {{ $order++ }}
                            </span>
                            {{ $translations['Add Payment Details'] }}
                        </h3>
                        <div class="border-b border-[rgb(var(--base-color-30))] my-4"></div>
                        <div
                            class="text-alert-green bg-alert-green/5 text-tc_sm flex py-4 px-6 gap-4 border border-alert-green rounded-lg">
                            <span class="">
                                <svg width="24" height="25" viewBox="0 0 24 25" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M6 8.91577C6 7.32447 6.63214 5.79835 7.75736 4.67313C8.88258 3.54791 10.4087 2.91577 12 2.91577C13.5913 2.91577 15.1174 3.54791 16.2426 4.67313C17.3679 5.79835 18 7.32447 18 8.91577H19C19.5304 8.91577 20.0391 9.12648 20.4142 9.50156C20.7893 9.87663 21 10.3853 21 10.9158V20.9158C21 21.4462 20.7893 21.9549 20.4142 22.33C20.0391 22.7051 19.5304 22.9158 19 22.9158H5C4.46957 22.9158 3.96086 22.7051 3.58579 22.33C3.21071 21.9549 3 21.4462 3 20.9158V10.9158C3 10.3853 3.21071 9.87663 3.58579 9.50156C3.96086 9.12648 4.46957 8.91577 5 8.91577H6ZM12 4.91577C13.0609 4.91577 14.0783 5.3372 14.8284 6.08734C15.5786 6.83749 16 7.8549 16 8.91577H8C8 7.8549 8.42143 6.83749 9.17157 6.08734C9.92172 5.3372 10.9391 4.91577 12 4.91577ZM14 14.9158C14 15.2668 13.9076 15.6117 13.732 15.9157C13.5565 16.2198 13.304 16.4722 13 16.6478V17.9158C13 18.181 12.8946 18.4353 12.7071 18.6229C12.5196 18.8104 12.2652 18.9158 12 18.9158C11.7348 18.9158 11.4804 18.8104 11.2929 18.6229C11.1054 18.4353 11 18.181 11 17.9158V16.6478C10.6187 16.4276 10.3208 16.0878 10.1523 15.6811C9.98384 15.2743 9.95429 14.8234 10.0682 14.3981C10.1822 13.9729 10.4333 13.5971 10.7825 13.3291C11.1318 13.0611 11.5597 12.9158 12 12.9158C12.5304 12.9158 13.0391 13.1265 13.4142 13.5016C13.7893 13.8766 14 14.3853 14 14.9158Z"
                                        fill="currentcolor" />
                                </svg>
                            </span>
                            <span>
                                {{ $translations['This is a secure and SSL-encrypted payment. Your credit card details are safe.'] }}
                            </span>
                        </div>
                        <div>
                            <form role="form" method="POST" wire:submit.prevent="store" id="checkout-form">
                                @csrf
                                <livewire:coupon-discount />
                                <input type="hidden" name="reference"
                                    value="{{ request()->has('reference') ? request()->reference : '' }}" />
                                @if ($acceptDepositPayment && $depositPayment)
                                    <livewire:deposit-amount :checkoutMessage="$checkoutMessage" :trip="$trip" :currency="$currency"
                                        :default-consent="$defaultConsent" :is-deposit-booking="$isDepositBooking" />
                                @endif
                                @php
                                    $payment_gateway_id = $defaultConsent
                                        ? $defaultConsent['payment_gateway_id']
                                        : $paymentGateways[0]['id'] ?? null;
                                    if (
                                        $payment_gateway_id &&
                                        count($paymentGateways) &&
                                        !in_array(
                                            $payment_gateway_id,
                                            collect($paymentGateways)->pluck('id')->toArray(),
                                        )
                                    ) {
                                        $payment_gateway_id = $paymentGateways[0]->id;
                                    }
                                @endphp

                                <div class="border-t my-8 border-base-30"></div>
                                @if ($paymentGateways && count($paymentGateways) > 0)
                                    <div class="">
                                        <label class="font-semibold text-[rgb(var(--base-color-100))] text-tc_lg">
                                            {{ $translations['Select Your Payment Method'] }}
                                            <span class="text-alert-red">
                                                *
                                            </span>
                                        </label>

                                        @foreach ($paymentGateways as $paymentGateway)
                                            <div class="gap-4 space-y-4 mt-3">
                                                <span key="index"
                                                    class="border flex items-center justify-between flex-wrap gap-4 border-[rgb(var(--base-color-30))] shadow-10 rounded-lg py-3 px-4">
                                                    <span class="inline-flex gap-4 items-center">
                                                        <label
                                                            class="relative flex items-center rounded-full cursor-pointer">
                                                            <input type="radio" name="payment_type"
                                                                onclick="changePaymentMethod()"
                                                                id="{{ $paymentGateway['type'] }}"
                                                                value="{{ $paymentGateway->type }}"
                                                                class="peer relative h-5 w-5 cursor-pointer appearance-none openInput radioUI rounded-full border border-base-30 text-[rgb(var(--primary-color-100))] transition-all checked:border-[rgb(var(--primary-color-100))]"
                                                                @if ($paymentGateway['id'] == $payment_gateway_id) checked @endif />
                                                            <span
                                                                class="absolute text-[rgb(var(--primary-color-100))] h-3 w-3 transition-opacity bg-white pointer-events-none top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 rounded-full peer-checked:bg-[rgb(var(--primary-color-100))]"></span>
                                                        </label>
                                                        <label
                                                            class="text-[rgb(var(--base-color-100))] cursor-pointer capitalize"
                                                            for="{{ $paymentGateway['type'] }}">
                                                            {{ $paymentGateway->label->payment_label ? $translations[$paymentGateway->label->payment_label] ?? $paymentGateway->label->payment_label : $paymentGateway->name }}
                                                        </label>
                                                    </span>

                                                    @if (
                                                        $paymentGateway->name == 'Stripe' ||
                                                            $paymentGateway->name == 'Authorize.Net' ||
                                                            $paymentGateway->name == 'Himalayan Bank' ||
                                                            $paymentGateway->name == 'Revolut')
                                                        <img loading="lazy" width="125" height="125" class="max-h-125"
                                                            src="{{ asset('images/payment/payByCard.png') }}"
                                                            alt="stripe image" />
                                                    @endif

                                                    @if ($paymentGateway->name == 'Nabil Bank')
                                                        <img loading="lazy" width="125" height="125" class="max-h-125"
                                                            src="{{ asset('images/payment/visa&master&union.png') }}"
                                                            alt="nabil bank image" />
                                                    @endif

                                                        @if ($paymentGateway->name == 'Cybersource' || $paymentGateway->name == 'Global IME')
                                                            <img loading="lazy" width="85" height="28"
                                                                class="max-h-[28px] object-contain"
                                                                src="{{ asset('images/payment/visa&master.png') }}"
                                                                alt="cybersource image" />
                                                        @endif


                                                    @if ($paymentGateway->name == 'Xendit' || $paymentGateway->name == 'Midtrans')
                                                        <img loading="lazy" width="185" height="28"
                                                            class="max-h-[28px] object-contain"
                                                            src="{{ asset('images/payment/payWithXendit.png') }}"
                                                            alt="xendit image" />
                                                    @endif

                                                    @if ($paymentGateway->name == 'Razor Pay')
                                                        <img loading="lazy" width="154" height="28"
                                                            class="max-h-[28px] object-contain"
                                                            src="{{ asset('images/payment/payWithRazorPay.png') }}"
                                                            alt="razor pay image" />
                                                    @endif

                                                        @if (
                                                            $paymentGateway->name != 'Stripe' &&
                                                                $paymentGateway->name != 'Nabil Bank' &&
                                                                $paymentGateway->name != 'Authorize.Net' &&
                                                                $paymentGateway->name != 'Himalayan Bank' &&
                                                                $paymentGateway->name != 'Xendit' &&
                                                                $paymentGateway->name != 'Cybersource' &&
                                                                $paymentGateway->name != 'Global IME' &&
                                                                $paymentGateway->name != 'Razor Pay' &&
                                                                $paymentGateway->name != 'Revolut' &&
                                                                $paymentGateway->name != 'Midtrans')
                                                            <img loading="lazy" width="32" height="32"
                                                                class="max-h-32" src="{{ asset($paymentGateway['icon']) }}"
                                                                alt="payment image" />
                                                        @endif
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                        @if ($defaultConsent && ($defaultConsent->terms_condition_page_id || $defaultConsent->privacy_policy_page_id))
                                            <div class="mt-6">
                                                <div class="inline-flex items-center">
                                                    <span class="inline-flex items-center">
                                                        <input type="hidden" name="consent" value="0">
                                                        <input class="hidden simple-checkbox" type="checkbox"
                                                            value="1" name="consent" id="consent" />
                                                        <label for="consent"
                                                            class="rounded border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] cursor-pointer w-5 h-5"></label>

                                                </span>
                                                <label
                                                    class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-tc_sm">
                                                    {{ $defaultConsent->privacy_consent }}
                                                    <a href="/{{ optional($defaultConsent->termsConditionPage)->slug }}"
                                                        class="text-[rgb(var(--primary-color-100))] underline transition-all duration-300 ease-in-out underline-offset-2 hover:underline-offset-4"
                                                        target="_blank" aria-label="link">
                                                        {{ optional($defaultConsent->termsConditionPage)->title }}
                                                    </a>
                                                    @if (optional($defaultConsent->termsConditionPage)->slug && optional($defaultConsent->privacyPolicyPage)->slug)
                                                        and
                                                    @endif

                                                    @if (optional($defaultConsent->privacyPolicyPage)->slug)
                                                        <a href="/{{ optional($defaultConsent->privacyPolicyPage)->slug }}"
                                                            class="text-[rgb(var(--primary-color-100))] underline transition-all duration-300 ease-in-out underline-offset-2 hover:underline-offset-4"
                                                            target="_blank" aria-label="link">
                                                            {{ optional($defaultConsent->privacyPolicyPage)->title }}
                                                        </a>
                                                    @endif
                                                    .
                                                </label>
                                            </div>
                                            <x-validationError props="consent" />
                                            @error('consent')
                                                <div class="text-red-500 mb-2">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    @endif
                                    <div class="mt-6 booking-button">
                                        <x-button class="py-3 w-full px-4" id="paymentButton">
                                            {{ $translations['Book Now'] }}
                                        </x-button>
                                        @if ($show_authorize_button)
                                            <x-button class="py-3 w-full px-4 AcceptUI" id="AcceptUI"
                                                data-billingaddressoptions="{'show':true, 'required':false}"
                                                data-apiloginid="{{ $authorize_net_keys['loginId'] }}"
                                                data-clientkey="{{ $authorize_net_keys['clientKey'] }}"
                                                data-acceptuiformbtntxt="{{ $translations['Confirm & Pay'] }}"
                                                data-acceptuiformheadertxt="{{ $translations['Card Information'] }}"
                                                data-paymentoptions="{'showCreditCard': true, 'showBankAccount': true}"
                                                data-responsehandler="anetResponseHandler" style="display: none;">
                                                <input class="hidden" type="text" id="transaction_details"
                                                    name="transaction_details" />
                                                {{ $translations['Book Now'] }}
                                            </x-button>
                                        @endif
                                    </div>
                                @endif
                            </form>
                            <x-button class="py-3 w-full px-4" id="Authorize-net"
                                style="display: none;">{{ $translations['Book Now'] }}</x-button>
                            <x-button class="py-3 w-full px-4" id="rzp-button1"
                                style="display: none;">{{ $translations['Book Now'] }}</x-button>
                        </div>
                    </div>
                </div>
                @if(!\Agent::isMobile())
                <div class="flex-[0_0_380px] hidden lg:block">
                    <livewire:trip-summary :trip="$trip" :params="$params" :trip-dates="$tripDates" :categories="$priceCategories"
                        :date="$date" :extra-services="$extraServices" type="desktop" :currency="$currency" :oldData="old()"
                        :bookingFee="$bookingFee" :trip-rooms="$tripRooms" :coupon_count="$coupon_count" />
                </div>
                @endif
            </div>
        </div>
        <div class="fixed z-[99999] bg-base-100/50   inset-0  items-center justify-center hidden loader"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="transform opacity-0 scale-95"
            x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="transform opacity-100 scale-100"
            x-transition:leave-end="transform opacity-0 scale-95">
            <div class="page-loader"></div>

        </div>
    </div>



@endsection

@push('scripts')
    @if ($show_authorize_button)
        @if (env('APP_DEBUG') == false)
            <script type="text/javascript" src="https://js.authorize.net/v3/AcceptUI.js" charset="utf-8"
                id="authorizenet-acceptui-js"></script>
        @else
            <script src="https://jstest.authorize.net/v3/AcceptUI.js?ver=79254051" charset="utf-8" id="authorizenet-acceptui-js">
            </script>
        @endif
    @endif
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        let totalPrice = null;
        Livewire.on('payingAmount', function(total) {
            totalPrice = total;
        });
        const checkoutLoader = document.querySelector('.loader');
        window.anetResponseHandler = response => {
            if (response.messages.resultCode === "Error") {
                var i = 0;
                while (i < response.messages.message.length) {
                    alert(
                        response.messages.message[i].code + ": " +
                        response.messages.message[i].text
                    );
                    i = i + 1;
                }
                clearFormData();
            } else {
                paymentFormUpdate(response.opaqueData);
                checkoutLoader.style.display = "flex";
            }
        }

        function paymentFormUpdate(opaqueData) {
            document.querySelector('#paymentButton').style.display = 'block';
            document.querySelector('#Authorize-net').style.display = 'none';
            document.querySelector('#rzp-button1').style.display = 'none';
            document.querySelector('input[name="transaction_details"]').value = JSON.stringify(opaqueData);
            document.getElementById('checkout-form').submit();
        }

        function clearFormData() {
            document.querySelector('input[name="transaction_details"]').value = '';
        }
    </script>
    <script>
        const accommodation = {{ $accommodation ? 'true' : 'false' }};

        function removeUnrequiredTripSummary(){
            // Before submitting, remove the inactive trip-summary component
            const isMobile = window.innerWidth < 1024;

            // Find both mobile and desktop summary components
            const mobileSummary = document.querySelector('.block.lg\\:hidden .trip-summary-component');
            const desktopSummary = document.querySelector('.hidden.lg\\:block .trip-summary-component');

            if (mobileSummary && desktopSummary) {
                if (isMobile) {
                    // On mobile view, remove desktop summary
                    desktopSummary.parentNode.removeChild(desktopSummary);
                } else {
                    // On desktop view, remove mobile summary
                    mobileSummary.parentNode.removeChild(mobileSummary);
                }
            }
        }
        function validationCheck() {
            let radioElementValidators = [];
            const container = document.getElementById('checkout-container');

            // Check if at least one traveller is selected
            const totalTravellers = parseInt(document.getElementById('total-traveller')?.innerHTML || '0', 10);
            const travellerCountError = document.getElementById('traveller-count-error');

            if (totalTravellers <= 0) {
                // Show error and scroll to it
                travellerCountError.classList.remove('hidden');
                travellerCountError.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                return true; // Has errors
            } else {
                // Hide error if travellers are selected
                travellerCountError.classList.add('hidden');
            }

            // Select all input, select, and textarea elements except those with id starting with 'accommodation_'
            const elements = Array.from(
                container.querySelectorAll('input, select, textarea'),
            ).filter((element) => {
                return !(
                    element.tagName.toLowerCase() === 'input' &&
                    element.id.startsWith('accommodation_')
                );
            });
            let hasErrors = false;
            let firstErrorElement = null;

            // Helper function to show or hide error messages
            function handleError(element, message) {
                // Use data-validator if present, else use id
                const validatorKey = element.hasAttribute('data-validator')
                    ? element.getAttribute('data-validator')
                    : element.getAttribute('id');
                if(radioElementValidators.includes(validatorKey)){
                    return;
                }
                if(element.type === 'radio'){
                    radioElementValidators.push(validatorKey);
                }
                const span = container.querySelector(
                    `span[data-for="${validatorKey}"]`,
                );
                const errorWrapperElement = document.getElementById(
                    `error-${validatorKey}-wrapper`,
                );

                if (span) {
                    span.textContent = message || '';
                    if (errorWrapperElement) {
                        errorWrapperElement.classList.toggle(
                            'hidden',
                            !message,
                        );
                    }
                    if (message && !firstErrorElement) {
                        firstErrorElement = element; // Capture the first element with an error
                    }
                }
            }

            // Validate room capacity and number of travelers
            const roomCapacityInputs = document.querySelectorAll(
                'select[data-room-capacity]',
            );

            // Disable the room capacity validation if accommodation is not available
            if (roomCapacityInputs.length && accommodation) {
                const totalTravellers = parseInt(
                    document.getElementById('total-traveller').innerHTML,
                    10,
                );
                let totalGuests = 0;

                roomCapacityInputs.forEach((input) => {
                    const selectedGuests = parseInt(input.value, 10);
                    totalGuests += selectedGuests;
                });
                let element = document.getElementById('accommodation_0');
                if (totalGuests !== totalTravellers) {
                    hasErrors = true;
                    handleError(
                        element,
                        'Please select the required number of rooms.',
                    );
                } else {
                    handleError(element);
                }
            }

            // Validate input, select, and textarea elements by type
            elements.forEach((element) => {
                const isRequired = element.hasAttribute('required');
                const elementID = element.getAttribute('id');
                const elementLabel = element.getAttribute('data-label')?element.getAttribute('data-label'):formatLabelFromId(elementID);
                const tag = element.tagName.toLowerCase();
                const type = element.getAttribute('type') ? element.getAttribute('type').toLowerCase() : '';

                // Helper for radio/checkbox group validation
                function isRadioOrCheckboxGroupChecked(name) {
                    const group = container.querySelectorAll(`input[name="${name}"]`);
                    return Array.from(group).some(input => input.checked);
                }

                if (elementID) {
                    // Handle required fields
                    if (isRequired) {
                        if (type === 'checkbox') {
                            if (!element.checked) {
                                hasErrors = true;
                                handleError(
                                    element,
                                    `The ${elementLabel} field is required.`,
                                );
                                return;
                            } else {
                                handleError(element);
                            }
                        } else if (type === 'radio') {
                            // Only validate the first radio in the group
                            if (element === container.querySelector(`input[name="${element.name}"]`)) {
                                if (!isRadioOrCheckboxGroupChecked(element.name)) {
                                    hasErrors = true;
                                    handleError(
                                        element,
                                        `The ${elementLabel} field is required.`,
                                    );
                                    return;
                                } else {
                                    handleError(element);
                                }
                            }
                        } else if (tag === 'select' || tag === 'textarea' || type === 'text' || type === 'email' || type === 'tel' || type === 'number' || type === 'date' || type === '') {
                            let value = element.value.trim();
                            if (!value) {
                                hasErrors = true;
                                handleError(
                                    element,
                                    `The ${elementLabel} field is required.`,
                                );
                                return;
                            } else {
                                handleError(element);
                            }
                        }
                    }

                    // Type-specific validation
                    let value = element.value.trim();
                    if (type === 'tel' || elementID.includes('phone')) {
                        // Remove spaces and hyphens for digit count check
                        const normalized = value.replace(/[\s\-–]+/g, '');
                        // Must start with '+', allow spaces/hyphens, and have 7-15 digits after '+'
                        if (
                            value &&
                            (
                                !/^\+[\d\s\-–]{7,20}$/.test(value) || // must start with +, allow spaces/hyphens, 7-20 chars
                                !/^\+\d{7,15}$/.test(normalized)      // after removing spaces/hyphens, must be + and 7-15 digits
                            )
                        ) {
                            hasErrors = true;
                            handleError(
                                element,
                                `Enter a valid mobile number with country code, starting with + and 7-15 digits. Spaces and hyphens are allowed.`,
                            );
                            return;
                        }
                    } else if (type === 'email' || elementID.includes('email')) {
                        if (value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                            hasErrors = true;
                            handleError(
                                element,
                                `The ${elementLabel} field should be a valid email address.`,
                            );
                            return;
                        }
                    } else if (type === 'number') {
                        if (value && isNaN(value)) {
                            hasErrors = true;
                            handleError(
                                element,
                                `The ${elementLabel} field should be a valid number.`,
                            );
                            return;
                        }
                    } else if (type === 'date') {
                        // Check for valid date and not in the future (if needed)
                        if (value) {
                            const dateValue = new Date(value);
                            if (isNaN(dateValue.getTime())) {
                                hasErrors = true;
                                handleError(
                                    element,
                                    `The ${elementLabel} field should be a valid date.`,
                                );
                                return;
                            }
                        }
                    }

                    // Name field should not contain numbers
                    if (elementID.includes('name') && /\d/.test(value)) {
                        hasErrors = true;
                        handleError(
                            element,
                            `The ${elementLabel} field should not contain numbers.`,
                        );
                        return;
                    }

                    // For other types, clear error if no error found
                    handleError(element);
                }
            });

            // Consent checkbox validation (if present)
            const consent = document.getElementById('consent');
            if (consent && !consent.checked) {
                hasErrors = true;
                handleError(
                    consent,
                    'Please accept the terms and conditions and privacy policy.',
                );
            }

            // Scroll to and focus the first error element if any errors exist
            if (hasErrors && firstErrorElement) {
                firstErrorElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start',
                });
                firstErrorElement.focus();
            }
            return hasErrors;
        }

        
        document
            .querySelector('.booking-button button[type=submit]')
            .addEventListener('click', function(event) {
                event.preventDefault();
                // Get the container element

                if (!validationCheck()) {
                    removeUnrequiredTripSummary();

                    checkoutLoader.style.display = 'flex';
                    document.getElementById('checkout-form').submit();
                }
                // Submit the form if there are no errors
            });


        function formatLabelFromId(id) {
            if (typeof id !== 'string') return '';
            // Replace underscores with dashes, but only if id is not null/undefined
            const safeId = id.replace ? id.replace(/_/g, '-') : '';
            // Split the ID into parts using '-' as a delimiter
            const parts = safeId.split('-');
            // Filter out parts that are not purely alphabetic (remove numbers and mixed)
            const filteredParts = parts.filter((part) => /^[A-Za-z]+$/.test(part));
            // Capitalize the first letter of each part and join them with a space
            const formatted = filteredParts
                .map(
                    (part) =>
                    part.charAt(0).toUpperCase() +
                    part.slice(1).toLowerCase(),
                )
                .join(' ');

            return formatted;
        }

        function changePaymentMethod(e) {
            let type = document.querySelector(
                'input[name="payment_type"]:checked',
            ).value;
            if (type == 'authorize_net') {
                if (!validationCheck()) {
                    document.querySelector('#paymentButton').style.display = 'none';
                    document.querySelector('#Authorize-net').style.display = 'block';
                } else {
                    clearFormData();
                    document.querySelector('#paymentButton').style.display = 'none';
                    document.querySelector('#Authorize-net').style.display = 'block';
                }
            } else if (type == 'razor_pay') {
                if (!validationCheck()) {
                    document.querySelector('#paymentButton').style.display = 'none';
                    document.querySelector('#rzp-button1').style.display = 'block';
                } else {
                    clearFormData();
                    document.querySelector('#paymentButton').style.display = 'none';
                    document.querySelector('#rzp-button1').style.display = 'block';
                }
            } else {
                document.querySelector('#Authorize-net').style.display = 'none';
                document.querySelector('#rzp-button1').style.display = 'none';
                document.querySelector('#paymentButton').style.display = 'block';
            }
            Livewire.dispatch('change-payment-method', {
                type: type,
            });
        }
        document.querySelector('#Authorize-net').addEventListener('click', function(e) {
            e.preventDefault();
            if (!validationCheck()) {
                removeUnrequiredTripSummary();
                document.querySelector('#AcceptUI').click();
            }
        });
        document.querySelector('#rzp-button1').addEventListener('click', function(e) {
            e.preventDefault();
            if (!validationCheck()) {
                removeUnrequiredTripSummary();
                // sending the total price to the razor pay in smallest units as per the documentation
                const currencyExponents = {
                    "AED": 2, "ALL": 2, "AMD": 2, "ARS": 2, "AUD": 2, "AWG": 2, "AZN": 2,
                    "BAM": 2, "BBD": 2, "BDT": 2, "BGN": 2, "BHD": 3, "BIF": 0, "BMD": 2,
                    "BND": 2, "BOB": 2, "BRL": 2, "BSD": 2, "BTN": 2, "BWP": 2, "BZD": 2,
                    "CAD": 2, "CHF": 2, "CLP": 0, "CNY": 2, "COP": 2, "CRC": 2, "CUP": 2,
                    "CVE": 2, "CZK": 2, "DJF": 0, "DKK": 2, "DOP": 2, "DZD": 2, "EGP": 2,
                    "ETB": 2, "EUR": 2, "FJD": 2, "GBP": 2, "GHS": 2, "GIP": 2, "GMD": 2,
                    "GNF": 0, "GTQ": 2, "GYD": 2, "HKD": 2, "HNL": 2, "HRK": 2, "HTG": 2,
                    "HUF": 2, "IDR": 2, "ILS": 2, "INR": 2, "IQD": 3, "ISK": 0, "JMD": 2,
                    "JOD": 3, "JPY": 0, "KES": 2, "KGS": 2, "KHR": 2, "KMF": 0, "KRW": 0,
                    "KWD": 3, "KYD": 2, "KZT": 2, "LAK": 2, "LKR": 2, "LRD": 2, "LSL": 2,
                    "MAD": 2, "MDL": 2, "MGA": 2, "MKD": 2, "MMK": 2, "MNT": 2, "MOP": 2,
                    "MUR": 2, "MVR": 2, "MWK": 2, "MXN": 2, "MYR": 2, "MZN": 2, "NAD": 2,
                    "NGN": 2, "NIO": 2, "NOK": 2, "NPR": 2, "NZD": 2, "OMR": 3, "PEN": 2,
                    "PGK": 2, "PHP": 2, "PKR": 2, "PLN": 2, "PYG": 0, "QAR": 2, "RON": 2,
                    "RSD": 2, "RUB": 2, "RWF": 0, "SAR": 2, "SCR": 2, "SEK": 2, "SGD": 2,
                    "SLL": 2, "SOS": 2, "SSP": 2, "SVC": 2, "SZL": 2, "THB": 2, "TND": 3,
                    "TRY": 2, "TTD": 2, "TWD": 2, "TZS": 2, "UAH": 2, "UGX": 0, "USD": 2,
                    "UYU": 2, "UZS": 2, "VND": 0, "VUV": 0, "XAF": 0, "XCD": 2, "XOF": 0,
                    "XPF": 0, "YER": 2, "ZAR": 2, "ZMW": 2
                };

                if(!currencyExponents.hasOwnProperty("{{ $currencySymbol }}")){
                    alert("{{ $currencySymbol }} is not supported by Razor Pay");
                    return;
                }
                const razorPayOptions = {
                    "key": "{{ $razor_pay_keys && $razor_pay_keys['key_id'] ? $razor_pay_keys['key_id'] : '' }}",
                    "amount": totalPrice * Math.pow(10, currencyExponents["{{ $currencySymbol }}"]),
                    "currency": "{{ $currencySymbol }}",
                    "name": "{{ $trip->name }}",
                    "description": "Booking for {{ $trip->name }}",
                    "image": "{{ getAgencyLogo() ?? '' }}",
                    "handler": function (response){
                        // sending the payment id for verification of payment
                        const hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = 'razorpay_payment_id';
                        hiddenInput.value = response.razorpay_payment_id;
                        document.getElementById('checkout-form').appendChild(hiddenInput);
                        if(response && response.razorpay_payment_id){
                            checkoutLoader.style.display = "flex";
                            document.getElementById('checkout-form').submit();
                        }
                    },
                    "prefill": {
                        "name": "",
                        "email": "",
                        "contact": ""
                    },
                    "notes": {
                        "address": "Additional Information"
                    },
                    "theme": {
                        "color": "#3399cc"
                    }
                };

                const rzp1 = new Razorpay(razorPayOptions);
                rzp1.open();
            }
        });
    </script>
@endpush