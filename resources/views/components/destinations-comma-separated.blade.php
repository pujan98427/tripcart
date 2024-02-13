<div class="flex max-[767px]:justify-between text-sm">
    <strong class="font-semibold flex-[0_0_110px] ">Destinations:</strong>
    @if(!$showMore)
        <span>
            @foreach ($destinations->slice(0,3) as $destination)
                <a href="{{ '/'.$seoDestinationSlug.'/'.$destination->slug }}" class="hover:text-primary-100/90">
                    {{ $destination->name }}</a>{{$loop->last ? '' : ', '}}
            @endforeach

            @if ($destinations->count() > 3)
                @php
                    $remainingCount = $destinations->count()-3;
                @endphp
                <button
                    class="text-primary-100 hover:text-primary-100/90 font-normal"
                    wire:click="setShowMore(true)">
                    +{{ $remainingCount }} more
                </button>
            @endif
        </span>
    @endif
    @if($showMore)
        <span>
            @foreach ($destinations as $destination)
                <a href="{{ '/'.$seoDestinationSlug.'/'.$destination->slug }}" class="hover:text-primary-100/90">
                    {{ $destination->name }}</a>{{$loop->last ? '' : ', '}}

            @endforeach
            <button
                class="text-primary-100 hover:text-primary-100/90 font-normal"
                wire:click="setShowMore(false)">
                show less
            </button>
        </span>
    @endif
</div>
