<div>
        @foreach($extraServices as $key => $extraService)
            @if(!$extraService->extra_service_items->isempty())
                <livewire:extra-service-item :extra_service_items="$extraService->extra_service_items" :currency="$currency" />
                @if(!$loop->last)
                    <div class="border-b border-base-30 my-4"></div>
                @endif
            @endif
        @endforeach
</div>
