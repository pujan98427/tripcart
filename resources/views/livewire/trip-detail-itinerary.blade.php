<div x-data="{ expand_all_itinerary: true }">
    <div class="flex items-center justify-between mb-10">
        <h2 class="text-5xl itinerary-title ">{{ $tripItineraryTitle }}</h2>
        <div class="flex items-center gap-2 itinerary-btn">
            <span class="[rgb(var(--base-color-80))] expand-btn text-sm font-medium whitespace-nowrap" @click="expand_all_itinerary = !expand_all_itinerary">Expand all</span>
{{--            <livewire:switch-toggle :component="'itinerary'"/>--}}
        </div>
    </div>

    <div
        class="space-y-4  itineraryAccordion [&>*:not(:last-child)]:before:content-[''] [&>*:not(:last-child)]:before:absolute [&>*:not(:last-child)]:before:top-[12pz] [&>*:not(:last-child)]:before:h-[calc(100%_+_10px)] [&>*:not(:last-child)]:before:border-l [&>*:not(:last-child)]:before:border-dashed [&>*:not(:last-child)]:before:border-[rgb(var(--base-color-30))] [&>*:not(:last-child)]:before:w-[1px] [&>*:not(:last-child)]:before:left-[24px]">
        @foreach($itineraries as $index => $itinerary)
        <div class="pl-16 relative single-accordion" wire:key="acc-{{$index}}">
            <livewire:itinerary-accordion :index="$index" :total_itineraries="count($itineraries)" :activeAccordion="$expandItinerary" :durationType="$durationType" 
                :title="$itinerary['title']" :description="$itinerary['description']" :day="$itinerary['day']"
                :images="$itinerary['images']" :images_count="$itinerary['images_count']" :meals="$itinerary['meals']"
                :accommodation="$itinerary['accommodation']" :galleries="$galleries"/>
                @if (!$loop->last)
                <div class="border-b border-[rgb(var(--base-color-20))] pt-4"></div>
                @endif
        </div>
        @endforeach
    </div>

</div>