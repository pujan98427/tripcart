<div class="flex max-[767px]:justify-between text-sm">
    <strong class="font-semibold flex-[0_0_110px] ">Activities:</strong>
    @if(!$showMore)
        <span>
            @foreach ($activities->slice(0,3) as $activity)
                <a href="{{ '/'.$seoActivitySlug.'/'.$activity->slug }}" class="hover:text-primary-100/90">
                    {{ $activity->name }}</a>{{$loop->last ? '' : ', '}}
            @endforeach

            @if ($activities->count() > 3)
                @php
                    $remainingCount = $activities->count()-3;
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
            @foreach ($activities as $activity)
                <a href="{{ '/'.$seoActivitySlug.'/'.$activity->slug }}" class="hover:text-primary-100/90">
                    {{ $activity->name }}</a>{{$loop->last ? '' : ', '}}
            @endforeach
            <button
                class="text-primary-100 hover:text-primary-100/90 font-normal"
                wire:click="setShowMore(false)">
                show less
            </button>
        </span>
    @endif
</div>
