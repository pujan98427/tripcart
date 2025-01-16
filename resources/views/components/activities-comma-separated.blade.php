<div class="flex max-[767px]:justify-between activities text-tc_xs">
    <strong class="font-semibold title  flex-[0_0_110px] ">{{ $translations['Activities'] }}:</strong>
    <span class="act-list-wrapper" id="activities-show-less-{{$tripId}}">
            @foreach ($activities->slice(0,2) as $activity)
            <a href='{{ "/$seoActivitySlug/$activity->slug/" }}' aria-label="link" class="hover:text-[rgba(var(--primary-color-100),0.9)]">
                    {{ $activity->name }}</a>{{$loop->last ? '' : ', '}}
        @endforeach

        @if ($activities->count() > 2)
            @php
                $remainingCount = $activities->count()-2;
            @endphp
            <button
                class="admin text-[rgb(var(--primary-color-100))] hover:text-[rgba(var(--primary-color-100),0.9)] font-normal"
                onclick="showMoreActivities({{$tripId}})">
                    +{{ $remainingCount }} {{ $translations['more'] }}
                </button>
        @endif
    </span>

    <span class="act-list-wrapper" id="activities-show-more-{{$tripId}}" style="display: none;">
            @foreach ($activities as $activity)
            <a href='{{ "/$seoActivitySlug/$activity->slug/" }}' aria-label="link" class="hover:text-[rgba(var(--primary-color-100),0.9)]">
                    {{ $activity->name }}</a>{{$loop->last ? '' : ', '}}
        @endforeach
            <button
                class="admin text-[rgb(var(--primary-color-100))] hover:text-[rgba(var(--primary-color-100),0.9)] font-normal"
                onclick="showLessActivities({{$tripId}})">
                {{ $translations['show less'] }}
            </button>
    </span>

</div>
@push('scripts')
    <script>
        function showMoreActivities(triId) {
            document.getElementById('activities-show-more-' + triId).style.display = 'block';
            document.getElementById('activities-show-less-' + triId).style.display = 'none';
        }

        function showLessActivities(triId) {
            document.getElementById('activities-show-more-' + triId).style.display = 'none';
            document.getElementById('activities-show-less-' + triId).style.display = 'block';
        }
    </script>
@endpush
