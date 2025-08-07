<div class="space-y-6">
    @foreach ($insurancePlans as $i => $insurancePlan)
        <div class="[&:not(:last-child)]:pb-6 [&:not(:last-child)]:border-b border-[rgb(var(--primary-color-20))] first:pt-3 last:pb-3 space-y-6 lg:space-y-3"
             x-data="{ showDetails: false }" x-cloak
        >
            <div class="flex items-start justify-between flex-wrap gap-y-4">
                <div class="space-y-3 max-w-[532px] w-full lg:space-y-1">
                    <div class="inline-flex gap-3 items-center flex-wrap">
                        <div
                            class="relative flex items-center rounded-full cursor-pointer">
                            <input type="radio" id="travel_insurance_plan_{{ $i }}" name="travel_insurance_plan" value="{{ $insurancePlan->travel_insurance_id }}" 
                                   {{ $selectedInsurancePlan == $insurancePlan->travel_insurance_id ? 'checked' : '' }}
                                   wire:click="selectInsurancePlan({{ $insurancePlan->travel_insurance_id }})"
                                   class="peer relative h-5 w-5 cursor-pointer appearance-none openInput radioUI rounded-full border border-base-30 text-[rgb(var(--primary-color-100))] transition-all checked:border-[rgb(var(--primary-color-100))]" />
                            <span
                                class="absolute text-[rgb(var(--primary-color-100))] h-3 w-3 transition-opacity bg-white pointer-events-none top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 rounded-full peer-checked:bg-[rgb(var(--primary-color-100))]"></span>
                        </div>
                        <label
                            class="text-[rgb(var(--base-color-100))] font-semibold cursor-pointer capitalize text-tc_sm"
                            for="travel_insurance_plan_{{ $i }}">
                            {{ $insurancePlan->title }}
                        </label>
                        <button type="button" class="group text-tc_xs text-[rgb(var(--primary-color-100))] flex items-center gap-1.5" x-on:click="showDetails = !showDetails">
                            <span class="underline underline-offset-4 group-hover:underline-offset-[6px] transition-all duration-300 ease-in-out">{{ $travelInsurance["view_details_button_label"] ?? "View Detail" }}</span>
                            <span class="text-[rgb(var(--primary-color-100))] toggle-button transition duration-300 ease-in-out" :class="showDetails ? 'rotate-0' : 'rotate-180'">
                                                                <x-svgs.ChevronDownSvg />
                                                            </span>
                        </button>
                        @if ($insurancePlan->label)
                            <span class="bg-alert-green/5 text-tc_xxs border border-alert-green text-alert-green rounded-2xl px-2 py-0.5">{{ $insurancePlan->label }}</span>
                        @endif
                    </div>
                    <p class="text-tc_sm insurance-short-description leading-6 lg:ml-8 text-[rgb(var(--base-color-90))]">
                        {{ $insurancePlan->short_description ?? "" }}
                    </p>
                </div>
                <div class="space-y-1.5 min-w-0 text-right text-[rgb(var(--base-color-60))]">
                    <span class="block">
                        @if($insurancePlan->pricing_type == "fixed")
                            <span class="text-tc_xl font-semibold text-[rgb(var(--base-color-100))]">{{ $currency }}{{ $insurancePlan->price }}</span>
                        @else
                            <span class="text-tc_xl font-semibold text-[rgb(var(--base-color-100))]">
                                @if($selectedInsurancePlan == $insurancePlan->travel_insurance_id)
                                    {{ $currency }}{{ $insurancePricePerTraveler }}
                                @else
                                    {{ $currency }}{{ roundOff(($subtotal * ($insurancePlan->percentage ?? 0)) / 100 / max($travellerCount, 1)) }}
                                @endif
                            </span>
                        @endif
                        <span class="text-tc_xs">/ {{ translation('traveler') }}</span>
                    </span>
                    @if($travelInsurance["display_per_day_price_breakdown"] ?? false)
                        <span class="font-medium block text-tc_xs">
                            @if($insurancePlan->pricing_type == "fixed")
                                ({{ $currency }}{{ $insurancePlan->price_per_day }} / {{ translation('day') }})
                            @else
                                @if($selectedInsurancePlan == $insurancePlan->travel_insurance_id)
                                    ({{ $currency }}{{ roundOff($insurancePricePerTraveler / $days) }} / {{ translation('day') }})
                                @else
                                    ({{ $currency }}{{ roundOff((($subtotal * ($insurancePlan->percentage ?? 0)) / 100 / max($travellerCount, 1) / $days)) }} / {{ translation('day') }})
                                @endif
                            @endif
                        </span>
                    @endif
                </div>
            </div>
            <div class="bg-white rounded-lg border border-[rgb(var(--primary-color-20))] p-6"
                 x-show="showDetails"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95">
                <div class="flex items-center justify-between">
                    <x-editor-description :content="$insurancePlan->coverage_details" />
{{--                    <span class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]">Plan {{ $i }} Details</span>--}}
                </div>
            </div>
        </div>
    @endforeach
    
    <!-- Hidden input for form submission -->
    @if($selectedInsurancePlan)
        <input type="hidden" name="travel_insurance_plan_id" value="{{ $selectedInsurancePlan }}" form="checkout-form" />
    @endif
</div>
