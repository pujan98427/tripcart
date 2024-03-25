<div class="flex max-[767px]:justify-between text-sm">
    @if ($showLabel)
        <strong class="font-semibold flex-[0_0_110px] ">Destinations:</strong>
    @endif
    <span id="destinations-show-less-{{$tripId}}">
            @foreach ($destinations->slice(0,3) as $destination)
            <a href="{{ '/'.$seoDestinationSlug.'/'.$destination->slug }}" class="hover:text-[rgb(var(--primary-color-100))]/90">
                    {{ $destination->name }}</a>{{$loop->last ? '' : ', '}}
        @endforeach

        @if ($destinations->count() > 3)
            @php
                $remainingCount = $destinations->count()-3;
            @endphp
            <button
                class="text-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]/90 font-normal"
                onclick="showMoreDestinations({{$tripId}})">
                    +{{ $remainingCount }} more
                </button>
        @endif
    </span>

    <span id="destinations-show-more-{{$tripId}}" style="display: none;">
            @foreach ($destinations as $destination)
            <a href="{{ '/'.$seoDestinationSlug.'/'.$destination->slug }}" class="hover:text-[rgb(var(--primary-color-100))]/90">
                    {{ $destination->name }}</a>{{$loop->last ? '' : ', '}}

        @endforeach
            <button
                class="text-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]/90 font-normal"
                onclick="showLessDestinations({{$tripId}})">
                show less
            </button>
    </span>

</div>
@push('scripts')
    <script>
        function showMoreDestinations(triId) {
            document.getElementById('destinations-show-more-' + triId).style.display = 'block';
            document.getElementById('destinations-show-less-' + triId).style.display = 'none';
        }

        function showLessDestinations(triId) {
            document.getElementById('destinations-show-more-' + triId).style.display = 'none';
            document.getElementById('destinations-show-less-' + triId).style.display = 'block';
        }
    </script>
@endpush
