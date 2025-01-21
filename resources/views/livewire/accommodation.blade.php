<div class="" x-data="{ accommodationDetailToggle: false }">
    <x-validationError props="accommodation_0"/>
    @error('accommodation')
    <span class="text-red-500 mb-2">{{ $message }}</span>
    @enderror
    <span class="mt-4 inline-flex  flex-wrap relative space-x-2 py-1.5  text-tc_sm  rounded-full  {{$nomadTraveller == 0 ? 'text-secondary-100 bg-secondary-100/10 pl-8 pr-6 font-medium' : 'bg-base-20 pl-12 pr-6'}}">
        @if($nomadTraveller == 0)
            <span class="text-secondary-100 absolute top-2 left-3"><x-svgs.CheckCircleSvg /></span> <span>{{ $translations['Traveller(s) Allocation Complete'] }}!</span>
        @else
            <span class="text-[rgb(var(--base-color-70))]  absolute top-2 left-6 "><x-svgs.AddAccommodationSvg /></span> <span class="text-[rgb(var(--base-color-100))]">{{ $translations['Please choose a room(s) for'] }} <span class="text-[rgb(var(--primary-color-100))] font-bold">{{$travellerCount}} {{ $translations['Travellers'] }}.</span></span>
        @endif
    </span>
    <div
        class="border-b border-[rgb(var(--base-color-30))] my-4 md:my-6"
    ></div>
    @foreach ($tripRooms as $index => $tripRoom)
        <div class="">
            <div
                class="flex items-center max-sm:flex-wrap gap-y-4 gap-x-8 lg:max-xl:gap-x-10 md:gap-x-16 md-lg justify-between"
            >
                <div
                    class="relative sm:max-w-[300px] lg:max-w-[200px] xl:max-w-[300px] w-full"
                >
                    <h3 class="text-tc_sm">{{ $tripRoom["global_room_setting"]["room_type"] }}
                        @if(!empty($tripRoom["global_room_setting"]["long_description"]) && $tripRoom["global_room_setting"]["long_description"] != "null")
                            <span x-on:click="$wire.toggleAccommodationDetail({{ $index }}); accommodationDetailToggle=!accommodationDetailToggle;$wire.showAccommodationDetail = false;" class="text-[rgb(var(--primary-color-100))] transition-all ml-3 align-text-bottom font-medium duration-300 text-tc_xs cursor-pointer underline-offset-4 ease-in-out underline hover:underline-offset-[6px]">{{ $translations['View Details'] }}</span>
                        @endif
                    </h3>
                    <p class="mt-2 text-tc_xs addon-description leading-[1.73]">
                        {{ $tripRoom["global_room_setting"]["description"] }}
                    </p>
                </div>
                <div class="max-sm:flex-1">
                    <strong class="font-semibold text-tc_sm text-[rgb(var(--base-color-100))]">{{$currency.  $tripRoom["price_per_traveller"] }}</strong>
                    <p class="text-tc_xs">{{ $translations['per traveller'] }}</p>
                </div>
                <div
                    class="flex item-center justify-between gap-4 sm:flex-[0_1_128px]"
                >
                    <select aria-label="traveller quantity"
                            id="accommodation_{{$index}}"
                            wire:model="tripRooms.{{ $index }}.travellers_count"
                            wire:change="updateRoomQuantity({{ $index }}, $event.target.value)"
                            data-room-capacity="{{ $tripRoom['global_room_setting']['no_of_guests'] }}"
                            {{ $nomadTraveller == 0 && $tripRoom["travellers_count"] == 0 ? 'disabled' : '' }}
                            class="{{ $nomadTraveller == 0 && $tripRoom["travellers_count"] == 0 ? '!bg-base-10 !cursor-not-allowed' : "" }} sass-ui text-tc_xs border-2 border-[rgb(var(--base-color-30))] pl-4 py-2.5 pr-8 w-full rounded  max-w-[260px]">
                        @foreach($travellers as $quantity => $travellerLabel)
                            @if($quantity > $nomadTraveller && ($quantity > ($tripRoom["travellers_count"] + $nomadTraveller)))
                                <option value="{{ $quantity }}" disabled>{{ $travellerLabel }}</option>
                            @else
                                <option value="{{ $quantity }}">{{ $travellerLabel }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
            </div>

            @if(isset($tripRoom['validation_error_message']) && $tripRoom['validation_error_message'])
                <div
                    class="text-alert-yellow mt-6 bg-alert-yellow/5 text-tc_sm font-medium flex py-4 w-full px-6 gap-4 border border-alert-yellow rounded-xl"
                >
            <span class="">
                <svg
                    width="24"
                    height="25"
                    viewBox="0 0 24 25"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        d="M11.9998 9.91576V13.9158M11.9998 17.9158H12.0098M10.6151 4.80748L2.39019 19.0141C1.93398 19.8021 1.70588 20.1961 1.73959 20.5195C1.769 20.8015 1.91677 21.0578 2.14613 21.2246C2.40908 21.4158 2.86435 21.4158 3.77487 21.4158H20.2246C21.1352 21.4158 21.5904 21.4158 21.8534 21.2246C22.0827 21.0578 22.2305 20.8015 22.2599 20.5195C22.2936 20.1961 22.0655 19.8021 21.6093 19.0141L13.3844 4.80748C12.9299 4.02232 12.7026 3.62973 12.4061 3.49788C12.1474 3.38287 11.8521 3.38287 11.5935 3.49788C11.2969 3.62973 11.0696 4.02232 10.6151 4.80748Z"
                        stroke="#F79009"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
            </span>
                    <span>
                {{ $tripRoom['validation_error_message'] }}
            </span>
                </div>
            @endif
        </div>
        @if (!$loop->last)
            <div
                class="border-b border-[rgb(var(--base-color-30))] my-4 md:my-6"
            ></div>
        @endif
    @endforeach
    <div
        class="fixed z-[99999] bg-base-100/50   inset-0 flex items-center justify-center  "
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        x-show="!$wire.showAccommodationDetail"
    >
        <div
            class="page-loader"
        ></div>
    </div>
    
    <div
        class="fixed z-[99999] top-0 left-0 bottom-0 right-0"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        x-cloak
        x-show="accommodationDetailToggle && $wire.showAccommodationDetail"
    >
        <div
            class="flex justify-center relative z-1 items-center h-full w-full p-4"
        >
            <div
                class="overlay absolute z-0 top-0 left-0 right-0 bottom-0 bg-base-100 opacity-30 h-full"
                x-on:click="accommodationDetailToggle=!accommodationDetailToggle;$wire.dispatch('clearDescription');"
            ></div>

            <div
                class="w-full small-scroll max-w-[832px]  overflow-y-auto max-h-[calc(100vh_-_30px)]"
            >
                <div
                    class="bg-white relative rounded-2xl   pb-20 "
                >
                    <div class="flex items-center px-8 py-6 border-b border-base-30 justify-between z-50 rounded-t-2xl bg-white sticky top-0">
                        <h3 class="text-tc_2xl text-center ">
                            {{ ($tripRooms[$selectedRoomIndex]["global_room_setting"]["room_type"]) ?? "Room" }}
                        </h3>
                        <button
                            class="text-alert-red hover:opacity-70 "
                            x-on:click="accommodationDetailToggle=!accommodationDetailToggle;$wire.dispatch('clearDescription');"
                        >
                            <x-svgs.CrossSvg />
                        </button>

                    </div>
                    <div class="px-8 mt-6 editor-content">
                        <div id="editorjs"></div>
                        <textarea hidden id="blocks">{{ isset($tripRooms[$selectedRoomIndex]["global_room_setting"]["long_description"]) ? json_encode($tripRooms[$selectedRoomIndex]["global_room_setting"]["long_description"]) : "" }}</textarea>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
@push('scripts')

    <script>
        // Call the initializeEditor function
        document.addEventListener('DOMContentLoaded', () => {
            Livewire.on('accommodationDetailToggleEvent', (data) => {
                reInitializeEditor(data[0]);
            });

            Livewire.on('clearDescription', () => {
                if(document.getElementById('editorjs').innerHTML){
                    document.getElementById('editorjs').innerHTML = '';
                }
            });
        });
    </script>
@endpush
