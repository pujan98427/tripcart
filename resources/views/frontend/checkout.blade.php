@extends('layouts.master')
@section('title')
    Checkout
@endsection

@section('content')
    <div class="bg-base-20 min-h-full ">
        <div class="py-4  border-b border-base-20 bg-white">
            <div class="flex items-center justify-between gap-4 container-1320 mx-auto ">
                <livewire:site-branding main location="/" />
                <div class="text-sm md:text-lg  text-alert-green whitespace-nowrap inline-flex gap-2">
                    <span>
                        <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                    d="M17 10.9579V8.95789C17 6.19646 14.7614 3.95789 12 3.95789C9.23858 3.95789 7 6.19646 7 8.95789V10.9579M12 15.4579V17.4579M8.8 21.9579H15.2C16.8802 21.9579 17.7202 21.9579 18.362 21.6309C18.9265 21.3433 19.3854 20.8843 19.673 20.3199C20 19.6781 20 18.838 20 17.1579V15.7579C20 14.0777 20 13.2376 19.673 12.5959C19.3854 12.0314 18.9265 11.5725 18.362 11.2849C17.7202 10.9579 16.8802 10.9579 15.2 10.9579H8.8C7.11984 10.9579 6.27976 10.9579 5.63803 11.2849C5.07354 11.5725 4.6146 12.0314 4.32698 12.5959C4 13.2376 4 14.0777 4 15.7579V17.1579C4 18.838 4 19.6781 4.32698 20.3199C4.6146 20.8843 5.07354 21.3433 5.63803 21.6309C6.27976 21.9579 7.11984 21.9579 8.8 21.9579Z"
                                    stroke="currentcolor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                        </svg>
                    </span>
                    Secure Payment
                </div>
            </div>
        </div>

        <div class="container-1200 pb-16 mx-auto mt-8">
            <h2 class="text-5xl ">Confirm & Pay</h2>
            @if($errors->any())
                @foreach($errors->all() as $error)
                    <span class="text-red-500">{{ $error }}</span>
                @endforeach
            @endif
            <div class="flex flex-col-reverse lg:flex-row gap-8 mt-6">
                <div class="flex-1 space-y-8">
                    <div class="bg-white shadow-6 rounded-2xl p-6 border border-base-30">
                        <h3 class="text-2xl inline-flex items-center gap-4"><span
                                    class="bg-primary-100 text-lg text-white  flex items-center justify-center w-10 h-10 rounded-full">1</span>Travellers
                        </h3>
                        <div class="border-b border-base-30 my-4"></div>
                        <div
                                class="[&>*:not(:first-child)]:border-t md:[&>*:not(:first-child)]:border-0 border-base-30 [&>*:not(:first-child)]:pt-4 [&>*:not(:first-child)]:mt-4 lg:[&>*:not(:first-child)]:pt-0 lg:[&>*:not(:first-child)]:mt-6">
                            @foreach ($priceCategories as $category)
                                <livewire:traveller-count :prices="$date->prices" :category="$category"
                                                          :trip-prices="$trip->prices" />
                            @endforeach
                        </div>
                    </div>

                    @if (!$extraServices->isEmpty())
                        <div class="bg-white shadow-6 rounded-2xl p-6 border border-base-30">
                            <h3 class="text-2xl inline-flex items-center gap-4"><span
                                        class="bg-primary-100 text-lg text-white  flex items-center justify-center w-10 h-10 rounded-full">2</span>Extra
                                Service
                            </h3>

                            <div class="border-b border-base-30 my-4"></div>
                            @livewire('extra-service', ['extraServices' => $extraServices])
                        </div>
                    @endif
                    <div class="bg-white shadow-6 rounded-2xl p-6 border border-base-30">
                        <h3 class="text-2xl inline-flex items-center gap-4"><span
                                    class="bg-primary-100 text-lg text-white  flex items-center justify-center w-10 h-10 rounded-full">3</span>Add
                            Traveller Details
                        </h3>
                        <div class="border-b border-base-30 my-4"></div>

                        <livewire:traveller-detail :primary_category="$priceCategories->first()->label" />

                    </div>
                    <div class="block md:hidden bg-white shadow-6 p-6 border border-base-30 rounded-2xl">
                        <div class="flex gap-4">
                            <figure class="max-w-[120px]">
                                <img class="rounded-2xl" src="https://picsum.photos/600/400" alt="">
                            </figure>
                            <h3>{{ $trip->name }}</h3>
                        </div>
                        <div class="border-b border-base-30 my-6 "></div>
                        <div class="space-y-4  ">

                            <div class="flex items-center gap-4 lg:gap-12">
                                <label class="max-w-[128px] w-full" for="">Duration:</label>
                                @if (strtolower($trip->duration_type) === 'day')
                                    <span class="flex-1 font-semibold">{{ $trip->duration_value_day }}
                                        {{ str($trip->duration_type)->plural($trip->duration_value_day) }}</span>
                                @endif
                                @if (strtolower($trip->duration_type) === 'hour')
                                    <span class="flex-1 font-semibold">{{ $trip->duration_value_day }}
                                        {{ str($trip->duration_type)->plural($trip->duration_value_day) }}</span>
                                @endif
                            </div>


                            <div class="flex items-center gap-4 lg:gap-12">
                                <label class="max-w-[128px] w-full" for="">Starts on:</label>
                                <span class="flex-1 font-semibold">{{ $tripDates['start'] }}</span>
                            </div>


                            <div class="flex items-center gap-4 lg:gap-12">
                                <label class="max-w-[128px] w-full" for="">Ends on:</label>
                                <span class="flex-1 font-semibold">{{ $tripDates['end'] }}</span>
                            </div>


                            <div class="flex items-center gap-4 lg:gap-12">
                                <label class="max-w-[128px] w-full" for="">No. of Travellers:</label>
                                <span class="flex-1 font-semibold">2</span>
                            </div>

                        </div>
                        <div class="border-b border-base-30 my-6 "></div>
                        <div class="space-y-4  ">
                            <h4 class="text-xl">Price Details</h4>
                            <div class="flex r justify-between gap-4 ">
                                <label class="Base Pricemax-w-[160px] text-base-100 w-full" for="">
                                    Base Price
                                    <span class="text-base-70">2 Travelers x $1,120</span>
                                </label>
                                <span class=" font-semibold">$2,240</span>
                            </div>
                            <div class="flex r justify-between gap-4 ">
                                <label class="max-w-[160px] w-full" for="">
                                    Single Supplement
                                    <span class="text-base-70">2 Travelers x $2,500</span>
                                </label>
                                <span class=" font-semibold">$2,240</span>
                            </div>
                            <div class="flex r justify-between gap-4 ">
                                <label class="max-w-[160px] text-alert-green w-full" for="">
                                    Discount
                                </label>
                                <span class="text-alert-green font-semibold">$2,240</span>
                            </div>
                        </div>
                        <div class="border-b border-base-30 my-6 "></div>
                        <div class="flex r justify-between gap-4 ">
                            <label class="font-semibold  text-lg" for="">
                                Total Price
                            </label>
                            <span class=" font-semibold text-xl">$2,240</span>
                        </div>
                        <div class="border-b border-base-30 my-6 "></div>
                        <div class="flex r justify-between gap-4 ">
                            <label class="font-semibold  text-lg" for="">
                                Deposit Today:
                            </label>
                            <span class=" font-semibold ">US$ 1,200</span>
                        </div>
                    </div>


                    <div class="bg-white shadow-6 rounded-2xl p-6 border border-base-30">
                        <h3 class="text-2xl inline-flex items-center gap-4"><span
                                    class="bg-primary-100 text-lg text-white  flex items-center justify-center w-10 h-10 rounded-full">2</span>Add
                            Payment Details
                        </h3>
                        <div class="border-b border-base-30 my-4"></div>
                        <div
                                class="text-alert-green bg-alert-green/5 max-w-[656px]  flex py-4 px-6 gap-4 border border-alert-green rounded-xl">
                            <span class=""><svg width="24" height="25" viewBox="0 0 24 25" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M6 8.91577C6 7.32447 6.63214 5.79835 7.75736 4.67313C8.88258 3.54791 10.4087 2.91577 12 2.91577C13.5913 2.91577 15.1174 3.54791 16.2426 4.67313C17.3679 5.79835 18 7.32447 18 8.91577H19C19.5304 8.91577 20.0391 9.12648 20.4142 9.50156C20.7893 9.87663 21 10.3853 21 10.9158V20.9158C21 21.4462 20.7893 21.9549 20.4142 22.33C20.0391 22.7051 19.5304 22.9158 19 22.9158H5C4.46957 22.9158 3.96086 22.7051 3.58579 22.33C3.21071 21.9549 3 21.4462 3 20.9158V10.9158C3 10.3853 3.21071 9.87663 3.58579 9.50156C3.96086 9.12648 4.46957 8.91577 5 8.91577H6ZM12 4.91577C13.0609 4.91577 14.0783 5.3372 14.8284 6.08734C15.5786 6.83749 16 7.8549 16 8.91577H8C8 7.8549 8.42143 6.83749 9.17157 6.08734C9.92172 5.3372 10.9391 4.91577 12 4.91577ZM14 14.9158C14 15.2668 13.9076 15.6117 13.732 15.9157C13.5565 16.2198 13.304 16.4722 13 16.6478V17.9158C13 18.181 12.8946 18.4353 12.7071 18.6229C12.5196 18.8104 12.2652 18.9158 12 18.9158C11.7348 18.9158 11.4804 18.8104 11.2929 18.6229C11.1054 18.4353 11 18.181 11 17.9158V16.6478C10.6187 16.4276 10.3208 16.0878 10.1523 15.6811C9.98384 15.2743 9.95429 14.8234 10.0682 14.3981C10.1822 13.9729 10.4333 13.5971 10.7825 13.3291C11.1318 13.0611 11.5597 12.9158 12 12.9158C12.5304 12.9158 13.0391 13.1265 13.4142 13.5016C13.7893 13.8766 14 14.3853 14 14.9158Z"
                                          fill="currentcolor" />
                                </svg>
                            </span>
                            <span>This is a secure and SSL encrypted payment via Stripe. Your credit card details are
                                safe!</span>
                        </div>
                        <div>
                            <form role="form" method="POST" wire:submit.prevent="store" id="checkout-form">
                                @csrf
                                <div class="mt-8">
                                    <label class="font-semibold ">Choose Payment Option </label>
                                    <div class=" mt-3">
                                        <div class=" gap-4  relative">
                                            <input type="radio" name="payment_option" id="pay-full"
                                                   class="h-5 w-5 cursor-pointer align-middle accent-base-100 radioUIBlack openInput focus:outline-none absolute peer right-4 top-[18px]" />

                                            <label for="pay-deposit"
                                                   class="inline-block peer-checked:bg-primary-10 border peer-checked:border-base-100 border-base-20 peer-checked:text-base-100  rounded-tl-xl rounded-tr-xl p-4 pr-9 w-full cursor-pointer text-sm font-semibold text-base-100">
                                                Pay in full
                                                <span class="block font-normal mt-2">Pay the total ($6000).</span>
                                            </label>
                                        </div>
                                        <div class=" gap-4  relative">
                                            <input type="radio" id="pay-later" name="payment_option"
                                                   class="h-5 w-5 cursor-pointer align-middle accent-base-100 radioUIBlack openInput focus:outline-none    absolute peer right-4 top-[18px]" />

                                            <label for="pay-deposit"
                                                   class="inline-block peer-checked:bg-primary-10 border peer-checked:border-base-100 border-base-20 peer-checked:text-base-100  rounded-bl-xl rounded-br-xl p-4 pr-9 w-full cursor-pointer text-sm font-semibold text-base-100">
                                                Pay part now, part later
                                                <span class="block font-normal mt-2">$4,800 due today, pay it on Feb 23,
                                                    2024. No
                                                    extra fees.</span>
                                                <button
                                                        class="underline-offset-4 hover:underline-offset-[6px] underline hover:text-primary-100 mt-2">
                                                    More
                                                    info
                                                </button>
                                            </label>


                                        </div>

                                    </div>
                                </div>

                                <div class="mt-8">
                                    <label class="font-semibold ">Select Your Payment Method<span
                                                class="text-alert-red">*</span></label>
                                    @foreach ($paymentGateways as $paymentGateway)
                                        <div class=" gap-4 space-y-4  mt-3">
                                            <span key="index"
                                                  class="border flex items-center justify-between border-base-30 shadow-10 rounded-xl py-5 px-4">
                                                {{-- radio component --}}
                                                <span class="inline-flex gap-4 items-center">
                                                    <input type="radio" name="payment_type"
                                                           id="{{ $paymentGateway['type'] }}"
                                                           value="{{ $paymentGateway->type }}"
                                                           class="h-5 w-5 cursor-pointer align-middle accent-primary-100 radioUI openInput   " />
                                                    <label
                                                            class="inline-block cursor-pointer text-sm font-medium text-base-100">
                                                        <slot></slot>
                                                    </label>
                                                    <label class="text-sm font-semibold text-base-100 cursor-pointer"
                                                           for="{{ $paymentGateway['type'] }}">
                                                        {{ $paymentGateway->name }}</label>
                                                </span>
                                                @if($paymentGateway['type']->value == 'paypal')
                                                    <p>pujan</p>
                                                @endif
                                                <img class="{{ $paymentGateway['type'] == 'paypal' ? 'max-h-32' : 'max-h-full' }}"
                                                     src="/images/{{ $paymentGateway['type'] }}.png" alt="">
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-6">
                                    <div class="inline-flex items-center">
                                        <span class="inline-flex items-center">
                                            <input class="hidden simple-checkbox" type="checkbox" id="1-0-0"
                                                   value="1"><label for="1-0-0"
                                                                    class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"></label></span><label
                                                for="1-0-0"
                                                class="text-base-100 ml-3 font-medium text-sm cursor-pointer">I
                                            accept the terms of use and data policy and the tour's terms &
                                            conditions.</label>
                                    </div>

                                </div>
                                <div class="mt-6">
                                    <x-button class="py-3 w-full px-4">
                                        Confirm Booking
                                    </x-button>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="flex-[0_0_380px] hidden lg:block">
                    <livewire:trip-summary :trip="$trip" :trip-dates="$tripDates" :categories="$priceCategories"
                                           :date="$date"
                                           :extra-services="$extraServices" />
                </div>
            </div>

        </div>
        <x-footer />
    </div>
@endsection
