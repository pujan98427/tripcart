<div class="space-y-4"
     x-data="{
         selectedPlan: @entangle('selectedInsurancePlan')
     }"
     x-on:trigger-insurance-plan-click.window="
         setTimeout(() => {
             const planElement = document.querySelector(`input[name='travel_insurance_plan'][value='${$event.detail}']`);
             if (planElement) {
                 planElement.click();
             }
         }, 100)
     ">
    @foreach ($insurancePlans as $i => $insurancePlan)
        <div class="[&:not(:last-of-type)]:pb-4 [&:not(:last-of-type)]:border-b border-[rgb(var(--primary-color-20))] first:pt-3 last:pb-3 space-y-4 lg:space-y-3"
             x-data="{ showDetails: false }" x-cloak
        >
            @php
                $coverageDetailsData = $insurancePlan['coverage_details'] ?? null;
                if (is_string($coverageDetailsData)) {
                    $decodedCoverage = json_decode($coverageDetailsData, true);
                } elseif (is_array($coverageDetailsData)) {
                    $decodedCoverage = $coverageDetailsData;
                } else {
                    $decodedCoverage = null;
                }
                $hasCoverageBlocks = is_array($decodedCoverage) && !empty($decodedCoverage['blocks']);
            @endphp
            <div class="flex items-start justify-between flex-wrap gap-y-4">
                <div class="space-y-3 max-w-[532px] w-full lg:space-y-1">
                    <div class="inline-flex gap-3 items-center flex-wrap">
                        <div
                            class="relative flex items-center rounded-full cursor-pointer">
                            <input type="radio" id="travel_insurance_plan_{{ $i }}" name="travel_insurance_plan" value="{{ $insurancePlan['id'] }}"
                                   {{ $selectedInsurancePlan == $insurancePlan['id'] ? 'checked' : '' }}
                                   wire:click="selectInsurancePlan({{ $insurancePlan['id'] }})"
                                   class="peer relative h-5 w-5 cursor-pointer appearance-none openInput radioUI rounded-full border border-base-30 text-[rgb(var(--primary-color-100))] transition-all checked:border-[rgb(var(--primary-color-100))]" />
                            <span
                                class="absolute text-[rgb(var(--primary-color-100))] h-3 w-3 transition-opacity bg-white pointer-events-none top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 rounded-full peer-checked:bg-[rgb(var(--primary-color-100))]"></span>
                        </div>
                        <label
                            class="text-[rgb(var(--base-color-100))] font-semibold cursor-pointer text-tc_sm"
                            for="travel_insurance_plan_{{ $i }}">
                            {{ $insurancePlan['title'] }}
                        </label>
                        @if($hasCoverageBlocks)
                            <button type="button" class="group text-tc_xs text-[rgb(var(--primary-color-100))] flex items-center gap-1.5" x-on:click="showDetails = !showDetails">
                                <span class="underline underline-offset-4 group-hover:underline-offset-[6px] transition-all duration-300 ease-in-out">{{ $travelInsurance["view_details_button_label"] ?? "View Detail" }}</span>
                                <span class="text-[rgb(var(--primary-color-100))] toggle-button transition duration-300 ease-in-out" :class="showDetails ? 'rotate-0' : 'rotate-180'">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </button>
                        @endif
                        @if ($insurancePlan['label'])
                            <span class="bg-alert-green/5 text-tc_xxs border border-alert-green text-alert-green rounded-2xl px-2 py-0.5">{{ $insurancePlan['label'] }}</span>
                        @endif
                    </div>
                    <p class="text-tc_sm insurance-short-description leading-6 lg:ml-8 text-[rgb(var(--base-color-90))]">
                        {{ $insurancePlan['short_description'] ?? "" }}
                    </p>
                </div>
                <div class="space-y-1.5 min-w-0 text-right text-[rgb(var(--base-color-60))]">
                    <span class="block">
                        @if($insurancePlan['pricing_type'] == "fixed")
                            <span class="text-tc_xl font-semibold text-[rgb(var(--base-color-100))]">{{ $currency }}{{ $insurancePlan['price'] }}</span>
                        @else
                            <span class="text-tc_xl font-semibold text-[rgb(var(--base-color-100))]">
                                @if($selectedInsurancePlan == $insurancePlan['id'])
                                    {{ $currency }}{{ $insurancePricePerTraveler }}
                                @else
                                    {{ $currency }}{{ roundOff(($subtotal * ($insurancePlan['percentage'] ?? 0)) / 100 / max($travellerCount, 1)) }}
                                @endif
                            </span>
                        @endif
                        <span class="text-tc_xs">/ {{ translation('traveler') }}</span>
                    </span>
                    @if($travelInsurance["display_per_day_price_breakdown"] ?? false)
                        <span class="font-medium block text-tc_xs">
                            @if($insurancePlan['pricing_type'] == "fixed")
                                ({{ $currency }}{{ $insurancePlan['price_per_day'] }}  {{ translation('per-day') }})
                            @else
                                @if($selectedInsurancePlan == $insurancePlan['id'])
                                    ({{ $currency }}{{ roundOff($insurancePricePerTraveler / $days) }} {{ translation('per-day') }})
                                @else
                                    ({{ $currency }}{{ roundOff((($subtotal * ($insurancePlan['percentage'] ?? 0)) / 100 / max($travellerCount, 1) / $days)) }} {{ translation('per-day') }})
                                @endif
                            @endif
                        </span>
                    @endif
                </div>
            </div>
            @if($hasCoverageBlocks)
                <div class="bg-white rounded-lg border border-[rgb(var(--primary-color-20))] p-6 travel-insurance-plan-details editor-content"
                     x-show="showDetails"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 transform scale-95"
                     x-transition:enter-end="opacity-100 transform scale-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 transform scale-100"
                     x-transition:leave-end="opacity-0 transform scale-95">
                    <div class="flex items-center justify-between">
                        <x-editor-description :content="$insurancePlan['coverage_details']" />
            {{--                    <span class="text-tc_sm font-semibold text-[rgb(var(--base-color-100))]">Plan {{ $i }} Details</span>--}}
                    </div>
                </div>
            @endif
        </div>
    @endforeach

    <!-- Hidden input for form submission -->
    @if($selectedInsurancePlan)
        <input type="hidden" name="travel_insurance_plan_id" value="{{ $selectedInsurancePlan }}" form="checkout-form" />
        <input type="hidden" name="travel_insurance" value="yes" form="checkout-form" />
    @endif
</div>
@push('styles')
    <style>
        :is(.insurance-description, .travel-insurance-plan-details) :is(p, li, ol){
            font-size: 0.88em;
            line-height: 1.65;
        }
        :is(.insurance-description, .travel-insurance-plan-details) h1 {
            font-size: clamp(1.556em, 1vw + 1.25em, 1.778em) !important;
            line-height: 1.25;
        }

        :is(.insurance-description, .travel-insurance-plan-details) h2 {
            font-size: clamp(1.333em, 1vw + 1em, 1.556em);
            line-height: 1.3;
        }

        :is(.insurance-description, .travel-insurance-plan-details) h3 {
            font-size: clamp(1.222em, 1vw + 0.75em, 1.333em);
            line-height: 1.35;
        }

        :is(.insurance-description, .travel-insurance-plan-details) h4 {
            font-size: clamp(1.12em, 1vw + 0.75em, 1.223em);
            line-height: 1.4;
        }

        :is(.insurance-description, .travel-insurance-plan-details) h5 {
            font-size: clamp(1em, 2vw + 0.5em, 1.111em);
            line-height: 1.45;
        }

        :is(.insurance-description, .travel-insurance-plan-details) h6 {
            font-size: 1em;
            line-height: 1.5;
        }
    </style>
@endpush
