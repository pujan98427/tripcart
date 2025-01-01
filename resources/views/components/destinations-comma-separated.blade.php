

<div class="flex max-[767px]:justify-between md:items-baseline  dest-list {{$class}} "  x-data="{showMoreData: false}"  x-cloak>
    @if ($showLabel)
        <strong class="font-semibold   flex-[0_0_110px] ">{{ $translations['Destinations'] }}:</strong>
    @endif
    <div    id="destinations-show-less-{{$tripId}}" x-show="!showMoreData" >
            @foreach (collect($destinations)->slice(0,2) as $destination)
            <a href="{{ isset($destination['url'])?trailSlash($destination['url']):'' }}" aria-label="link"  class=" hover:text-[rgb(var(--primary-color-100))]">
                    {{ $destination['name'] }}</a>{{$loop->last ? '' : ', '}}
        @endforeach

        @if (collect($destinations)->count() > 2)
            @php
                $remainingCount = collect($destinations)->count()-2;
            @endphp
            <span
                class="admin cursor-pointer text-[rgb(var(--primary-color-100))] inline-block hover:text-[rgba(var(--primary-color-100),0.9)] font-normal"
                x-on:click="showMoreData = !showMoreData">
                    +{{ $remainingCount }} {{ $translations['more'] }}
                </span>
        @endif
    </div>

    <div  id="destinations-show-more-{{$tripId}}" x-show='showMoreData'
    >
            @foreach ($destinations as $destination)
            <a href="{{ isset($destination['url'])?trailSlash($destination['url']):'' }}" aria-label="link"   class=" hover:text-[rgb(var(--primary-color-100))]">
                    {{ $destination['name'] }}</a>{{$loop->last ? '' : ', '}}
        @endforeach
            <span
                class="admin  cursor-pointer  text-[rgb(var(--primary-color-100))] hover:text-[rgba(var(--primary-color-100),0.9)]  font-normal"
                x-on:click="showMoreData = !showMoreData">
                {{ $translations['show less'] }}
            </span>
    </div>
</div>

