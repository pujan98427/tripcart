@props(['category', 'translations'])

<div class="flex gap-3 tripInfo-item flex-[1_0_30%] transition-all duration-300 ease-in">
    <div class="text-[rgb(var(--base-color-60))]">
        @if ($category['iconDetails'])
            <svg width="18" height="18" viewBox="{{ $category['iconDetails']['viewBox'] }}" fill="currentcolor">
                <path d="{{ $category['iconDetails']['path'] }}" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        @endif
    </div>
    <div class="inline-flex flex-col">
        <strong class="text-[rgb(var(--base-color-100))] text-tc_xs title">
            {{ $category['title'] }}
        </strong>
        <div class="text-[rgb(var(--base-color-80))] text-tc_sm mt-0.5 value">
            {{-- Show Less Section --}}
            <span class="info-section info-show-less">
                @foreach (array_slice($category['subcategories'], 0, 3) as $subCategory)
                    <span class="inline-block animate-item">
                        {{ $subCategory['name'] }}
                        @if (!$loop->last), @endif
                    </span>
                @endforeach

                @if (count($category['subcategories']) > 3)
                    @php
                        $remainingCount = count($category['subcategories']) - 3;
                    @endphp
                    <button class="show-more-btn text-[rgb(var(--primary-color-100))] inline-block text-tc_sm hover:text-[rgba(var(--primary-color-100),0.9)] font-normal transition-colors duration-200"
                            onclick="TripInfoManager.toggleInfo(this, true)">
                        +{{ $remainingCount }}
                        {{ $translations['more'] }}
                    </button>
                @endif
            </span>

            {{-- Show More Section --}}
            <span class="info-section info-show-more hidden">
                @foreach ($category['subcategories'] as $subCategory)
                    <span class="inline-block animate-item">
                        {{ $subCategory['name'] }}
                        @if (!$loop->last), @endif
                    </span>
                @endforeach

                <button class="show-less-btn text-[rgb(var(--primary-color-100))] inline-block text-tc_sm hover:text-[rgba(var(--primary-color-100),0.9)] font-normal transition-colors duration-200"
                        onclick="TripInfoManager.toggleInfo(this, false)">
                    {{ $translations['show-less'] }}
                </button>
            </span>
        </div>
    </div>
</div> 