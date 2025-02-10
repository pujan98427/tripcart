<div x-data="reviewTab" x-init="init">
    <div>
        <div class="border-b border-[rgb(var(--base-color-20))]">
            <nav aria-label="review-tabs" class="-mb-px flex justify-center">
                @foreach($selectedReviews as $index => $review)
                    <button 
                        class="inline-flex items-center border-b px-4 sm:px-16 py-3 text-sm font-semibold capitalize"
                        :class="{
                            'tab': true,
                            'tab-active text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] border-b-2': selectedTab === {{ $index }},
                            'border-transparent hover:border-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]': selectedTab !== {{ $index }}
                        }"
                        @click="selectTab({{ $index }})"
                    >
                        {{ $review }}
                    </button>
                @endforeach
            </nav>
        </div>

        <div class="pt-7 lg:pt-12 container-1320 mx-auto">
            <div wire:transition.scale.90.origin.center.top.duration.500ms>                
                <livewire:custom-review :selected-review="$selectedReviews[0]" x-bind:selected-review="$selectedReviews[selectedTab]" />
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('reviewTab', () => ({
        selectedTab: 0,
        
        init() {
            // Initialize component
        },

        selectTab(index) {
            this.selectedTab = index;
            console.log(this.selectedTab);
            
            this.$wire.$refresh();
        }
    }));
});
</script>
@endpush