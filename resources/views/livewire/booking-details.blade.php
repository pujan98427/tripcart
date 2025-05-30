<div class="">
    <div class="flex items-center gap-4">
        <button
            class="bg-[#F1F1F1] hover:bg-[rgb(var(--primary-color-100))] hover:text-white h-9 w-9 flex items-center justify-center rounded-xl rotate-180"
            x-on:click="singleBooking = false; selectedBookingTab = 0;">
            <x-svgs.ArrowRightSvg />
        </button>
        <strong
            class="text-[rgb(var(--base-color-100))] text-tc_sm font-semibold">
            {{ $translations["Back to Booking"] }}
        </strong>
    </div>

    <template x-if="selectedBooking && selectedBooking.due_amount > 0">
        <div
            class="text-alert-yellow mt-8 bg-alert-yellow/5 text-tc_sm flex flex-col sm:flex-row py-3.5 sm:items-center sm:justify-between w-full px-4 gap-3 border border-alert-yellow rounded-lg">
            <div class="flex gap-3">
                <span class="">
                    <svg
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_7867_1123)">
                            <path
                                d="M13.299 3.14795L21.933 18.1019C22.0646 18.33 22.134 18.5886 22.134 18.8519C22.134 19.1152 22.0646 19.3739 21.933 19.6019C21.8014 19.83 21.612 20.0193 21.384 20.151C21.156 20.2826 20.8973 20.3519 20.634 20.3519H3.36599C3.10269 20.3519 2.84403 20.2826 2.616 20.151C2.38798 20.0193 2.19863 19.83 2.06698 19.6019C1.93533 19.3739 1.86603 19.1152 1.86603 18.8519C1.86603 18.5886 1.93534 18.33 2.06699 18.1019L10.701 3.14795C11.278 2.14795 12.721 2.14795 13.299 3.14795ZM12 14.9999C11.7348 14.9999 11.4804 15.1053 11.2929 15.2928C11.1053 15.4804 11 15.7347 11 15.9999C11 16.2652 11.1053 16.5195 11.2929 16.7071C11.4804 16.8946 11.7348 16.9999 12 16.9999C12.2652 16.9999 12.5196 16.8946 12.7071 16.7071C12.8946 16.5195 13 16.2652 13 15.9999C13 15.7347 12.8946 15.4804 12.7071 15.2928C12.5196 15.1053 12.2652 14.9999 12 14.9999ZM12 7.99995C11.7551 7.99998 11.5187 8.08991 11.3356 8.25266C11.1526 8.41542 11.0356 8.6397 11.007 8.88295L11 8.99995V12.9999C11.0003 13.2548 11.0979 13.5 11.2728 13.6853C11.4478 13.8707 11.6869 13.9822 11.9414 13.9971C12.1958 14.0121 12.4464 13.9293 12.6418 13.7657C12.8373 13.6021 12.9629 13.37 12.993 13.1169L13 12.9999V8.99995C13 8.73473 12.8946 8.48038 12.7071 8.29284C12.5196 8.10531 12.2652 7.99995 12 7.99995Z"
                                fill="#F79009" />
                        </g>
                        <defs>
                            <clipPath id="clip0_7867_1123">
                                <rect width="24" height="24" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                </span>
                <span class="text-[rgb(var(--base-color-100))]">
                    {{ $translations["Due"] }}
                    <strong class="font-semibold" x-text="selectedBooking && selectedBooking.due"></strong>
                    {{ $translations["needs to be paid by"] }}
                    <strong class="font-semibold" x-text="selectedBooking && selectedBooking.departure_date"></strong>
                    .
                </span>
            </div>
            <a
                href="#checkout"
                class="bg-alert-yellow hover:bg-alert-yellow/90 text-tc_sm leading-4 py-2.5 px-5 text-white rounded text-alert-yellow transition-all text-center duration-300 ease-in-out font-semibold">
                {{ $translations["Pay now"] }}
            </a>
        </div>
    </template>
    <div class="mt-8 flex flex-col-reverse lg:flex-row gap-10 lg:gap-12">
        <div class="flex-1">
            <div class="px-4">
                <div class="flex items-center justify-between  max-w-[450px]">
                    <div class="max-w-[156px]">
                        <span class="text-tc_sm text-[rgb(var(--base-color-70))]">
                            {{ $translations["Starts on"] }}:
                        </span>
                        <strong
                            class="mt-2 text-tc_sm text-[rgb(var(--base-color-100))] font-semibold block"
                            x-text="selectedBooking && selectedBooking.departure_date"></strong>
                    </div>
                    <div class="">
                        <span class="inline-block text-[rgb(var(--primary-color-100))]">
                            <x-svgs.ArrowCircleRightSvg />
                        </span>
                    </div>
                    <div class="max-w-[156px]">
                        <span class="text-tc_sm text-[rgb(var(--base-color-70))]">
                            {{ $translations["Ends on"] }}:
                        </span>
                        <strong
                            class="font-semibold text-tc_sm text-[rgb(var(--base-color-100))] mt-2 block"
                            x-text="selectedBooking && selectedBooking.end_date"></strong>
                    </div>
                </div>
            </div>
            @if($isDynamicTraveller) 
                @foreach ($booking->travellers as $traveller)
                    <div class="max-w-[603px] px-6 mx-auto">
                        <div
                            class="border-b border-[rgb(var(--base-color-30))] my-4"
                        ></div>
                        <h2 class="text-tc_2xl mb-4">
                            {{ $translations["Traveller"] }}
                            {{ $loop->iteration }}

                            @if ($traveller->email || $loop->index === 0)
                                ({{ $translations["Lead Traveller"] }})
                            @elseif ($traveller->category && $traveller->category->label)
                                ({{ $traveller->category->label == "Adult" ? $translations["Adult"] : ($traveller->category->label == "Child" ? $translations["Child"] : $traveller->category->label) }})
                            @endif
                        </h2>
                        <div
                            class="border-b border-[rgb(var(--base-color-30))]"
                        ></div>
                        <div class="mt-6">
                            @if (! $traveller->is_dynamic_traveller)
                                <div class="grid grid-cols-1 gap-6">
                                    @if (isset($traveller->honorific) || (isset($traveller->full_name) && ! empty($traveller->full_name)))
                                        <div>
                                            <span
                                                class="text-tc_sm text-[rgb(var(--base-color-70))]"
                                            >
                                                {{ $translations["Full Name"] }}:
                                            </span>
                                            <strong
                                                class="font-semibold block text-tc_sm text-[rgb(var(--base-color-90))]"
                                            >
                                                {{ isset($traveller->honorific) ? $translations[$traveller->honorific] : "" }}
                                                {{ isset($traveller->full_name) ? $traveller->full_name : "" }}
                                            </strong>
                                        </div>
                                    @endif

                                    @if (isset($traveller->email) && $traveller->email)
                                        <div>
                                            <span
                                                class="text-tc_sm text-[rgb(var(--base-color-70))]"
                                            >
                                                {{ $translations["Email Address"] }}:
                                            </span>
                                            <strong
                                                class="font-semibold block text-tc_sm text-[rgb(var(--base-color-90))]"
                                            >
                                                {{ $traveller->email }}
                                            </strong>
                                        </div>
                                    @endif

                                    @if (isset($traveller->phone) && $traveller->phone)
                                        <div>
                                            <span
                                                class="text-tc_sm text-[rgb(var(--base-color-70))]"
                                            >
                                                {{ $translations["Phone"] }}:
                                            </span>
                                            <strong
                                                class="font-semibold text-tc_sm text-[rgb(var(--base-color-90))] block"
                                            >
                                                {{ $traveller->phone }}
                                            </strong>
                                        </div>
                                    @endif

                                    @if (isset($traveller->nationality) && $traveller->nationality)
                                        <div>
                                            <span
                                                class="text-tc_sm text-[rgb(var(--base-color-70))]"
                                            >
                                                {{ $translations["Nationality"] }}:
                                            </span>
                                            <strong
                                                class="font-semibold text-tc_sm text-[rgb(var(--base-color-90))] block"
                                            >
                                                {{ $traveller->nationality }}
                                            </strong>
                                        </div>
                                    @endif

                                    @if (isset($traveller->dob) && $traveller->dob)
                                        <div>
                                            <span
                                                class="text-tc_sm text-[rgb(var(--base-color-70))]"
                                            >
                                                {{ $translations["Date of Birth"] }}:
                                            </span>
                                            <strong
                                                class="font-semibold block text-tc_sm text-[rgb(var(--base-color-90))]"
                                            >
                                                {{ $traveller->dob->format("j") }}
                                                {{ $translations[$traveller->dob->format("M")] }},
                                                {{ $traveller->dob->format("Y") }}
                                            </strong>
                                        </div>
                                    @endif
                                </div>
                            @else
                                @php
                                    $flattenedFields = mapCustomTravellerInfo($traveller) ?? [];
                                @endphp

                                <div class="grid grid-cols-2 gap-6 mt-2">
                                    @foreach ($flattenedFields as $index => $field)
                                        <div class="self-end">
                                            @if ($field["groupLabel"] && ($index === 0 || $flattenedFields[$index - 1]["groupLabel"] !== $field["groupLabel"]))
                                                <span
                                                    class="text-tc_sm text-[rgb(var(--base-color-70))] font-semibold block"
                                                >
                                                    {{ $field["groupLabel"] }}
                                                </span>
                                            @endif
                                            @if ($field["label"])
                                            <span
                                                class="text-tc_sm text-[rgb(var(--base-color-70))]"
                                            >
                                                    {{ $field["label"] }}:
                                                </span>
                                            @endif
                                            <strong
                                                class="font-semibold block text-tc_sm text-[rgb(var(--base-color-90))]"
                                            >
                                                {{ $field["value"] }}
                                            </strong>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            @endif

            <template x-if="selectedBooking && Array.isArray(selectedBooking.travellers)">
                <template x-for="(traveller, index) in selectedBooking.travellers" :key="index">
                    <div class="">
                        <div class="px-4 py-2.5 my-6 rounded-lg bg-[rgb(var(--base-color-10))]">
                            <h3 class="text-tc_lg">{{ $translations["Traveller"] }} <span x-text="index + 1"></span> ({{ $translations["Lead Traveller"] }})</h3>
                        </div>
                        <div class="flex justify-between mt-6 px-4">
                            <div class="space-y-6">
                                <template x-if="traveller.honorific && traveller.full_name">
                                    <div>
                                        <span class="text-tc_sm text-[rgb(var(--base-color-70))]">
                                            {{ $translations["Full Name"] }}:
                                        </span>
                                        <strong
                                            class="font-semibold block text-tc_sm text-[rgb(var(--base-color-100))]"
                                            x-text="traveller.honorific + ' ' + traveller.full_name"></strong>
                                    </div>
                                </template>

                                <template x-if="traveller.phone">
                                    <div>
                                        <span class="text-tc_sm text-[rgb(var(--base-color-70))]">
                                            {{ $translations["Phone"] }}:
                                        </span>
                                        <strong
                                            class="font-semibold text-tc_sm text-[rgb(var(--base-color-100))] block"
                                            x-text="traveller.phone"></strong>
                                    </div>
                                </template>

                                <template x-if="traveller.date_of_birth">
                                    <div>
                                        <span
                                            class="mt-6 text-tc_sm text-[rgb(var(--base-color-70))]">
                                            {{ $translations["Date of Birth"] }}:
                                        </span>
                                        <strong
                                            class="font-semibold block text-tc_sm text-[rgb(var(--base-color-100))]"
                                            x-text="traveller.date_of_birth"></strong>
                                    </div>
                                </template>
                            </div>

                            <div class="space-y-6" x-show="traveller.email || traveller.nationality">
                                <template x-if="traveller.email">
                                    <div>
                                        <span class="text-tc_sm text-[rgb(var(--base-color-70))]">
                                            {{ $translations["Email Address"] }}:
                                        </span>
                                        <strong
                                            class="font-semibold block text-tc_sm text-[rgb(var(--base-color-100))]"
                                            x-text="traveller.email"></strong>
                                    </div>
                                </template>

                                <template x-if="traveller.nationality">
                                    <div>
                                        <span class="text-tc_sm text-[rgb(var(--base-color-70))]">
                                            {{ $translations["Nationality"] }}:
                                        </span>
                                        <strong
                                            class="font-semibold text-tc_sm text-[rgb(var(--base-color-100))] block"
                                            x-text="traveller.nationality"></strong>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </template>
            <template x-if="selectedBooking && selectedBooking.customer_note">
                <div class="p-4 rounded-xl border border-[rgb(var(--base-color-30))] mt-6 space-y-2">
                    <h3 class="text-tc_base leading-7 text-[rgb(var(--base-color-100))]">
                        {{ $translations["Special Requests/Comments"] }}:
                    </h3>
                    <p class="text-tc_sm text-[rgb(var(--base-color-80))]" x-text="selectedBooking.customer_note"></p>
                </div>
            </template>


            <template x-if="selectedBooking && selectedBooking.due_amount > 0">
                <div class="bg-[rgb(var(--white-color))] shadow-6 rounded-2xl p-6 border border-[rgb(var(--base-color-30))] mt-6" id="checkout">
                    <div class="text-[rgb(var(--base-color-100))]">
                        <h3 class="w-full text-tc_base leading-7 inline-flex items-center justify-between gap-4">
                            {{ $translations["Amount Due"] }}:
                            <span x-text="selectedBooking && selectedBooking.due"></span>
                        </h3>
                    </div>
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
                        <form method="POST" action="{{ $submitUrl }}" id="checkout-form">
                            @csrf
                            @method('POST')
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
                                                    <input type="hidden" name="booking_id" x-model="selectedBooking.id">

                                                    <input type="radio" name="payment_type"
                                                           x-on:click="changePaymentMethod"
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
                                                    {{ $paymentGateway->label->payment_label ?? $paymentGateway->name }}
                                                </label>
                                            </span>

                                            @if ($paymentGateway->name == 'Stripe' || $paymentGateway->name == 'Authorize.Net' || $paymentGateway->name == 'Himalayan Bank' || $paymentGateway->name == 'Revolut')
                                                <img loading="lazy" width="125" height="125"
                                                     class="max-h-125"
                                                     src="{{ asset('images/payment/payByCard.png') }}"
                                                     alt="stripe image" />
                                            @endif

                                            @if ($paymentGateway->name == 'Nabil Bank')
                                                <img loading="lazy" width="125" height="125" class="max-h-125"
                                                     src="{{ asset('images/payment/visa&master&union.png') }}"
                                                     alt="nabil bank image" />
                                            @endif

                                            @if ($paymentGateway->name == 'Xendit' || $paymentGateway->name == 'Midtrans')
                                                <img loading="lazy" width="185" height="28"
                                                    class="max-h-[28px] object-contain"
                                                    src="{{ asset('images/payment/payWithXendit.png') }}"
                                                    alt="xendit image" />
                                            @endif

                                            @if ($paymentGateway->name == 'Cybersource' || $paymentGateway->name == 'Global IME')
                                                <img loading="lazy" width="85" height="28"
                                                     class="max-h-[28px] object-contain"
                                                     src="{{ asset('images/payment/visa&master.png') }}"
                                                     alt="cybersource image" />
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
                                                $paymentGateway->name != 'Cybersource' &&
                                                $paymentGateway->name != 'Himalayan Bank' &&
                                                $paymentGateway->name != 'Xendit' &&
                                                $paymentGateway->name != 'Global IME' &&
                                                $paymentGateway->name != 'Razor Pay' &&
                                                $paymentGateway->name != 'Revolut' &&
                                                $paymentGateway->name != 'Midtrans'
                                            )
                                                <img loading="lazy" width="32" height="32" class="max-h-32"
                                                     src="{{ asset($paymentGateway['icon']) }}"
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
                                            <input class="hidden simple-checkbox" type="checkbox" value="1"
                                                   name="consent" id="consent" />
                                            <label for="consent"
                                                   class="rounded border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] cursor-pointer w-5 h-5"></label>

                                        </span>
                                            <label class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-tc_sm">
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
                                        {{ $translations['Pay Now'] ?? "Pay Now"  }}
                                    </x-button>
                                </div>
                            @endif
                        </form>
                        <x-button type="button" @click="showAuthorizeNetForm" class="py-3 w-full px-4" id="Authorize-net" style="display: none;">{{ $translations['Pay Now'] ?? "Pay Now" }}</x-button>
                        <x-button type="button" @click="showRazorPayForm" class="py-3 w-full px-4" id="Razor-pay" style="display: none;">{{ $translations['Pay Now'] ?? "Pay Now" }}</x-button>
                    </div>
                    <div class="fixed z-[99999] bg-base-100/50   inset-0  items-center justify-center hidden loader"
                         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95">
                        <div class="page-loader"></div>

                    </div>
                </div>
            </template>
        </div>
        <div class="lg:max-w-[536px] w-full">
            <div class="  bg-[rgb(var(--base-color-10))] rounded-lg px-8 py-6">
                <h4 class="text-tc_2xl text-[rgb(var(--base-color-100))]" x-text="selectedBooking && selectedBooking.trip && selectedBooking.trip.name"></h4>
                <a class="mt-4 text-sm text-primary-100 font-medium transition-all duration-300 ease-in-out underline underline-offset-2 hover:underline-offset-4" target="_blank"  x-bind:href="selectedBooking && selectedBooking.tripUrl">{{ $translations["View Details"] }}</a>

                <div class=" border-[rgb(var(--base-color-30))] border-b my-5"></div>
                <h4 class="text-tc_lg leading-7 text-[rgb(var(--base-color-100))]">
                    {{ $translations["Payment Summary"] }}:
                </h4>

                <div class="space-y-2 mt-4">
                    <!-- Traveller(s) Section -->
                    <div>
                        <p class="text-[rgb(var(--base-color-100))]">
                            <label class="text-sm block font-semibold">
                                {{ $translations["Traveller(s)"] }}:
                            </label>
                        </p>
                        @foreach($travellers as $traveller)
                        <div
                            class="flex justify-between items-center gap-4">
                            <span class="block mt-1 text-tc_xs text-[rgb(var(--base-color-70))]">
                                {{ $traveller['label'] }}: {{ $traveller['quantity'] }} x {{ $traveller['price'] }}
                                @if($booking['discount'] > 0)
                                <span
                                    class="bg-alert-green py-[1px] px-2 text-[12px] align-text-bottom rounded-[32px] font-semibold text-white">
                                    {{ $traveller['discount_label'] }}% off
                                </span>
                                @endif
                            </span>
                            <strong class="font-semibold text-[rgb(var(--base-color-100))] text-tc_sm">
                                {{ $traveller['total'] }}
                            </strong>
                        </div>

                        @endforeach
                    </div>

                    <!-- Accommodation(s) Section -->
                    @if(count($tripRooms))
                    <div>
                        <label class="text-sm block text-[rgb(var(--base-color-100))] font-semibold">
                            {{ $translations["Accommodation(s)"] }}:
                        </label>
                        @foreach($tripRooms as $room)
                        <p
                            class="flex justify-between  text-[rgb(var(--base-color-100))]">
                            <span class="block mt-1 text-tc_xs text-[rgb(var(--base-color-70))]">
                                {{ $room["room_type"] }}: {{ $room["quantity"] }} x {{ $room["price"] }}
                            </span>
                            <strong class="font-semibold text-tc_sm text-[rgb(var(--base-color-100))]">
                                {{ $room["total"] }}
                            </strong>
                        </p>
                        @endforeach
                    </div>
                    @endif


                    <!-- Add-ons Section -->
                    @if(count($addOns))
                    <div class=" space-y-1">
                        <label class="text-sm block font-semibold text-[rgb(var(--base-color-100))]">
                            {{ $translations["Add-ons"] }}:
                        </label>
                        @foreach($addOns as $addOn)
                        <div
                            class="flex justify-between items-center gap-4">
                            <span class="block mt-1 text-tc_xs text-[rgb(var(--base-color-70))]">
                                {{$addOn["title"]}} : {{ $addOn["quantity"] }} x {{ $addOn["price"] }}
                            </span>
                            <strong class="font-semibold text-[rgb(var(--base-color-100))] text-tc_sm">
                                {{ $addOn["total"] }}
                            </strong>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    <!-- Booking Fee Section -->
                    @if($showBookingFee)
                    <div class="flex items-center justify-between">
                        <span class="inline-flex gap-2 text-tc_xs text-[rgb(var(--base-color-70))]">
                            {{ $bookingFeeLabel }}
                            @if($bookingFeeTooltip)
                            <div>
                                <span
                                    class="cursor-pointer  text-[rgb(var(--base-color-50))] group relative">
                                    <x-svgs.TooltipSvg />
                                    <span
                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[250px] sm:max-w-[300px] shadow-9 p-5 text-[rgb(var(--white-color))] bg-[rgb(var(--base-color-90))] font-normal bottom-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]">
                                        <span class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-1/2 -translate-x-1/2 border-transparent border-t-[rgb(var(--base-color-100))]"></span>
                                        <span>
                                            {{ $bookingFeeTooltip }}
                                        </span>
                                    </span>
                                </span>
                            </div>
                            @endif

                        </span>
                        <strong class="font-semibold text-[rgb(var(--base-color-100))] text-tc_sm">
                            {{ $currency }}{{ $bookingFeeAmount }}
                        </strong>
                    </div>
                    @endif

                </div>

                <div class="my-3 border-[rgb(var(--base-color-30))] border-b"></div>
                <div
                    class="flex items-center text-[rgb(var(--base-color-100))] font-semibold justify-between mt-2">
                    <p class="text-tc_sm">Total:</p>
                    <p class="text-tc-lg" x-text="selectedBooking && selectedBooking.total"></p>
                </div>

                <div>
                    <div class="my-3 border-[rgb(var(--base-color-30))] border-b"></div>
                    <div
                        class="flex items-center text-[rgb(var(--base-color-100))] justify-between mt-2">
                        <p class="text-tc_xs text-[rgb(var(--base-color-70))]">{{ $translations["Deposit Today"] }}</p>
                        <p class=" font-semibold text-tc_sm" x-text="selectedBooking && selectedBooking.deposit"></p>
                    </div>
                    <div
                        class="flex items-center text-[rgb(var(--base-color-100))] justify-between mt-1">
                        <p class="text-tc_xs text-[rgb(var(--base-color-70))]">{{ $translations["Amount Due"] }}</p>
                        <p class=" text-tc_sm font-semibold" x-text="selectedBooking && selectedBooking.due"></p>
                    </div>
                    <div class="flex mt-3 items-center gap-2 mx-[-16px] justify-between bg-white py-0.5 px-4 rounded-[30px]">
                        <label class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]">
                            {{ $translations["Payment Status"] }}:
                        </label>
                        <span class="text-tc_sm font-semibold"
                            :class="{'text-alert-yellow': selectedBooking && selectedBooking.status === 'Partial Paid', 'text-success': selectedBooking && selectedBooking.status === 'Completed', 'text-alert-red': selectedBooking && !['Partial Paid', 'Completed'].includes(selectedBooking.status)}"
                            x-text="selectedBooking && getTranslatedStatus(selectedBooking.status)"></span>
                    </div>

                    <div class="my-5 border-[rgb(var(--base-color-30))] border-b"></div>
                    <div class="">
                        <h3 class="text-tc_lg leading-7 text-[rgb(var(--base-color-100))] mb-4">{{ $translations["Booking Details"] }}:</h3>
                        <div class="space-y-4">
                            <div class="flex justify-between">
                                <p class="inline-flex text-tc_sm items-center gap-3 text-[rgb(var(--base-color-70))]">
                                    <span class="  ">
                                        <x-svgs.CalendarDateSvg />
                                    </span>
                                    {{ $translations["Date of Booking"] }}:
                                </p>
                                <p class="font-semibold text-tc_sm text-[rgb(var(--base-color-100))]" x-text="selectedBooking && selectedBooking.date_of_booking"></p>
                            </div>
                            <div class="flex justify-between">
                                <p class="inline-flex text-tc_sm items-center gap-3 text-[rgb(var(--base-color-70))]">
                                    <span class="  ">
                                        <x-svgs.ReceiptCheckSvg />
                                    </span>
                                    {{ $translations["Total"] }}:
                                </p>
                                <p class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]" x-text="selectedBooking && selectedBooking.total"></p>
                            </div>
                            <div class="flex justify-between">
                                <p class="inline-flex text-tc_sm items-center gap-3 text-[rgb(var(--base-color-70))]">
                                    <span class="  ">
                                        <x-svgs.CreditCardSvg />
                                    </span>
                                    {{ $translations["Payment Method"] }}:
                                </p>
                                <p class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]">
                                    {{ $paymentMethod }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
