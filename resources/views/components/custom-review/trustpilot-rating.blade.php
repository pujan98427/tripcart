@props([
    "rating",
])

<div class="space-x-1 flex">
    @for ($i = 0; $i < 5; $i++)
        <span class="whitespace-nowrap text-base-30 flex w-fit">
            <span class="inline-block align-middle">
                <x-svgs.TrustPilotStarSvg />
            </span>
        </span>
    @endfor
</div>
<div
    class="flex absolute top-0 left-0 overflow-hidden whitespace-nowrap text-[#29B062] space-x-1"
    style="width: {{ $rating * 20 }}%"
>
    @for ($i = 0; $i < 5; $i++)
        <span class="align-middle flex w-fit">
            <x-svgs.TrustPilotStarSvg />
        </span>
    @endfor
</div>
