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
                <div class="border-b border-[rgb(var(--base-color-20))] pt-4"></div>
                @endif
        </div>
        @endforeach
       
    </div>
    @if($altitudeChart && isset($altitudeChart['altitudeChart']) && !empty($altitudeChart['altitudeChart']) && $altitudeChart['config'] && $altitudeChart['config']['position'] == "below-itinerary" && !empty(array_filter($altitudeChart['altitudeChart'], function($point) { return !empty($point['place']) && !empty($point['y']); })))
    <livewire:altitude-chart :altitudeChart="$altitudeChart" class="mt-8"/>
    @endif
</div>
