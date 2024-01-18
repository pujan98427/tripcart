<div class="space-y-8">
    <div class="">
        <h2 class="text-5xl ">{{$includeExcludes['includes_title']}}</h2>
        <ul class="list-none mt-8">
            <li class="border-base-20 border-t py-2.5 lg:py-4  flex items-start gap-3">
                    <span class="text-[#58C27D]">
                        <x-svgs.CheckCircleSvg />
                    </span> {{$includeExcludes['includes_list']}}
            </li>
        </ul>
    </div>
    <div class="">
        <h2 class="text-4xl ">{{$includeExcludes['excludes_title']}}</h2>
        <ul class="list-none mt-8">
            <li class="border-base-20 border-y py-2.5 lg:py-4   flex items-start gap-3">
                <span class="text-[#E84B4B]">
                    <x-svgs.CancelCircleSvg />
                </span> {{$includeExcludes['excludes_list']}}
            </li>
        </ul>
    </div>
</div>
