@props(['tripInfo', 'hours' => null, 'minutes' => null, 'translations', 'index' => null])

<div class="flex gap-3 tripInfo-item flex-[1_0_30%] transition-all duration-300 ease-in">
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
                @if (isset($tripInfo["viewBox"]) && isset($tripInfo["path"]))
                    <svg width="18" height="18" viewBox="{{ $tripInfo["viewBox"] }}" fill="currentcolor">
                        <path d="{{ $tripInfo["path"] }}" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                @endif
            @endif
        @endif
    </div>
    <div class="inline-flex flex-col">
        <strong class="text-[rgb(var(--base-color-100))] text-tc_xs title">
            {{ $tripInfo["name"] }}
        </strong>
        @if (isset($hours) || isset($minutes))
            <p class="text-[rgb(var(--base-color-80))] text-tc_sm mt-0.5 value">
                {{ $hours ? "$hours hrs" : "" }}
                {{ $minutes ? "$minutes min" : "" }}
            </p>
        @elseif (is_array($tripInfo["value"]))
            @if ($tripInfo["slug"] == "destination" || $tripInfo["slug"] == "activities")
                {{-- Show Less Section --}}
                <span class="info-section info-show-less">
                    @foreach (array_slice($tripInfo["value"], 0, 2) as $index => $item)
                        <a class="hover:text-[rgb(var(--primary-color-100))] text-tc_sm inline-block outline-none animate-item"
                           aria-label="link"
                           href="{{ trailSlash($tripInfo["link"][$index]) }}">
                            {{ $item }}{{ $loop->last ? "" : ", " }}
                        </a>
                    @endforeach

                    @if (count($tripInfo["value"]) > 2)
                        @php
                            $remainingCount = count($tripInfo["value"]) - 2;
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
                    @foreach ($tripInfo["value"] as $index => $item)
                        <a class="hover:text-[rgb(var(--primary-color-100))] text-tc_sm inline-block outline-none animate-item"
                           aria-label="link"
                           href="{{ trailSlash($tripInfo["link"][$index]) }}">
                            {{ $item }}{{ $loop->last ? "" : ", " }}
                        </a>
                    @endforeach

                    <button class="show-less-btn text-[rgb(var(--primary-color-100))] inline-block text-tc_sm hover:text-[rgba(var(--primary-color-100),0.9)] font-normal transition-colors duration-200"
                            onclick="TripInfoManager.toggleInfo(this, false)">
                        {{ $translations['show-less'] }}
                    </button>
                </span>
            @endif

            <span class="text-[rgb(var(--base-color-80))] text-tc_sm flex flex-wrap mt-0.5 value">
                @foreach ($tripInfo["value"] as $index => $item)
                    @if ($tripInfo["slug"] !== "destination" && $tripInfo["slug"] !== "activities")
                        <span class="inline-block">{{ $item }}</span>
                    @endif

                    @if (!$loop->last)
                        @if ($tripInfo["slug"] == "age-range" || $tripInfo["slug"] == "group-size")
                            -
                        @endif
                    @endif

                    @if ($loop->last && $tripInfo["name"] == "Age Range")
                        &nbsp;{{ $translations['years'] }}
                    @endif
                @endforeach
            </span>
        @else
            @if ($tripInfo["slug"] == "difficulty")
                <div class="text-[rgb(var(--base-color-80))] text-tc_sm mt-0.5 value flex gap-1 items-center">
                   {{ $tripInfo["value"] }}
                    @if ($tripInfo["tooltip"])
                        <span class="cursor-pointer text-[rgb(var(--base-color-50))] group relative">
                            <x-svgs.TooltipSvg />
                            
                            <span class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] max-md:right-[-20px]     w-max max-w-[250px] xs-md:max-w-[350px] md:max-w-[490px] shadow-9 p-5 text-[rgb(var(--white-color))] bg-[rgb(var(--base-color-90))] font-normal text-[14px] md:text-[16px] bottom-[calc(100%_+_20px)] rounded-lg block custom-transition  {{ ($index + 1) % 3 == 0  ? 'md:left-auto md:-right-[20px] md:translate-x-0' : '' }} {{ ($index + 1) % 3 == 2  ? 'md:-left-1/2 md:-translate-x-1/2' : '' }} {{ ($index + 1) % 3 == 1  ? 'md:-left-[20px] md:-translate-x-0' : '' }}  {{($index + 1) % 2 == 1 ? '-left-[55px] -translate-x-0' : ''}}">
                                <span class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute  border-transparent border-t-base-90  {{ ($index + 1) % 3 == 0  ? 'md:left-auto md:right-[15px] md:translate-x-0' : '' }} {{ ($index + 1) % 3 == 2  ? 'md:left-[53%] md:-translate-x-1/2' : '' }} {{($index + 1) % 3 == 1 ? 'md:left-[15px] md:right-auto md:-translate-x-0' :''}} {{($index + 1) % 2 == 1 ? 'left-[49px] -translate-x-0' : 'right-[15px] -translate-x-0'}}"></span>
                                <span>{{ $tripInfo["tooltip"] }}</span>
                            </span>
                        </span>
                    @endif
                </div>
            @else
                <p class="text-[rgb(var(--base-color-80))] text-tc_sm mt-0.5 value">
                    {{ $tripInfo["value"] }}
                </p>
            @endif
        @endif
    </div>
</div> 