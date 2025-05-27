@props(['categories', 'tripId'])

@php
    $groupedCategories = $categories->groupBy('customTourCategory.title');
@endphp

@foreach($groupedCategories as $categoryTitle => $categoryItems)
    <div class="flex max-[991px]:justify-between custom-category-wrapper text-tc_xs">
        <strong class="font-semibold title flex-[0_0_110px]">{{ $categoryTitle }}:</strong>
        <span class="category-list-wrapper" id="category-show-less-{{$tripId}}-{{ Str::slug($categoryTitle) }}">
            @foreach ($categoryItems->slice(0,2) as $item)
                <span class="animate-item visible">
                    {{ $item->title }}</span>{{$loop->last ? '' : ', '}}
            @endforeach

            @if ($categoryItems->count() > 2)
                @php
                    $remainingCount = $categoryItems->count()-2;
                @endphp
                <button
                    class="admin text-[rgb(var(--primary-color-100))] hover:text-[rgba(var(--primary-color-100),0.9)] font-normal"
                    onclick="showMoreCategories('{{$tripId}}-{{ Str::slug($categoryTitle) }}')">
                    +{{ $remainingCount }} {{ $translations['more'] }}
                </button>
            @endif
        </span>

        <span class="category-list-wrapper" id="category-show-more-{{$tripId}}-{{ Str::slug($categoryTitle) }}" style="display: none;">
            @foreach ($categoryItems as $item)
                <span class="animate-item">
                    {{ $item->title }}</span>{{$loop->last ? '' : ', '}}
            @endforeach
            <button
                class="admin text-[rgb(var(--primary-color-100))] hover:text-[rgba(var(--primary-color-100),0.9)] font-normal"
                onclick="showLessCategories('{{$tripId}}-{{ Str::slug($categoryTitle) }}')">
                {{ $translations['show less'] }}
            </button>
        </span>
    </div>
@endforeach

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

        function showMoreCategories(id) {
            const moreContainer = document.getElementById('category-show-more-' + id);
            const lessContainer = document.getElementById('category-show-less-' + id);
            
            moreContainer.style.display = 'block';
            lessContainer.style.display = 'none';
            
            // Trigger animation after display is changed
            setTimeout(() => {
                animateItems(moreContainer);
            }, 50);
        }

        function showLessCategories(id) {
            const moreContainer = document.getElementById('category-show-more-' + id);
            const lessContainer = document.getElementById('category-show-less-' + id);
            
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
