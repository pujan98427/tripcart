

<div class="flex max-[767px]:justify-between md:items-baseline  dest-list {{$class}} "  x-data="{showMoreData: false}"  x-cloak>
    @if ($showLabel)
        <strong class="font-semibold title  flex-[0_0_110px] ">{{ $translations['Destinations'] }}:</strong>
    @endif
    <div id="destinations-show-less-{{$tripId}}" class="dest-list-wrapper" x-show="!showMoreData" >
        @foreach ($destinations->slice(0,2) as $destination)
            <a href='{{ trailSlash($destination->url) }}' aria-label="link"  class=" hover:text-[rgb(var(--primary-color-100))]">
                {{ $destination->name }}</a>{{$loop->last ? '' : ', '}}
        @endforeach

        @if ($destinations->count() > 2)
            @php
                $remainingCount = $destinations->count()-2;
            @endphp
            <span
                class="admin cursor-pointer text-[rgb(var(--primary-color-100))] inline-block hover:text-[rgba(var(--primary-color-100),0.9)] font-normal"
                x-on:click="showMoreData = !showMoreData">
                    +{{ $remainingCount }} {{ $translations['more'] }}
                </span>
        @endif
    </div>

    <div  id="destinations-show-more-{{$tripId}}" class="dest-list-wrapper" x-show='showMoreData'
    >
        @foreach ($destinations as $destination)
            <a href='{{ trailSlash($destination->url) }}' aria-label="link"   class=" hover:text-[rgb(var(--primary-color-100))]">
                {{ $destination->name }}</a>{{$loop->last ? '' : ', '}}
        @endforeach
        <span
            class="admin  cursor-pointer  text-[rgb(var(--primary-color-100))] hover:text-[rgba(var(--primary-color-100),0.9)]  font-normal"
            x-on:click="showMoreData = !showMoreData">
                {{ $translations['show less'] }}
            </span>
    </div>
</div>
