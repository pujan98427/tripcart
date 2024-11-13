<div class="">
    <x-validationError props="accommodation_0"/>
    @error('accommodation')
    <span class="text-red-500 mb-2">{{ $message }}</span>
    @enderror
    <p class="mt-2">
        Please choose a room for <span class="text-primary-100 font-bold">{{$travellerCount}} travellers</span>.
    </p>
    <div
        class="border-b border-[rgb(var(--base-color-30))] my-4 md:my-6"
    ></div>
    @foreach ($tripRooms as $index => $tripRoom)
        <div class="">
            <div
                class="flex items-center max-sm:flex-wrap gap-y-4 gap-x-8 lg:max-xl:gap-x-10 md:gap-x-16 md-lg justify-between"
            >
                <div
                    class="relative sm:max-w-[300px] lg:max-w-[200px] xl:max-w-[300px] max-sm:w-full"
                >
                    <h3 class="text-tc_sm">{{ $tripRoom["global_room_setting"]["room_type"] }}</h3>
                    <p class="mt-2 text-tc_sm addon-description leading-[1.73]">
                        {{ $tripRoom["global_room_setting"]["description"] }}
                    </p>
                </div>
                <div class="max-sm:flex-1">
                    <strong class="font-semibold text-tc_sm">{{$currency.  $tripRoom["price"] }}</strong>
                    <p class="text-tc_sm">per room</p>
                </div>
                <div
                    class="flex item-center justify-between gap-4 sm:flex-[0_1_128px]"
                >
{{--                    <input--}}
{{--                        id="accommodation_{{$index}}"--}}
{{--                        wire:model="tripRooms.{{ $index }}.quantity"--}}
{{--                        data-room-capacity="{{ $tripRoom['global_room_setting']['no_of_guests'] }}"--}}
{{--                        wire:change="updateRoomQuantity({{ $index }}, $event.target.value)"--}}
{{--                        {{!($tripRoom['enabled']) ? 'disabled' : ''}}--}}
{{--                        type="number"--}}
{{--                        class="max-w-32 sm:max-w-none rounded-xl shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] sm:w-full text-tc_xs text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] py-2.5 px-4"--}}
{{--                        min="0"--}}
{{--                        max="{{$travellerCount}}"--}}
{{--                    />--}}
                    <select aria-label="trip sorting"
                            id="accommodation_{{$index}}"
                            wire:model="tripRooms.{{ $index }}.travellers_count"
                            wire:change="updateRoomQuantity({{ $index }}, $event.target.value)"
                            class="sass-ui text-tc_xs border border-[rgb(var(--base-color-30))] pl-4 py-2.5 pr-8 w-full rounded-xl hidden min-[1201px]:block max-w-[260px]">
                        @foreach($travellerQuantities as $quantity => $travellerQuantityLabel)
                            @if($quantity > $nomadTraveller)
                                <option value="{{ $quantity }}" disabled>
                            @else
                                <option value="{{ $quantity }}">
                            @endif
                            {{ $travellerQuantityLabel }}
                            </option>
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
</div>
