@push("styles")
    <style>
        .package-content ul {
            list-style: none;
        }

        .package-content ul {
            margin-left: 0;
        }

        .package-content ul li {
            position: relative;
            padding-left: 24px;
        }

        .package-content ul li::before {
            background-color: #58c27d;
            -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='18' height='14' viewBox='0 0 18 14' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M17 1.91577L6 12.9158L1 7.91577' stroke='%2358C27D' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
            mask-image: url("data:image/svg+xml,%3Csvg width='18' height='14' viewBox='0 0 18 14' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M17 1.91577L6 12.9158L1 7.91577' stroke='%2358C27D' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
        }

        .package-content ul li::before {
            -webkit-mask-size: contain;
            mask-size: contain;
            -webkit-mask-repeat: no-repeat;
            mask-repeat: no-repeat;
            width: 14px;
            height: 14px;
            content: '';
            position: absolute;
            top: 16px;
            left: 0;
        }
        .package-item input:checked + .package-label .package-title-wrapper{
           display:flex;
           justify-content: space-between;
           align-items: center;
        }
        .package-item input:checked + .package-label .checkIcon{
            display:block;
        }
        .package-item input:checked + .package-label .package-dash-border{
            border-color:rgb(var(--base-color-100));
        }

        .package-item input:checked + .package-label :is(.checkIcon,.package-title)  {
            color:white;
        }

        /* @media(min-width:767px){
           .package-content  ul li::before{
               top:10px;
           }
       }  */

        [x-cloak] {
            display: none !important;
        }
    </style>
@endpush

<div x-data="{ selectedPackage: @js($packages->first()) }">
    <h2 class="text-tc_4xl mb-8 package-main-title">Choose a Package</h2>

    <div
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 package-container"
    >
        @foreach ($packages as $package)
            <div class="package-item">
                <input
                    type="radio"
                    name="package"
                    class="peer hidden"
                    id="package-{{ $package->id }}"
                    x-on:change="selectedPackage = $el.checked ? @js($package) : null"
                    :checked="selectedPackage?.id === {{ $package->id }}"
                >
                <label for="package-{{ $package->id }}"
                    class="border block border-[rgba(var(--primary-color-100),0.08)] transition-all duration-300 bg-[rgba(var(--primary-color-100),0.08)] package-label peer-checked:bg-[rgb(var(--primary-color-100))] rounded-lg peer-checked:border-[rgb(var(--primary-color-100))]"
                >
                    <div class="package-title-wrapper transition-all duration-300 p-3 relative">
                        <h3
                                class="text-tc_sm  text-center font-semibold  package-title  "
                            >
                                {{ $package->name }}

                                @if($package->label)
                                    <span
                                        class="bg-alert-yellow align-middle absolute text-white -top-[18px] left-2/4 -translate-x-2/4 uppercase text-[12px] px-3 py-0.5 rounded-full"
                                    >
                                        {{ $package->label }}
                                    </span>
                                @endif
                            </h3>
                            <span class="hidden checkIcon transition-all duration-300">
                                <x-svgs.CheckCircleSvg />
                            </span>
                    </div>

                    <div class="bg-white py-4 rounded-b-lg">
                        <div class=" px-4">
                            @foreach($package->tripPrices as $tripPrice)
                                <div class="">
                                    <span class="text-tc_xxs font-medium">From</span>
                                    @if($tripPrice->crossed_price)
                                        <del class="text-tc_sm text-alert-red">{{ $tripPrice->crossed_price }}</del>
                                    @endif
                                    <strong
                                        class="text-tc_sm text-[rgb(var(--base-color-100))]"
                                    >
                                        {{ $tripPrice->selling_price }} /{{ $tripPrice->TripPriceCategory?->label }}
                                    </strong>
                                </div>
                            @endforeach
                        </div>
                        @if($package->highlights?->blocks[0]->data->items)
                        <div
                            class="border-t border-dashed border-[rgb(var(--base-color-20))] package-dash-border mt-4 mb-2"
                        ></div>
                        @endif
                        <div class="editor-content package-content">
                            <ul class="text-tc_xs px-4">
                                @foreach(($package->highlights?->blocks[0]->data->items ?? []) as $item)
                                    <li class="leading-[1.7]">
                                        {{ $item }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                    </div>
                </label>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        <div
            x-show="selectedPackage"
            x-cloak
            class="flex border border-[rgb(var(--base-color-20))] p-2 rounded-2xl"
        >
            <div class="max-w-[320px]">
                <figure class="rounded-xl">
                    <img
                        class="rounded-xl h-[320px] w-full object-cover"
                        src="https://placehold.co/600x400"
                        alt=""
                    />
                </figure>
                <div class="mt-2">
                    <figure
                        class="flex items-center space-x-2 small-scroll overflow-x-auto"
                    >
                        <img
                            class="rounded-lg w-[74px] h-[74px] object-cover"
                            src="https://placehold.co/100x100"
                            alt=""
                        />
                        <img
                            class="rounded-lg w-[74px] h-[74px object-cover"
                            src="https://placehold.co/100x100"
                            alt=""
                        />
                        <img
                            class="rounded-lg w-[74px] h-[74px object-cover"
                            src="https://placehold.co/100x100"
                            alt=""
                        />
                        <img
                            class="rounded-lg w-[74px] h-[74px object-cover"
                            src="https://placehold.co/100x100"
                            alt=""
                        />
                        <img
                            class="rounded-lg w-[74px] h-[74px object-cover"
                            src="https://placehold.co/100x100"
                            alt=""
                        />
                    </figure>
                </div>
            </div>
            <div class="flex-1 px-8 py-6">
                <h3 class="text-tc_xl font-semibold" x-text="selectedPackage?.name">selected package title</h3>
                <div class="mt-2">
                    @foreach($packages as $package)
                        <div x-show="selectedPackage?.id === {{ $package->id }}" id="editorJsPackage{{$package->id}}"></div>
                        <textarea type="hidden" id="blocksPackage{{$package->id}}" class="hidden" name="blocks"
                                  hidden>{{ $package->description }}</textarea>
                    @endforeach
                </div>
                <x-button class="mt-4 py-2.5 px-6">Choose a Date</x-button>
            </div>
        </div>
    </div>
</div>

@push("scripts")
    <script>
        window.editors = window.editors || [];
        //     push includes and excludes editor to window.editors
        @foreach($packages as $package)
        window.editors.push(
            { editorId: "editorJsPackage{{$package->id}}", blocksId: "blocksPackage{{$package->id}}" },
        );
        @endforeach
    </script>
@endpush
