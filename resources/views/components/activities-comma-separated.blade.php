<div class="flex max-[991px]:justify-between activities text-tc_xs">
    <strong class="font-semibold title  flex-[0_0_110px] ">{{ $translations['Activities'] }}:</strong>
    <span class="act-list-wrapper" id="activities-show-less-{{$tripId}}">
            @foreach ($activities->slice(0,2) as $activity)
            <a href='{{ "/$seoActivitySlug/$activity->slug/" }}' aria-label="link" class="animate-item visible hover:text-[rgba(var(--primary-color-100),0.9)]">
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
            <a href='{{ "/$seoActivitySlug/$activity->slug/" }}' aria-label="link" class="animate-item hover:text-[rgba(var(--primary-color-100),0.9)]">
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
        function animateItems(container) {
            const items = container.querySelectorAll('.animate-item');
            items.forEach((item, index) => {
                item.classList.remove('visible');
                setTimeout(() => {
                    item.classList.add('visible');
                }, index * 50);
            });
        }

        function showMoreActivities(triId) {
            const moreContainer = document.getElementById('activities-show-more-' + triId);
            const lessContainer = document.getElementById('activities-show-less-' + triId);
            
            moreContainer.style.display = 'block';
            lessContainer.style.display = 'none';
            
            // Trigger animation after display is changed
            setTimeout(() => {
                animateItems(moreContainer);
            }, 50);
        }

        function showLessActivities(triId) {
            const moreContainer = document.getElementById('activities-show-more-' + triId);
            const lessContainer = document.getElementById('activities-show-less-' + triId);
            
            moreContainer.style.display = 'none';
            lessContainer.style.display = 'block';
            
            // Trigger animation after display is changed
            setTimeout(() => {
                animateItems(lessContainer);
            }, 50);
        }
    </script>
@endpush

@push('styles')
<style>
    .animate-item {
        opacity: 0;
        transform: translateY(10px);
        transition: opacity 0.3s ease, transform 0.3s ease;
    }

    .animate-item.visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>
@endpush
