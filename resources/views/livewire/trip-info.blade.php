@php
    $shouldShow = isset($tripInfos) && $tripInfos && count($tripInfos) > 0;
    $gridClasses = "bg-base-10 trip-info border border-[rgb(var(--base-color-30))] py-6 px-6 lg:px-8 lg:py-10 rounded-3xl grid grid-cols-2 md:grid-cols-3 gap-10 mt-8";
    $displayIndex = 0;
@endphp

<div x-data="{ showAll: false }" class="{{ $gridClasses }} {{ $shouldShow ? '' : 'hidden' }}">
    {{-- Trip Info Items --}}
    @foreach ($tripInfos as $index => $tripInfo)
        @if ($tripInfo["value"])
            @if ($tripInfo["name"] == "Duration" && $tripType == "single day")
                @if ($hours || $minutes)
                    <x-trip-info-item 
                        :tripInfo="$tripInfo"
                        :hours="$hours"
                        :minutes="$minutes"
                        :translations="$translations"
                        :index="$displayIndex"
                    />
                    @php $displayIndex++; @endphp
                @endif
            @else
                <x-trip-info-item 
                    :tripInfo="$tripInfo"
                    :translations="$translations"
                    :index="$displayIndex"
                />
                @php $displayIndex++; @endphp
            @endif
        @endif
    @endforeach

    {{-- Custom Categories --}}
    @if (isset($customCategory) && !empty($customCategory))
        @foreach ($customCategory as $category)
            @if (isset($category['subcategories']) && !empty($category['subcategories']))
                <x-custom-category-item 
                    :category="$category"
                    :translations="$translations"
                />
            @endif
        @endforeach
    @endif
</div>

@push('styles')
<style>
    .animate-item {
        opacity: 0;
        transform: translateY(10px);
        transition: all 0.3s ease;
    }
    .animate-item.visible {
        opacity: 1;
        transform: translateY(0);
    }
    .info-section {
        transition: opacity 0.3s ease;
    }
    .info-section.hidden {
        opacity: 0;
        display: none;
    }
</style>
@endpush

@push('scripts')
<script>
    const TripInfoManager = {
        toggleInfo(button, showMore) {
            const wrapper = button.closest('.info-section');
            const parentContainer = wrapper.parentElement;
            const lessSection = parentContainer.querySelector('.info-show-less');
            const moreSection = parentContainer.querySelector('.info-show-more');

            this.animateTransition(showMore ? lessSection : moreSection, showMore ? moreSection : lessSection);
        },

        animateTransition(hideSection, showSection) {
            // Hide current section
            hideSection.style.opacity = '0';
            hideSection.querySelectorAll('.animate-item').forEach(item => item.classList.remove('visible'));

            setTimeout(() => {
                hideSection.style.display = 'none';
                showSection.style.display = 'inline';

                // Show new section with animation
                setTimeout(() => {
                    showSection.style.opacity = '1';
                    this.animateItems(showSection);
                }, 50);
            }, 100);
        },

        animateItems(container) {
            const items = container.querySelectorAll('.animate-item');
            items.forEach((item, index) => {
                setTimeout(() => item.classList.add('visible'), index * 50);
            });
        },

        init() {
            document.querySelectorAll('.info-show-less').forEach(section => this.animateItems(section));
        }
    };

    document.addEventListener('DOMContentLoaded', () => TripInfoManager.init());
</script>
@endpush