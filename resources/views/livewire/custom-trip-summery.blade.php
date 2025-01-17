<div
    class="flex-[0_0_380px] sticky top-8 space-y-6"
    x-data="{ customDetailToggle: false }"
>
    <div
        class="bg-[rgb(var(--white-color))] shadow-6 px-6 py-4 border border-[rgb(var(--base-color-30))] rounded-2xl"
    >
        <h3 class="flex-1 text-tc_sm">
            @if ($type == "custom-booking")
            {{ $detail->trip->name }}
            @else
            {{ $detail->title }}
            @endif
        </h3>
        <span
            x-on:click="customDetailToggle=!customDetailToggle"
            class="text-[rgb(var(--primary-color-100))] transition-all mt-1 inline-block font-medium duration-300 text-tc_xs cursor-pointer underline-offset-4 ease-in-out underline hover:underline-offset-[6px]"
        >
            View Details
        </span>

        <div class="border-b border-[rgb(var(--base-color-30))] my-3"></div>
        @if ($type == "custom-booking")
            <div class="space-y-1.5">
                @if ($detail->trip->duration_value_day || ($detail->trip->type == "single day" && ($detail->trip->hours || $detail->trip->minutes)))
                    <div class="flex items-center gap-4 text-tc_xs lg:gap-12">
                        <label class="max-w-[130px] w-full" for="">
                            Duration:
                        </label>
                        <span
                            class="flex-1 font-semibold text-[rgb(var(--base-color-100))]"
                        >
                            @if ($detail->trip->type == "single day")
                                {{ $detail->trip->hours ? $detail->trip->hours. "hrs" : "" }}
                                {{ $detail->trip->minutes ? $detail->trip->minutes. "min" : "" }}
                            @else
                                {{ $detail->trip->duration_value_day }}
                                {{ $detail->trip->duration_value_day > 1 ? $translations["Days"] : $translations["Day"] }}
                            @endif
                        </span>
                    </div>
                @endif
                @if($detail->duration)
                <div class="flex items-center text-tc_xs gap-4 lg:gap-12">
                    <label class="max-w-[130px] w-full" for="">Duration:</label>
                    <span
                        class="flex-1 font-semibold text-[rgb(var(--base-color-100))]"
                    >
                        {{ $detail->duration }}
                        {{ $detail->duration == 1 ? "Day" : "Days" }}
                    </span>
                </div>
                @endif
                @if($detail->start_at)
                <div class="flex items-center text-tc_xs gap-4 lg:gap-12">
                    <label class="max-w-[130px] w-full" for="">
                        {{ $translations['Starts on'] }}:
                    </label>
                    <span
                        class="flex-1 font-semibold text-[rgb(var(--base-color-100))]"
                    >
                    {{\Carbon\Carbon::createFromFormat('Y-m-d', $detail->start_at)->format('d M, Y')}}
                    </span>
                </div>
                @endif
                @if($detail->end_at)
                <div class="flex items-center gap-4 text-tc_xs lg:gap-12">
                    <label class="max-w-[130px] w-full" for="">{{ $translations['Ends on'] }}:</label>
                    <span
                        class="flex-1 font-semibold text-[rgb(var(--base-color-100))]"
                    >
                    {{\Carbon\Carbon::createFromFormat('Y-m-d', $detail->end_at)->format('d M, Y')}}
                    </span>
                </div>
                @endif
                @if($detail->time)
                <div class="flex items-center gap-4 text-tc_xs lg:gap-12">
                    <label class="max-w-[130px] w-full" for="">{{ $translations['Time'] }}:</label>
                    <span
                        class="flex-1 font-semibold text-[rgb(var(--base-color-100))]"
                    >
                    {{\Carbon\Carbon::createFromFormat('H:i:s', $detail->time)->format('h:i A')}}
                    </span>
                </div>
                @endif
                <div class="flex items-center gap-4 text-tc_xs lg:gap-12">
                    <label class="max-w-[130px] w-full" for="">
                        No. of Travelers:
                    </label>
                    <span
                        class="flex-1 font-semibold text-[rgb(var(--base-color-100))]"
                        id="total-traveller"
                    >
                        {{ $detail->traveler_size }}
                    </span>
                </div>
            </div>
        @endif
    </div>
    <div
        class="bg-[rgb(var(--white-color))] shadow-6 px-6 py-4 border border-[rgb(var(--base-color-30))] rounded-2xl"
    >
        <div class="space-y-2">
            <h4 class="text-tc_base">Price Details</h4>
            @if ($type == "custom-booking")
                <div class="space-y-1">
                    <label
                        class="text-tc_sm font-semibold block text-[rgb(var(--base-color-100))]"
                    >
                        Traveler(s):
                    </label>

                    <label
                        class="block align-middle w-full leading-[1.5] space-y-1"
                        for=""
                    >
                        <div class="flex justify-between items-center gap-4">
                            <div class="text-tc_xs">
                                <div>
                                    <span>Adult:</span>
                                    <span>{{ $detail->traveler_size }}</span>
                                    x {{ $currency }}{{ $detail->rate }}
                                </div>
                            </div>
                            <span
                                class="font-semibold whitespace-nowrap text-tc_xs text-[rgb(var(--base-color-100))]"
                            >
                                {{ $currency }}{{ $detail->price }}
                            </span>
                        </div>
                    </label>
                </div>
            @endif
        </div>
        <div class="border-b border-[rgb(var(--base-color-30))] my-3"></div>
        <div class="flex justify-between gap-4">
            <label
                class="text-tc_lg text-[rgb(var(--base-color-100))] font-semibold"
                for=""
            >
                Total
            </label>
            <span
                class="font-semibold text-[rgb(var(--base-color-100))] text-tc_lg"
            >
                {{ $currency }}{{ $detail->price }}
            </span>
        </div>
    </div>

    <div
        class="fixed z-[99999] -top-6 left-0 bottom-0 right-0"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        x-cloak
        x-show="customDetailToggle"
    >
        <div
            class="flex justify-center relative z-1 items-center h-full w-full"
        >
            <div
                class="overlay absolute z-0 inset-0 bg-base-100 opacity-30 h-full"
                x-on:click="customDetailToggle=!customDetailToggle"
            ></div>

            <div
                class="w-full small-scroll max-w-[832px] overflow-y-auto max-h-[calc(100vh_-_30px)]"
            >
                <div class="bg-white relative rounded-2xl pb-20">
                    <div
                        class="flex items-center px-8 py-6 border-b border-base-30 justify-between z-50 rounded-t-2xl bg-white sticky top-0"
                    >
                        <h3 class="text-tc_2xl text-center">
                            {{ $detail->title }}
                        </h3>
                        <button
                            class="text-alert-red hover:opacity-70"
                            x-on:click="customDetailToggle=!customDetailToggle"
                        >
                            <x-svgs.CrossSvg />
                        </button>
                    </div>
                    <div class="px-8 mt-6 editor-content">
                        @if ($detail->description)
                            <div id="editorjs">
                                {{ $detail->description->blocks[0]->data->text }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
