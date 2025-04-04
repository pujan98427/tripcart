@extends("layouts.checkout-master", ["class" => "trip-custom-checkout-page"])
@section("title")
    Custom Payment
@endsection

@push("styles")
    @vite('resources/js/editor.js')
    <style>
        .editorjs {
            width: 60%;
            margin-left: 20%;
            border: 2px solid #f1f3f5;
            box-sizing: border-box;
        }
        @supports (animation-timeline: view()){
            .editor-content img{
                
                animation:fade-in2 linear forwards;
                animation-timeline:view();
                animation-range:entry -100px;
            }
        }
    </style>
@endpush

@section("content")
    <div class="bg-base-20 min-h-full"  x-data="{ customDetailToggle: false }">
        @livewire("checkout-header")
        <div
            class="container-1200 pb-16 mx-auto mt-8"
            id="custom-checkout-container"
        >
            <h2 class="text-tc_4xl">Confirm & Pay</h2>
            <form
                role="form"
                method="POST"
                wire:submit.prevent="paymentStore"
                id="checkout-form"
            >
                @csrf
                <div class="flex flex-col-reverse lg:flex-row gap-8 mt-6">
                    <div class="flex-1 space-y-8">
                        <div
                            class="bg-[rgb(var(--white-color))] shadow-6 rounded-2xl p-6 border border-[rgb(var(--base-color-30))]"
                        >
                            <h3
                                class="text-tc_xl inline-flex items-center gap-4"
                            >
                                <span
                                    class="bg-[rgb(var(--primary-color-100))] text-[rgb(var(--white-color))] flex items-center justify-center w-10 h-10 rounded-full"
                                >
                                    1
                                </span>
                                {{ $translations['Add Traveller Details'] }}
                            </h3>
                            <div
                                class="border-b border-[rgb(var(--base-color-30))] my-4"
                            ></div>

                            <livewire:custom-traveller-detail :type="$type" :detail="json_encode($bookingDetail)"/>
                        </div>
                        <div
                            class="bg-[rgb(var(--white-color))] shadow-6 rounded-2xl p-6 border border-[rgb(var(--base-color-30))]"
                        >
                            <h3
                                class="text-tc_xl inline-flex items-center gap-4"
                            >
                                <span
                                    class="bg-[rgb(var(--primary-color-100))] text-[rgb(var(--white-color))] flex items-center justify-center w-10 h-10 rounded-full"
                                >
                                    2
                                </span>
                                {{ $translations['Special Requests/Comments'] }}
                            </h3>
                            <div
                                class="border-b border-[rgb(var(--base-color-30))] my-4"
                            ></div>

                            <livewire:custom-traveller-special-request />
                        </div>
                        <div
                            class="block lg:hidden bg-[rgb(var(--white-color))] shadow-6 p-6 border border-[rgb(var(--base-color-30))] rounded-2xl"
                        >
                            <livewire:custom-trip-summery
                                :type="$type"
                                :detail="json_encode($bookingDetail)"
                            />
                        </div>
                        <div
                            class="bg-[rgb(var(--white-color))] shadow-6 rounded-2xl p-6 border border-[rgb(var(--base-color-30))]"
                        >
                            <h3
                                class="text-tc_xl inline-flex items-center gap-4"
                            >
                                <span
                                    class="bg-[rgb(var(--primary-color-100))] text-[rgb(var(--white-color))] flex items-center justify-center w-10 h-10 rounded-full"
                                >
                                    3
                                </span>
                                {{ $translations["Add Payment Details"] }}
                            </h3>
                            <div
                                class="border-b border-[rgb(var(--base-color-30))] my-4"
                            ></div>
                            <div
                                class="text-alert-green bg-alert-green/5 text-tc_sm flex py-4 px-6 gap-4 border border-alert-green rounded-lg"
                            >
                                <span class="">
                                    <svg
                                        width="24"
                                        height="25"
                                        viewBox="0 0 24 25"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            clip-rule="evenodd"
                                            d="M6 8.91577C6 7.32447 6.63214 5.79835 7.75736 4.67313C8.88258 3.54791 10.4087 2.91577 12 2.91577C13.5913 2.91577 15.1174 3.54791 16.2426 4.67313C17.3679 5.79835 18 7.32447 18 8.91577H19C19.5304 8.91577 20.0391 9.12648 20.4142 9.50156C20.7893 9.87663 21 10.3853 21 10.9158V20.9158C21 21.4462 20.7893 21.9549 20.4142 22.33C20.0391 22.7051 19.5304 22.9158 19 22.9158H5C4.46957 22.9158 3.96086 22.7051 3.58579 22.33C3.21071 21.9549 3 21.4462 3 20.9158V10.9158C3 10.3853 3.21071 9.87663 3.58579 9.50156C3.96086 9.12648 4.46957 8.91577 5 8.91577H6ZM12 4.91577C13.0609 4.91577 14.0783 5.3372 14.8284 6.08734C15.5786 6.83749 16 7.8549 16 8.91577H8C8 7.8549 8.42143 6.83749 9.17157 6.08734C9.92172 5.3372 10.9391 4.91577 12 4.91577ZM14 14.9158C14 15.2668 13.9076 15.6117 13.732 15.9157C13.5565 16.2198 13.304 16.4722 13 16.6478V17.9158C13 18.181 12.8946 18.4353 12.7071 18.6229C12.5196 18.8104 12.2652 18.9158 12 18.9158C11.7348 18.9158 11.4804 18.8104 11.2929 18.6229C11.1054 18.4353 11 18.181 11 17.9158V16.6478C10.6187 16.4276 10.3208 16.0878 10.1523 15.6811C9.98384 15.2743 9.95429 14.8234 10.0682 14.3981C10.1822 13.9729 10.4333 13.5971 10.7825 13.3291C11.1318 13.0611 11.5597 12.9158 12 12.9158C12.5304 12.9158 13.0391 13.1265 13.4142 13.5016C13.7893 13.8766 14 14.3853 14 14.9158Z"
                                            fill="currentcolor"
                                        />
                                    </svg>
                                </span>
                                <span>
                                    {{ $translations["This is a secure and SSL-encrypted payment. Your credit card details are safe."] }}
                                </span>
                            </div>
                            <div>
                                @php
                                    $payment_gateway_id = $defaultConsent ? $defaultConsent["payment_gateway_id"] : $paymentGateways[0]["id"] ?? null;
                                    if (
                                        $payment_gateway_id &&
                                        count($paymentGateways) &&
                                        ! in_array(
                                            $payment_gateway_id,
                                            collect($paymentGateways)
                                                ->pluck("id")
                                                ->toArray(),
                                        )
                                    ) {
                                        $payment_gateway_id = $paymentGateways[0]->id;
                                    }
                                @endphp

                                <div class="border-t my-8 border-base-30"></div>
                                @if ($paymentGateways && count($paymentGateways) > 0)
                                    <div class="">
                                        <label
                                            class="font-semibold text-[rgb(var(--base-color-100))] text-tc_lg"
                                        >
                                            {{ $translations["Select Your Payment Method"] }}
                                            <span class="text-alert-red">
                                                *
                                            </span>
                                        </label>

                                        @foreach ($paymentGateways as $paymentGateway)
                                            @if ($paymentGateway->type->value != "book_now_and_pay_later")
                                                <div
                                                    class="gap-4 space-y-4 mt-3"
                                                >
                                                    <span
                                                        key="index"
                                                        class="border flex items-center justify-between flex-wrap gap-4 border-[rgb(var(--base-color-30))] shadow-10 rounded-lg py-3 px-4"
                                                    >
                                                        <span
                                                            class="inline-flex gap-4 items-center"
                                                        >
                                                            <label
                                                                class="relative flex items-center rounded-full cursor-pointer"
                                                            >
                                                                <input
                                                                    type="radio"
                                                                    name="payment_type"
                                                                    onclick="changePaymentMethod()"
                                                                    id="{{ $paymentGateway["type"] }}"
                                                                    value="{{ $paymentGateway->type }}"
                                                                    class="peer relative h-5 w-5 cursor-pointer appearance-none openInput radioUI rounded-full border border-base-30 text-[rgb(var(--primary-color-100))] transition-all checked:border-[rgb(var(--primary-color-100))]"
                                                                    @if ($paymentGateway['id'] == $payment_gateway_id) checked @endif
                                                                />
                                                                <span
                                                                    class="absolute text-[rgb(var(--primary-color-100))] h-3 w-3 transition-opacity bg-white pointer-events-none top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 rounded-full peer-checked:bg-[rgb(var(--primary-color-100))]"
                                                                ></span>
                                                            </label>
                                                            <label
                                                                class="text-[rgb(var(--base-color-100))] cursor-pointer capitalize"
                                                                for="{{ $paymentGateway["type"] }}"
                                                            >
                                                                {{ $paymentGateway->label->payment_label ?? $paymentGateway->name }}
                                                            </label>
                                                        </span>

                                                        @if ($paymentGateway->name == "Stripe" || $paymentGateway->name == "Authorize.Net" || $paymentGateway->name == "Himalayan Bank" || $paymentGateway->name == "Revolut")
                                                            <img
                                                                loading="lazy"
                                                                width="125"
                                                                height="125"
                                                                class="max-h-125"
                                                                src="{{ asset("images/payment/payByCard.png") }}"
                                                                alt="stripe image"
                                                            />
                                                        @endif

                                                        @if ($paymentGateway->name == "Nabil Bank")
                                                            <img
                                                                loading="lazy"
                                                                width="125"
                                                                height="125"
                                                                class="max-h-125"
                                                                src="{{ asset("images/payment/visa&master&union.png") }}"
                                                                alt="nabil bank image"
                                                            />
                                                        @endif

                                                        @if ($paymentGateway->name == "Cybersource" || $paymentGateway->name == 'Global IME')
                                                            <img
                                                                loading="lazy"
                                                                width="85"
                                                                height="28"
                                                                class="max-h-[28px] object-contain"
                                                                src="{{ asset("images/payment/visa&master.png") }}"
                                                                alt="cybersource image"
                                                            />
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

                                                        @if ($paymentGateway->name != "Stripe" &&
                                                            $paymentGateway->name != "Nabil Bank" &&
                                                            $paymentGateway->name != "Cybersource"&&
                                                            $paymentGateway->name != 'Global IME' &&
                                                            $paymentGateway->name != 'Razor Pay' &&
                                                            $paymentGateway->name != 'Authorize.Net' &&
                                                            $paymentGateway->name != 'Himalayan Bank' &&
                                                            $paymentGateway->name != 'Xendit' &&
                                                            $paymentGateway->name != 'Revolut' &&
                                                            $paymentGateway->name != 'Midtrans')
                                                            <img
                                                                loading="lazy"
                                                                width="32"
                                                                height="32"
                                                                class="max-h-32"
                                                                src="{{ asset($paymentGateway["icon"]) }}"
                                                                alt="payment image"
                                                            />
                                                        @endif
                                                    </span>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                    @if ($defaultConsent && ($defaultConsent->terms_condition_page_id || $defaultConsent->privacy_policy_page_id))
                                        <div class="mt-6">
                                            <div
                                                class="inline-flex items-center"
                                            >
                                                <span
                                                    class="inline-flex items-center"
                                                >
                                                    <input
                                                        type="hidden"
                                                        name="consent"
                                                        value="0"
                                                    />
                                                    <input
                                                        class="hidden simple-checkbox"
                                                        type="checkbox"
                                                        value="1"
                                                        name="consent"
                                                        id="consent"
                                                    />
                                                    <label
                                                        for="consent"
                                                        class="rounded border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] cursor-pointer w-5 h-5"
                                                    ></label>
                                                </span>
                                                <label
                                                    class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-tc_sm"
                                                >
                                                    {{ $defaultConsent->privacy_consent }}
                                                    <a
                                                        href="/{{ optional($defaultConsent->termsConditionPage)->slug }}"
                                                        class="text-[rgb(var(--primary-color-100))] underline transition-all duration-300 ease-in-out underline-offset-2 hover:underline-offset-4"
                                                        target="_blank"
                                                        aria-label="link"
                                                    >
                                                        {{ optional($defaultConsent->termsConditionPage)->title }}
                                                    </a>
                                                    @if (optional($defaultConsent->termsConditionPage)->slug && optional($defaultConsent->privacyPolicyPage)->slug)
                                                        and
                                                    @endif

                                                    @if (optional($defaultConsent->privacyPolicyPage)->slug)
                                                        <a
                                                            href="/{{ optional($defaultConsent->privacyPolicyPage)->slug }}"
                                                            class="text-[rgb(var(--primary-color-100))] underline transition-all duration-300 ease-in-out underline-offset-2 hover:underline-offset-4"
                                                            target="_blank"
                                                            aria-label="link"
                                                        >
                                                            {{ optional($defaultConsent->privacyPolicyPage)->title }}
                                                        </a>
                                                    @endif

                                                    .
                                                </label>
                                            </div>
                                            <x-validationError
                                                props="consent"
                                            />
                                            @error("consent")
                                                <div class="text-red-500 mb-2">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    @endif

                                    <div class="mt-6 booking-button">
                                        <x-button class="py-3 w-full px-4" id="paymentButton">
                                            {{ $translations["Book Now"] }}
                                        </x-button>
                                        <x-button class="py-3 w-full px-4" id="Authorize-net" style="display: none;">{{ $translations['Book Now'] }}</x-button>
                                        <x-button class="py-3 w-full px-4" id="rzp-button1" style="display: none;">{{ $translations['Book Now'] }}</x-button>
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
                            </div>
                        </div>
                    </div>
                    <div class="flex-[0_0_380px] hidden lg:block">
                        <livewire:custom-trip-summery
                            :type="$type"
                            :detail="json_encode($bookingDetail)"
                        />
                    </div>
                </div>
            </form>
        </div>
        <div
            class="fixed z-[99999] -top-6 left-0 bottom-0 right-0"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="transform opacity-0 scale-95"
            x-transition:enter-end="transform opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="transform opacity-100 scale-100"
            x-transition:leave-end="transform opacity-0 scale-95"
            x-cloak
            x-show="customDetailToggle"
        >
            <div
                class="flex justify-center relative z-1 items-center h-full w-full"
            >
                <div
                    class="overlay absolute z-0 inset-0 bg-base-100 opacity-30 h-full"
                    x-on:click="customDetailToggle=!customDetailToggle"
                ></div>

                <div
                    class="w-full small-scroll max-w-[832px] overflow-y-auto max-h-[calc(100vh_-_30px)]"
                >
                    <div class="bg-white relative rounded-2xl pb-20">
                        <div
                            class="flex items-center px-8 py-6 border-b border-base-30 mb-6 justify-between z-50 rounded-t-2xl bg-white sticky top-0"
                        >
                            <h3 class="text-tc_2xl text-center">
                                @if ($type == "custom-booking")
                                {{ $bookingDetail['trip']['name'] }}
                                @else
                                {{ $bookingDetail['title'] }}
                                @endif
                            </h3>
                            <button
                                class="text-alert-red hover:opacity-70"
                                x-on:click="customDetailToggle=!customDetailToggle"
                            >
                                <x-svgs.CrossSvg />
                            </button>
                        </div>
                        @if ($bookingDetail['description'])
                            <div class="editor-content  description px-8">
                                <div id="editorjs"></div>
                                <textarea type="hidden" id="blocks" name="blocks" class="hidden" hidden
                                >{{ json_encode($bookingDetail['description']) ?? '' }}</textarea>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('scripts')
@if (env('APP_DEBUG') == false)
        <script type="text/javascript" src="https://js.authorize.net/v3/AcceptUI.js" charset="utf-8"
            id="authorizenet-acceptui-js"></script>
    @else
        <script src="https://jstest.authorize.net/v3/AcceptUI.js?ver=79254051" charset="utf-8" id="authorizenet-acceptui-js">
        </script>
    @endif
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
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
            document.querySelector('input[name="transaction_details"]').value = JSON.stringify(opaqueData);
            document.getElementById('checkout-form').submit();
        }

        function clearFormData() {
            document.querySelector('input[name="transaction_details"]').value = '';
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            reInitializeEditor();
        });
        // const checkoutLoader = document.querySelector('.loader');
        function changePaymentMethod(e) {
            let type = document.querySelector(
                'input[name="payment_type"]:checked',
            ).value;
            if (type=='authorize_net') {
                if (validationCheck()) {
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
            if (validationCheck()) {
                document.querySelector('#AcceptUI').click();
            }
        });

        document.querySelector('#rzp-button1').addEventListener('click', function(e) {
            e.preventDefault();
            if (validationCheck()) {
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
                    "amount": {{ $bookingDetail['price'] }} * Math.pow(10, currencyExponents["{{ $currencySymbol }}"]),
                    "currency": "{{ $currencySymbol }}",
                    "name": "{{ $bookingDetail['trip']['name'] }}",
                    "description": "Booking for {{ $bookingDetail['trip']['name'] }}",
                    "image": "{{ getAgencyLogo() ?? '' }}",
                    "handler": function (response){
                        // sending the payment id for verification of payment
                        const hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = 'razorpay_payment_id';
                        hiddenInput.value = response.razorpay_payment_id;
                        document.getElementById('checkout-form').appendChild(hiddenInput);
                        if(response && response.razorpay_payment_id){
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

        function validationCheck() {
            let isValid = true;
            const container = document.getElementById('custom-checkout-container');

            // Loop through all forms
            container.querySelectorAll('form.custom-traveller').forEach((form, index) => {
                // Select all input and select elements except those with id starting with 'accommodation_'
                const elements = Array.from(
                    form.querySelectorAll('input, select')
                ).filter((element) => {
                    return !(
                        element.tagName.toLowerCase() === 'input' &&
                        element.id.startsWith('accommodation_')
                    );
                });

                let firstNameInput = elements.find(el => el.id === `first_name_${index}`);
                let lastNameInput = elements.find(el => el.id === `last_name_${index}`);
                let emailInput = elements.find(el => el.id === `email_${index}`);

                let firstNameError = document.getElementById(`error-block-wrapper-first-name-${index}`);
                let lastNameError = document.getElementById(`error-block-wrapper-last-name-${index}`);
                let emailError = document.getElementById(`error-block-wrapper-email-${index}`);

                // Validate first name
                if (!firstNameInput || !firstNameInput.value.trim().length) {
                    firstNameError.querySelector('#error-title').innerText = 'The first name field is required.';
                    firstNameError.classList.remove('hidden');
                    isValid = false;
                } else {
                    firstNameError.classList.add('hidden');
                }

                // Validate last name
                if (!lastNameInput || !lastNameInput.value.trim().length) {
                    lastNameError.querySelector('#error-title').innerText = 'The last name field is required.';
                    lastNameError.classList.remove('hidden');
                    isValid = false;
                } else {
                    lastNameError.classList.add('hidden');
                }

                // Validate email
                if (!emailInput || !emailInput.value.trim().length) {
                    emailError.querySelector('#error-title').innerText = 'The email field is required.';
                    emailError.classList.remove('hidden');
                    isValid = false;
                } else {
                    emailError.classList.add('hidden');
                }
            });
            return isValid;
        }
    </script>
@endpush