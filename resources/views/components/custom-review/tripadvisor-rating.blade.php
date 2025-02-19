@props([
    "rating",
])

<div class="space-x-[2px] flex">
    @for ($i = 0; $i < 5; $i++)
        <span class="align-middle flex w-fit">
            <span class="rounded-full h-[16px] w-[16px] bg-base-30"></span>
        </span>
    @endfor
</div>
<div
    class="flex absolute top-0 left-0 overflow-hidden whitespace-nowrap space-x-[2px]"
    style="width: {{ $rating * 20 }}%"
>
    @for ($i = 0; $i < 5; $i++)
        <span class="align-middle flex w-fit">
            <span class="rounded-full h-[16px] w-[16px] bg-[#00AA6C]"></span>
        </span>
    @endfor
</div>
