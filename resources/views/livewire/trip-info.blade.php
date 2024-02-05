<link rel="stylesheet" href="{{ asset('css/all.min.css') }}" />
<div
    class="bg-base-10 border border-base-30 pt-6 px-6 pb-24 lg:px-8 lg:py-10 rounded-3xl grid grid-cols-2 md:grid-cols-3 gap-10 mt-8">
    @foreach($tripInfos as $tripInfo)
    <div class="flex gap-3 flex-[1_0_30%]">
        <div class="text-base-40">
            @if ($tripInfo['name']=='Difficulty')
            @switch($tripInfo['icon'])
            @case('Easy')
            <x-svgs.EasyIcon />
            @break
            @case('Medium')
            <x-svgs.MediumIcon />
            @break
            @case('Hard')
            <x-svgs.HardIcon />
            @break
            @case('Challenging')
            <x-svgs.MediumIcon />
            @break
            @default
            @endswitch
            @else
            <i class="fas fa-{{ $tripInfo['icon'] }}"></i>
            @endif
        </div>
        <div class="">
            <p class="text-base-50 text-sm">{{$tripInfo['name']}}</p>

            @if (is_array($tripInfo['value']))
            <p class="text-base-100 font-semibold mt-0.5">
                @foreach ($tripInfo['value'] as $item)
                {{$item}}
                @if (!$loop->last)
                @if ($tripInfo['name']=='Age Range' || $tripInfo['name']=='Group Size')
                -
                @else
                ,
                @endif
                @endif
                @endforeach
               
            </p>
            @else
            <p class="text-base-100 font-semibold mt-0.5 {{$tripInfo['name']=='Difficulty' ? 'inline-flex gap-1 items-center' : ''}}">{{$tripInfo['value']}}  @if ($tripInfo['name']=='Difficulty')
                <span class="cursor-pointer text-base-50 group relative">
                    <x-svgs.TooltipSvg />
                    <x-tooltip>Enable clear navigation paths for users by setting up and customizing breadcrumb trails</x-tooltip>
                </span>
                @endif</p>
            @endif

        </div>

    </div>
    @endforeach
</div>
<script src="{{ asset('js/all.min.js') }}"></script>