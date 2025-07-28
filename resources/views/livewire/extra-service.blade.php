<div>
        @foreach($extraServices as $key => $extraService)
            @if(!$extraService->extra_service_items->isempty())
                <livewire:extra-service-item :extraService="$extraService" :extra_service_items="$extraService->extra_service_items" :currency="$currency" :oldData="$oldData" :loopIndex="$key" />
                @if(!$loop->last)
                    <div class="border-b border-[rgb(var(--base-color-30))]  my-4 md:my-6 "></div>
                @endif
            @endif
        @endforeach
</div>
<script>
    document.addEventListener('input', function(event) {
        if (event.target.classList.contains('extra-service-quantity')) {
            let value = parseInt(event.target.value, 10);
            if (value >= 100) {
                event.target.value = 100;
            }
            
            // Disable the "Book Now" button when quantity changes
            if (window.updateAlpineState) {
                window.updateAlpineState(true);
            }
        }
    });
    
    // Listen for Livewire events to re-enable the button
    document.addEventListener('livewire:load', function () {
        Livewire.on('payingAmount', function(total) {
            // Re-enable the button when calculations are complete
            if (window.updateAlpineState) {
                window.updateAlpineState(false);
            }
        });
    });
</script>