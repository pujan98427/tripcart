<div>
    <div class="flex  items-center gap-4">
        <button
                class="admin border-primary-30 text-sm md:text-lg text-primary-30 border flex items-center justify-center rounded-full w-8 h-8 md:w-10 md:h-10 hover:text-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))]"
                wire:click="subNum()"
        >
            ―
        </button>

        <span>{{$travellerCount}}</span>
        <button
                class="admin border-primary-30 text-sm md:text-lg text-primary-30 border flex items-center justify-center rounded-full w-8 h-8 md:w-10 md:h-10 hover:text-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))]"
                wire:click="addNum()"
        >
            <x-svgs.AddSvg />
        </button>
    </div>
</div>
