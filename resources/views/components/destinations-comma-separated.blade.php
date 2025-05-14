@props(['destinations', 'tripId', 'showLabel' => true, 'showMore' => true, 'class' => ''])

<script>
    document.addEventListener('DOMContentLoaded', function() {
        window.animateItems = function(container) {
            const items = container.querySelectorAll('.animate-item');
            items.forEach((item, index) => {
                item.classList.remove('visible');
                setTimeout(() => {
                    item.classList.add('visible');
                }, index * 50);
            });
        }

        window.showMoreDestinations = function(triId) {
            const moreContainer = document.getElementById('destinations-show-more-' + triId);
            const lessContainer = document.getElementById('destinations-show-less-' + triId);
            
            moreContainer.style.display = 'block';
            lessContainer.style.display = 'none';
            
            // Trigger animation after display is changed
            setTimeout(() => {
                window.animateItems(moreContainer);
            }, 50);
        }

        window.showLessDestinations = function(triId) {
            const moreContainer = document.getElementById('destinations-show-more-' + triId);
            const lessContainer = document.getElementById('destinations-show-less-' + triId);
            
            moreContainer.style.display = 'none';
            lessContainer.style.display = 'block';
            
            // Trigger animation after display is changed
            setTimeout(() => {
                window.animateItems(lessContainer);
            }, 50);
        }
    });
</script>

<div class="flex max-[991px]:justify-between md:items-baseline dest-list {{$class}}" >
 
<style>
    .animate-item {
        opacity: 0;
        transform: translateY(10px);
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .animate-item.visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>

    @if ($showLabel)
        <strong class="font-semibold title flex-[0_0_110px]">{{ $translations['Destinations'] }}:</strong>
    @endif
    <span class="dest-list-wrapper" id="destinations-show-less-{{$tripId}}">
        @foreach ($destinations->slice(0,2) as $destination)
            <a href='{{ trailSlash($destination->url) }}' aria-label="link" class="animate-item visible hover:text-[rgb(var(--primary-color-100))]">
                {{ $destination->name }}</a>{{$loop->last ? '' : ', '}}
        @endforeach

        @if ($destinations->count() > 2)
            @php
                $remainingCount = $destinations->count()-2;
            @endphp
            <button
                type="button"
                class="admin text-[rgb(var(--primary-color-100))] hover:text-[rgba(var(--primary-color-100),0.9)] font-normal"
                onclick="showMoreDestinations({{$tripId}})">
                    +{{ $remainingCount }} {{ $translations['more'] }}
            </button>
        @endif
    </span>

    <span class="dest-list-wrapper" id="destinations-show-more-{{$tripId}}" style="display: none;">
        @foreach ($destinations as $destination)
            <a href='{{ trailSlash($destination->url) }}' aria-label="link" class="animate-item hover:text-[rgb(var(--primary-color-100))]">
                {{ $destination->name }}</a>{{$loop->last ? '' : ', '}}
        @endforeach
        <button
            type="button"
            class="admin text-[rgb(var(--primary-color-100))] hover:text-[rgba(var(--primary-color-100),0.9)] font-normal"
            onclick="showLessDestinations({{$tripId}})">
            {{ $translations['show less'] }}
        </button>
    </span>
</div>


