<div
    class="bg-base-10 trip-info border border-[rgb(var(--base-color-30))] py-6 px-6 lg:px-8 lg:py-10 rounded-3xl grid grid-cols-2 md:grid-cols-3 gap-10 mt-8 {{ count($tripInfos) > 0 ? "" : "hidden" }}"
>
    @foreach ($tripInfos as $tripInfo)
        @if ($tripInfo['value'])
            @if(($tripInfo['name'] == 'Duration' && $tripType == 'single day'))
                <div class="flex gap-3  tripInfo-item ">
                    <div class="text-[rgb(var(--base-color-60))]">
                        @if ($tripInfo["slug"] == "difficulty")
                            @switch($tripInfo["icon"])
                                @case("Easy")
                                    <x-svgs.EasyIcon />

                                    @break
                                @case("Medium")
                                    <x-svgs.MediumIcon />

                                    @break
                                @case("Hard")
                                    <x-svgs.HardIcon />

                                    @break
                                @case("Challenging")
                                    <x-svgs.MediumIcon />

                                    @break
                                @default
                            @endswitch
                        @else
                            @if ($tripInfo["icon"] || $tripInfo["icon"] === "0")
                                <svg width="18" height="18" viewBox="{{$tripInfo['viewBox']}}" fill="currentcolor">
                                    <path d="{{$tripInfo['path']}}" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            @endif
                        @endif
                    </div>
                    <div class="inline-flex flex-col">
                        <strong
                            class="text-[rgb(var(--base-color-100))] text-tc_xs title"
                        >
                            {{ $tripInfo["name"] }}
                        </strong>
                            <p
                                class="text-[rgb(var(--base-color-80))] text-tc_sm mt-0.5 value"
                            >
                                {{ $hours?"$hours hrs":'' }}
                                {{ $minutes?"$minutes min":'' }}
                            </p>
                    </div>
                </div>
            @else 
                <div class="flex gap-3 tripInfo-item flex-[1_0_30%]">
                    <div class="text-[rgb(var(--base-color-60))]">
                        @if ($tripInfo["slug"] == "difficulty")
                            @switch($tripInfo["icon"])
                                @case("Easy")
                                    <x-svgs.EasyIcon />

                                    @break
                                @case("Medium")
                                    <x-svgs.MediumIcon />

                                    @break
                                @case("Hard")
                                    <x-svgs.HardIcon />

                                    @break
                                @case("Challenging")
                                    <x-svgs.MediumIcon />

                                    @break
                                @default
                            @endswitch
                        @else
                            @if ($tripInfo["icon"] || $tripInfo["icon"] === "0")
                                <svg width="18" height="18" viewBox="{{$tripInfo['viewBox']}}" fill="currentcolor">
                                    <path d="{{$tripInfo['path']}}" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            @endif
                        @endif
                    </div>
                    <div class="inline-flex flex-col">
                        <strong
                            class="text-[rgb(var(--base-color-100))] text-tc_xs title"
                        >
                            {{ $tripInfo["name"] }}
                        </strong>
                        @if (is_array($tripInfo["value"]))
                            <span
                                class="text-[rgb(var(--base-color-80))] text-tc_sm flex flex-wrap mt-0.5 value"
                            >
                                @foreach ($tripInfo["value"] as $index => $item)
                                    @if ($tripInfo["slug"] == "destination" || $tripInfo["slug"] == "activities")
                                        <a
                                            class="hover:text-[rgb(var(--primary-color-100))] inline-block outline-none"
                                            aria-label="link"
                                            href="{{ trailSlash($tripInfo["link"][$index]) }}"
                                        >
                                            {{ $item }}
                                        </a>
                                    @else
                                        <span class="inline-block">
                                            {{ $item }}
                                        </span>
                                    @endif
                                    @if (! $loop->last)
                                        @if ($tripInfo["slug"] == "age-range" || $tripInfo["slug"] == "group-size")
                                            -
                                        @else
                                                ,&nbsp;
                                        @endif
                                    @endif

                                    @if ($loop->last && $tripInfo["name"] == "Age Range")
                                        &nbsp;{{ $translations['years'] }}
                                    @endif
                                @endforeach
                            </span>
                        @else
                            <p
                                class="text-[rgb(var(--base-color-80))] text-tc_sm mt-0.5 value {{ $tripInfo["slug"] == "difficulty" ? "flex gap-1 items-center" : "" }}"
                            >
                                {{ $tripInfo["value"] }}
                                @if ($tripInfo["slug"] == "difficulty" && $tripInfo["tooltip"])
                                    <span
                                        class="cursor-pointer text-[rgb(var(--base-color-50))] group relative"
                                    >
                                        <x-svgs.TooltipSvg />
                                        <span
                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] text-[16px] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[250px] sm:max-w-[300px] shadow-9 p-5 text-[rgb(var(--white-color))] bg-[rgb(var(--base-color-90))]  font-normal bottom-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                        >
                                            <span
                                                class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-1/2 -translate-x-1/2 border-transparent border-t-base-90"
                                            ></span>
                                            <span>
                                                {{ $tripInfo["tooltip"] }}
                                            </span>
                                        </span>
                                    </span>
                                @endif

                                {{--
                                    @if($tripInfo['name']=='Destination')
                                    <a href="">
                                    {{$tripInfo['value']}}
                                    </a>
                                    @endif
                                --}}
                            </p>
                        @endif
                    </div>
                </div>
            @endif            
        @endif
    @endforeach
</div>
