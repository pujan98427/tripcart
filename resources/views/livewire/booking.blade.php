@push("styles")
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
</style>
@endpush
<div
    x-data="bookingTabs()"
>
    <template x-if="singleBooking==false">
        <div class="">
            <div class="border-b border-[rgb(var(--base-color-20))]">
                <nav aria-label="booking-tabs" class="-mb-px flex space-x-5">
                    <button
                        class="inline-flex items-center border-b px-1 py-3 text-xs font-semibold"
                        :class="{'tab': true, 'tab-active text-[rgb(var(--primary-color-100))]  border-[rgb(var(--primary-color-100))]': selectedBookingTab === 0,'border-transparent hover:border-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]  ': selectedBookingTab !== 0}"
                        @click="selectBookingTab(0)"
                    >
                        {{ $translations["Upcoming Tours"] }}
                    </button>
                    <button
                        class="inline-flex items-center border-b px-1 py-3 text-xs font-semibold"
                        :class="{'tab': true, 'tab-active text-[rgb(var(--primary-color-100))]  border-[rgb(var(--primary-color-100))]': selectedBookingTab === 1,'border-transparent hover:border-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]  ': selectedBookingTab !== 1}"
                        @click="selectBookingTab(1)"
                    >
                        {{ $translations["Booking History"] }}
                    </button>
                </nav>
            </div>
            <div class="pt-6">
                <div
                    x-show="selectedBookingTab == 0"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="scale-90 opacity-0"
                    x-transition:enter-end="scale-100 opacity-100"
                    class=""
                >
                    <livewire:active-booking :bookings="$activeBookings"/>
                </div>
                <div
                    class=""
                    x-show="selectedBookingTab == 1"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="scale-90 opacity-0"
                    x-transition:enter-end="scale-100 opacity-100"
                >
                    <livewire:booking-history :bookings="$bookings"/>
                </div>
            </div>
        </div>
    </template>
    <template x-if="singleBooking==true">
        <livewire:booking-details/>
    </template>
    @if ($show_authorize_button)
        <x-button type="button" class="py-3 w-full px-4 AcceptUI" id="AcceptUI"
                  data-billingaddressoptions="{'show':true, 'required':false}"
                  data-apiloginid="{{ $authorize_net_keys['loginId'] ?? '' }}"
                  data-clientkey="{{ $authorize_net_keys['clientKey'] ?? '' }}"
                  data-acceptuiformbtntxt="{{ $translations['Confirm & Pay'] }}"
                  data-acceptuiformheadertxt="{{ $translations['Card Information'] }}"
                  data-paymentoptions="{'showCreditCard': true, 'showBankAccount': true}"
                  data-responsehandler="anetResponseHandler" style="display: none;">
            <input class="hidden" type="text" id="transaction_details"
                   name="transaction_details" form="checkout-form"/>
            {{ $translations['Pay Now'] ?? "Pay Now" }}
        </x-button>
    @endif
</div>
@push("scripts")
    @if ($show_authorize_button)
        @if (env('APP_DEBUG') == false)
            <script type="text/javascript" src="https://js.authorize.net/v3/AcceptUI.js" charset="utf-8"
                    id="authorizenet-acceptui-js"></script>
        @else
            <script src="https://jstest.authorize.net/v3/AcceptUI.js?ver=79254051" charset="utf-8" id="authorizenet-acceptui-js"></script>
        @endif
    @endif
    @if ($show_razor_pay_button)
        <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    @endif
    <script>
        function bookingTabs() {
            const urlParams = new URLSearchParams(window.location.search);
            const bookingSlug = urlParams.get('booking');
            let bookings = null;
            if(bookingSlug && urlParams){
                bookings = Object.values(@json($bookings));
            }
            let booking = null;
            console.log(bookings);

            if(bookings){
                booking = bookings.find(b => b.slug === bookingSlug) || null;
            }
            
            return {
                init() {
                    this.singleBooking = false;
                    this.selectedBooking = "";
                    this.selectedBookingTab = 0;
                    this.$watch('selectedBooking', (value) => {
                        if (value) {
                            Livewire.dispatch('updateBookingDetails', {booking: value});
                        }
                    });
                    if (booking) {
                        this.selectedBooking = booking;
                        this.singleBooking = true;
                        Livewire.dispatch('updateBookingDetails', {booking: booking});
                    }
                },
                selectedBooking: "",
                selectedBookingTab: 0,
                singleBooking: false,
                statusTranslations: {!! json_encode([
                'Partial Paid' => $translations['Partial Paid'] ?? 'Partial Paid',
                'Completed' => $translations['Completed'] ?? 'Completed',
                'Pending' => $translations['Pending'] ?? 'Pending',
                'Cancelled' => $translations['Cancelled'] ?? 'Cancelled'
            ]) !!},
                getTranslatedStatus(status) {
                    return this.statusTranslations[status] || status;
                },
                selectBookingTab(index) {
                    this.selectedBookingTab = index;
                },
                changePaymentMethod(e) {
                    let type = document.querySelector(
                        'input[name="payment_type"]:checked',
                    ).value;
                    if (type == 'authorize_net') {
                        document.querySelector('#paymentButton').style.display = 'none';
                        document.querySelector('#Razor-pay').style.display = 'none';
                        document.querySelector('#Authorize-net').style.display = 'block';
                    } else if (type == 'razor_pay') {
                        document.querySelector('#paymentButton').style.display = 'none';
                        document.querySelector('#Authorize-net').style.display = 'none';
                        document.querySelector('#Razor-pay').style.display = 'block';
                    } else {
                        document.querySelector('#Authorize-net').style.display = 'none';
                        document.querySelector('#Razor-pay').style.display = 'none';
                        document.querySelector('#paymentButton').style.display = 'block';
                    }
                },
                showAuthorizeNetForm() {
                    document.querySelector('#AcceptUI').click();
                    console.log('clicked');
                },
                showRazorPayForm() {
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
                    let bookingData = this.selectedBooking;

                    const razorPayOptions = {
                        "key": "{{ $razor_pay_keys && $razor_pay_keys['key_id'] ? $razor_pay_keys['key_id'] : '' }}",
                        "amount": bookingData.due_amount * Math.pow(10, currencyExponents["{{ $currencySymbol }}"]),
                        "currency": "{{ $currencySymbol }}",
                        "name": bookingData.trip.name,
                        "description": 'Booking for ' + bookingData.trip.name,
                        "image": "{{ getAgencyLogo() ?? '' }}",
                        "handler": function (response){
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
                },
            };
        }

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
            } else {
                paymentFormUpdate(response.opaqueData);
                checkoutLoader.style.display = "flex";
            }
        };

        function paymentFormUpdate(opaqueData) {
            document.querySelector('#paymentButton').style.display = 'block';
            document.querySelector('#Authorize-net').style.display = 'none';
            document.querySelector('input[name="transaction_details"]').value = JSON.stringify(opaqueData);
            document.getElementById('checkout-form').submit();
        }
    </script>
@endpush
