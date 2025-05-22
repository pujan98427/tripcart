<div>
    @if ($isDepositAmountEnabled && $depositValue and $paymentMethod !== 'book_now_and_pay_later')
            <div class="mt-8 flex items-center flex-wrap gap-3 @if(!$isDepositBooking && $paymentMethod !== 'book_now_and_pay_later') hidden @endif">
                <label class="font-semibold text-[rgb(var(--base-color-100))] text-tc_lg">
                    {{ $translations['Choose Payment Option'] }}
                </label>
                <div class="flex items-center flex-wrap gap-6">

                    <span class="inline-flex gap-2 items-center">
                        <label class="relative flex items-center rounded-full cursor-pointer">
                            <input id="full_amount" type="radio" name="deposit_type" checked value="full"
                                wire:click='changePaymentType("full")'
                                class="peer relative h-5 w-5 cursor-pointer appearance-none openInput radioUI rounded-full border border-base-30 text-[rgb(var(--primary-color-100))] transition-all checked:border-[rgb(var(--primary-color-100))]" />
                            <span
                                class="absolute text-[rgb(var(--primary-color-100))] h-3 w-3 transition-opacity bg-white pointer-events-none top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 rounded-full peer-checked:bg-[rgb(var(--primary-color-100))]"></span>
                        </label>
                        <label class="text-[rgb(var(--base-color-100))] cursor-pointer" for="full_amount">
                            {{ $translations['Pay Full Amount'] }}
                        </label>
                    </span>

                    <span class="inline-flex gap-2 items-center">
                        <label class="relative flex items-center rounded-full cursor-pointer">
                            <input id="deposit_amount" value="partial" type="radio" name="deposit_type"
                                wire:click='changePaymentType("partial")'
                                class="peer relative h-5 w-5 cursor-pointer appearance-none openInput radioUI rounded-full border border-base-30 text-[rgb(var(--primary-color-100))] transition-all checked:border-[rgb(var(--primary-color-100))]" />
                            <span
                                class="absolute text-[rgb(var(--primary-color-100))] h-3 w-3 transition-opacity bg-white pointer-events-none top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 rounded-full peer-checked:bg-[rgb(var(--primary-color-100))]"></span>
                        </label>
                        <label for="deposit_amount" class="text-[rgb(var(--base-color-100))] cursor-pointer">
                            {{ $translations['Pay Deposit'] }}
                            @if ($depositType === 'percentage')
                                ({{ $depositValue }}%)
                            @else
                                ({{ $currency }}{{ $depositValue }})
                            @endif
                        </label>
                    </span>
                </div>
            </div>

            {{-- form for deposit amount --}}
            <input type="hidden" value="{{ $depositAmount }}" name="deposit_amount">
            <div class="relative" x-data="{ paymentOption: @entangle('paymentOption'), checkoutMessage: @entangle('checkoutMessage') }" x-show="paymentOption === 'partial' && checkoutMessage" x-cloak
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform scale-90"
                x-transition:enter-end="opacity-100 transform scale-100"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 transform scale-100"
                x-transition:leave-end="opacity-0 transform scale-90">
                <div
                    class="mt-3 py-3 px-4 border border-alert-yellow bg-alert-yellow/5 rounded-lg w-full leading-6 text-tc_sm text-[rgb(var(--base-color-80))]">
                    {!! $checkoutMessage !!}
                </div>
            </div>
        {{-- description for full payment --}}
        <div class="relative" x-data="{ paymentOption: @entangle('paymentOption'), discountOnFullDescription: @entangle('discountOnFullDescription') }" x-show="paymentOption !== 'partial' && discountOnFullDescription"
            x-cloak x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform scale-90"
            x-transition:enter-end="opacity-100 transform scale-100"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 transform scale-100"
            x-transition:leave-end="opacity-0 transform scale-90">
            <input type="hidden" value="{{ $discountOnFullValue ?? 0 }}" name="discount_on_full_value">
            <div
                class="{{ $isDepositBooking ? 'mt-3' : 'mt-8' }} py-3 px-4 border border-alert-yellow bg-alert-yellow/5 rounded-lg w-full leading-6 text-tc_sm text-[rgb(var(--base-color-80))]">
                {!! $discountOnFullDescription !!}
            </div>
        </div>
    @endif
</div>
<script></script>
