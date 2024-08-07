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
