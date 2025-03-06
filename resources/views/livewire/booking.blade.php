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
    <script>
        function bookingTabs() {
            return {
                init() {
                    this.singleBooking = false;
                    this.$watch('selectedBooking', (value) => {
                        if (value) {
                            Livewire.dispatch('updateBookingDetails', {booking: value});
                        }
                    });
                },
                // singleBooking: false,
                selectedBooking: "",
                selectedBookingTab: 0, // Default to the first tab
                statusTranslations: {!! json_encode([
                'Partial Paid' => $translations['Partial Paid'] ?? 'Partial Paid',
                'Completed' => $translations['Completed'] ?? 'Completed',
                'Pending' => $translations['Pending'] ?? 'Pending',
                'Cancelled' => $translations['Cancelled'] ?? 'Cancelled'
            ]) !!},
                getTranslatedStatus(status) {
                    return this.statusTranslations[status] || status;
                },
                // Select a tab based on the index
                selectBookingTab(index) {
                    this.selectedBookingTab = index;
                },

                changePaymentMethod(e) {
                    let type = document.querySelector(
                        'input[name="payment_type"]:checked',
                    ).value;
                    if (type == 'authorize_net') {
                        document.querySelector('#paymentButton').style.display = 'none';
                        document.querySelector('#Authorize-net').style.display = 'block';
                    } else {
                        document.querySelector('#Authorize-net').style.display = 'none';
                        document.querySelector('#paymentButton').style.display = 'block';
                    }
                },
                showAuthorizeNetForm() {
                    document.querySelector('#AcceptUI').click();
                    console.log('clicked');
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
