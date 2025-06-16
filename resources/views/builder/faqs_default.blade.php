<style>
    [id='userBlockLayout-{{ $componentIndex }}'] {
        --questionFontSize: {{ $styleSettings && $styleSettings->questionFontSize ? $styleSettings->questionFontSize . "px": "20px" }};
        --answerFontSize: {{ $styleSettings && $styleSettings->answerFontSize ? $styleSettings->answerFontSize . "px": "18px" }};
    }
</style>
@if ($styleSettings && $styleSettings->customCss)
    <style>
    {{ $styleSettings->customCss }}
    </style>
@endif
@php
    $animation = $styleSettings && $styleSettings->animation ? $styleSettings->animation : "none";
    $animationSpeed = $styleSettings && $styleSettings->animationSpeed ? $styleSettings->animationSpeed : "slow";
    $animationDelay = $styleSettings && $styleSettings->animationDelay ? $styleSettings->animationDelay : "0";
    $cardAnimation = $styleSettings && $styleSettings->cardAnimation ? $styleSettings->cardAnimation : "none";
@endphp
<div id="userBlockLayout-{{ $componentIndex }}" class="mt-10 md:mt-24 relative faqs-section">
    @if ($layoutSettings && $layoutSettings->title || $layoutSettings->description)
        <div class="container-1320 mx-auto">
            @if ($layoutSettings && $layoutSettings->title)
                <h2
                    class="text-center text-tc_5xl section-title max-w-[870px] mx-auto {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($animation !='none' ) style="--animation-delay: {{ $animationDelay*0 }}ms;" @endif
                >
                    {{ $layoutSettings->title }}
                </h2>
            @endif
            @if ($layoutSettings && $layoutSettings->description)
                <p
                    class="textarea-content mt-2 md:mt-4  text-center lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($animation !='none' ) style="--animation-delay: {{ $animationDelay*1 }}ms;" @endif
                >
                    {!! nl2br(e($layoutSettings->description)) !!}
                </p>
            @endif
        </div>
    @endif
    @if ($layoutSettings && $layoutSettings->faqs)
        <div
            class="w-[min(100%-32px,1118px)] mx-auto mt-8 md:mt-14 flex flex-col gap-2"
        >
            @foreach ($layoutSettings->faqs as $faq)
                <div 
                    class="faq-item {{ $cardAnimation == 'none' ? '' : $cardAnimation . '-animation' }} {{ $cardAnimation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($cardAnimation != 'none') style="--animation-delay: {{ $animationDelay * ($loop->index+2) }}ms;" @endif
                >
                    <div x-data="{ isExpanded: false }" class="overflow-hidden rounded-lg transition-all duration-300 ease-in-out p-6" x-bind:class="isExpanded ? 'bg-base-10' : ''">
                        <button id="controlsAccordionItem-{{ $loop->index }}" type="button" class="faq-title flex w-full items-center justify-between leading-8 text-left font-semibold text-tc_lg md:[font-size:var(--questionFontSize,24px)] hover:text-primary-100 focus-visible:text-primary-100 focus-visible:outline-none" aria-controls="accordionItem-{{ $loop->index }}" x-on:click="isExpanded = ! isExpanded" x-bind:class="isExpanded ? 'text-primary-100'  : 'text-base-100'" x-bind:aria-expanded="isExpanded ? 'true' : 'false'">
                            {{ collect($faq)->firstWhere('name', 'question')?->value }}
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke="currentColor" class="size-5 shrink-0 transition" aria-hidden="true" x-bind:class="isExpanded  ?  'rotate-180'  :  ''">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </button>
                        <div x-cloak x-show="isExpanded" id="accordionItem-{{ $loop->index }}" role="region" aria-labelledby="controlsAccordionItem-{{ $loop->index }}"  x-collapse>
                            <div class="faq-content text-tc_sm md:[font-size:var(--answerFontSize,18px)] text-pretty pt-3">
                                {!! nl2br(e(collect($faq)->firstWhere('name', 'answer')?->value)) !!}
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </iv>
    @endif
</div>