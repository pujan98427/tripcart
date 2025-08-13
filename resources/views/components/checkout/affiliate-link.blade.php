<div class="space-y-4">
    <p class="text-tc_sm leading-6">
        {{ $insuranceData["affiliate_link"]["description"] }}
    </p>
    <a href="{{ $insuranceData["affiliate_link"]["link_url"] }}" target="_blank" class="inline-flex items-center gap-2 text-tc_sm text-[rgb(var(--primary-color-100))] font-semibold underline underline-offset-8 hover:underline-offset-[10px] transition-all duration-300 ease-in-out" rel = "nofollow, sponsored">
        Get Your Travel Insurance From Here
        <span class="inline-block"><x-svgs.ExternalLinkSvg /></span>
    </a>
    <template x-if="showInsurance">
        <div>
            <input type="hidden" name="affiliate_link" value="{{ $insuranceData["affiliate_link"]["link_url"]  }}" form="checkout-form" />
            <input type="hidden" name="travel_insurance" value="yes" form="checkout-form" />
        </div>
    </template>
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
