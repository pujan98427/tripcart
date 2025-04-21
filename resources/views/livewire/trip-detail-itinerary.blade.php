<div x-data="{enable_switch: @entangle('expandItinerary')}" x-cloak>
    <div class="flex items-center justify-between mb-10">
        <h2 class="text-tc_4xl itinerary-title ">{{ $tripItineraryTitle }}</h2>

        @if($shouldShowItineraryButton)
        <div class="flex items-center gap-2 itinerary-btn" >
            <span class="[rgb(var(--base-color-80))] expand-btn text-tc_xs font-medium whitespace-nowrap">{{ $translations['Expand all'] }}</span>
            <button type="button"
                    @click="enable_switch = !enable_switch; $dispatch('state-show-all-itineraries', enable_switch)"
                    class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-all duration-200 ease-in-out focus:outline-none  "
                    :class="{'bg-[rgb(var(--primary-color-100))]': enable_switch, 'bg-primary-10': !enable_switch}"
                    role="switch"
                    :aria-checked="enable_switch">
                <span class="sr-only">Use setting</span>
                <span aria-hidden="true"
                      :class="{ 'translate-x-5':enable_switch, 'translate-x-0': !enable_switch}"
                      class="pointer-events-none will-change-transform inline-block h-5 w-5 transform rounded-full bg-[rgb(var(--white-color))] shadow ring-0 transition duration-200 ease-in-out"></span>
            </button>
        </div>
         @endif
    </div>
    <div
        class="space-y-4  itineraryAccordion [&>*:not(:last-child)]:before:content-[''] [&>*:not(:last-child)]:before:absolute [&>*:not(:last-child)]:before:top-[12px] [&>*:not(:last-child)]:before:h-[calc(100%_+_10px)] [&>*:not(:last-child)]:before:border-l [&>*:not(:last-child)]:before:border-dashed [&>*:not(:last-child)]:before:border-[rgb(var(--base-color-30))] [&>*:not(:last-child)]:before:w-[1px] [&>*:not(:last-child)]:before:left-[16px] sm:[&>*:not(:last-child)]:before:left-[24px]">
        
        @if($altitudeChart && isset($altitudeChart['altitudeChart']) && !empty($altitudeChart['altitudeChart']) && $altitudeChart['config'] && $altitudeChart['config']['position'] == "above-itinerary" && !empty(array_filter($altitudeChart['altitudeChart'], function($point) { return !empty($point['place']) && !empty($point['y']); })))
        <livewire:altitude-chart :altitudeChart="$altitudeChart" class="mb-8" :chartdesc="$chartdesc"/>
        @endif
        @foreach($itineraries as $index => $itinerary)
        <div class="pl-14 sm:pl-16 relative single-accordion" wire:key="acc-{{$index}}">
            <livewire:itinerary-accordion :index="$index" :total_itineraries="count($itineraries)" :activeAccordion="$expandItinerary" :durationType="$durationType"
                :title="$itinerary['title']" :description="$itinerary['description']" :day="$itinerary['day']"
                :images="$itinerary['images']" :slide-images="$itinerary['images']" :images_count="$itinerary['images_count']" :meals="$itinerary['meals']"
                :accommodation="$itinerary['accommodation']" :tripType="$tripType" :galleries="$galleries" :itineraryInfos="$itinerary['infos']" :isItineraryInfoEnabled="$isItineraryInfoEnabled"/>
                @if (!$loop->last)
                <div class="border-b border-[rgb(var(--base-color-20))] pt-6"></div>
                @endif
        </div>
        @endforeach
        <style>
        .itineraryAccordion .location-icon::after {
            content: '';
            position: absolute;
            top: 6px;
            width: 20px;
            height: 20px;
            background-color: #ffffff;
            color: rgb(var(--primary-color-100));
            z-index: 1;
            left: -49px;
            -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='24' height='24' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12 12.5C13.6569 12.5 15 11.1569 15 9.5C15 7.84315 13.6569 6.5 12 6.5C10.3431 6.5 9 7.84315 9 9.5C9 11.1569 10.3431 12.5 12 12.5Z' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M12 22C14 18 20 15.4183 20 10C20 5.58172 16.4183 2 12 2C7.58172 2 4 5.58172 4 10C4 15.4183 10 18 12 22Z' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
            mask-image: url("data:image/svg+xml,%3Csvg width='24' height='24' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12 12.5C13.6569 12.5 15 11.1569 15 9.5C15 7.84315 13.6569 6.5 12 6.5C10.3431 6.5 9 7.84315 9 9.5C9 11.1569 10.3431 12.5 12 12.5Z' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M12 22C14 18 20 15.4183 20 10C20 5.58172 16.4183 2 12 2C7.58172 2 4 5.58172 4 10C4 15.4183 10 18 12 22Z' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
            -webkit-mask-repeat: no-repeat;
            mask-repeat: no-repeat;
            -webkit-mask-size: contain;
            mask-size: contain;
        }

        .itineraryAccordion .location-icon::before {
            content: '';
            position: absolute;
            top: 0;
            width: 32px;
            height: 32px;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 9999px;
            background-color: rgb(var(--primary-color-100));
            background-size: contain;
            z-index: 1;
            left: -55px;
        }

        @media (min-width: 1024px) {
            .itineraryAccordion .location-icon::after {
                top: 2px;
                width: 24px;
                height: 24px;
                left: -51px;
            }

            .itineraryAccordion .location-icon::before {
                top: -10px;
                width: 48px;
                height: 48px;
                left: -63px;
            }
        }
        @media (min-width: 768px) {
            .itinerary-infos {
            & > div {
                &:not(:last-child) {
                    padding-right: 24px;
                    border-right: 1px solid rgb(var(--base-color-30));
                }
            }
        }
        }
        .itineraryAccordion .codex-editor__redactor .ce-block:first-child .cdx-block{
            padding-top: 0;
        }
        .itineraryAccordion .codex-editor__redactor .ce-block:last-child .cdx-block{
            padding-bottom: 0;
        }
    </style>
    </div>
    @if($altitudeChart && isset($altitudeChart['altitudeChart']) && !empty($altitudeChart['altitudeChart']) && $altitudeChart['config'] && $altitudeChart['config']['position'] == "below-itinerary" && !empty(array_filter($altitudeChart['altitudeChart'], function($point) { return !empty($point['place']) && !empty($point['y']); })))
    <livewire:altitude-chart :altitudeChart="$altitudeChart" class="mt-8" :chartdesc="$chartdesc"/>
    @endif
</div>
