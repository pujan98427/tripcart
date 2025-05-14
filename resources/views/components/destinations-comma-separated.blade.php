<div class="flex max-[991px]:justify-between md:items-baseline dest-list {{$class}}">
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
            class="admin text-[rgb(var(--primary-color-100))] hover:text-[rgba(var(--primary-color-100),0.9)] font-normal"
            onclick="showLessDestinations({{$tripId}})">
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

    function showMoreDestinations(triId) {
        const moreContainer = document.getElementById('destinations-show-more-' + triId);
        const lessContainer = document.getElementById('destinations-show-less-' + triId);
        
        moreContainer.style.display = 'block';
        lessContainer.style.display = 'none';
        
        // Trigger animation after display is changed
        setTimeout(() => {
            animateItems(moreContainer);
        }, 50);
    }

    function showLessDestinations(triId) {
        const moreContainer = document.getElementById('destinations-show-more-' + triId);
        const lessContainer = document.getElementById('destinations-show-less-' + triId);
        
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
