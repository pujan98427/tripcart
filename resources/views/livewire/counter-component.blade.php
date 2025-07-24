<div>
    <div class="flex  items-center gap-4">
        
        <button
                class="admin border-primary-30 text-tc_xs md:  text-primary-30 border flex items-center justify-center rounded-full w-8 h-8 md:w-10 md:h-10 hover:text-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))]"
                wire:click="checkBtnDisability('sub')"
                onclick="if(window.updateAlpineState) window.updateAlpineState(true);"
                {{($this->checkSubBtn || $travellerCount==0 || $travellerCount <= $this->min_pax) ? 'disabled' : ''}}
        >
            ―
        </button>

        <span class="tabular-nums">{{$travellerCount}}</span>
        <button
                class="admin border-primary-30 text-tc_xs md:  text-primary-30 border flex items-center justify-center rounded-full w-8 h-8 md:w-10 md:h-10 hover:text-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))]"
                wire:click="checkBtnDisability('add')"
                onclick="if(window.updateAlpineState) window.updateAlpineState(true);"
                {{$this->checkAddBtn || ($this->max_pax && $travellerCount >= $this->max_pax) ? 'disabled' : ''}}
        >
            <x-svgs.AddSvg />
        </button>
    </div>
</div>
