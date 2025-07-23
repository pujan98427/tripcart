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
<div id="userBlockLayout-{{ $componentIndex }}" class="mt-10 md:mt-24 relative faqs-section"
     x-data="{
        faqs: @js($layoutSettings && $layoutSettings->faqs ? $layoutSettings->faqs : []),
        init() {
            window.editors = window.editors || [];
            this.faqs.forEach((faq, index) => {
                window.editors.push(
                    { editorId: 'faq-editor-' + '{{ $componentIndex }}' + '-' + index, blocksId: 'faq-blocks-' + '{{ $componentIndex }}' + '-' + index }
                );
            });
        }
     }">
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
                    class="textarea-content mt-2 md:mt-4 text-center lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($animation !='none' ) style="--animation-delay: {{ $animationDelay*1 }}ms;" @endif
                >
                    {!! nl2br(e($layoutSettings->description)) !!}
                </p>
            @endif
        </div>
    @endif
    @if ($layoutSettings && $layoutSettings->faqs)
        <div
            class="w-[min(100%-32px,1118px)] mx-auto mt-8 md:mt-14 flex flex-col"
        >
            @foreach ($layoutSettings->faqs as $faq)
                <div 
                    class="faq-item first:border-t border-b border-[rgb(var(--base-color-20))] {{ $cardAnimation == 'none' ? '' : $cardAnimation . '-animation' }} {{ $cardAnimation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($cardAnimation != 'none') style="--animation-delay: {{ $animationDelay * ($loop->index+2) }}ms;" @endif
                >
                    <div x-data="{ isExpanded: false }" class="overflow-hidden rounded-lg transition-all duration-300 ease-in-out">
                        <h3>
                            <button id="controlsAccordionItem-{{ $componentIndex }}-{{ $loop->index }}" type="button" class="faq-title py-4 flex w-full items-center justify-between text-left font-semibold leading-7 text-tc_lg md:[font-size:var(--questionFontSize,24px)] group hover:text-[rgb(var(--primary-color-100))] focus-visible:text-[rgb(var(--primary-color-100))] focus-visible:outline-none" aria-controls="accordionItem-{{ $componentIndex }}-{{ $loop->index }}" x-on:click="isExpanded = ! isExpanded" x-bind:class="isExpanded ? 'text-[rgb(var(--primary-color-100))]'  : 'text-[rgb(var(--base-color-100))]'" x-bind:aria-expanded="isExpanded ? 'true' : 'false'">
                                {{ collect($faq)->firstWhere('name', 'question')?->value }}
                                <span
                                    class="transition-all duration-300 ease-in-out ml-auto group-hover:text-[rgb(var(--primary-color-100))] group-focus-visible:text-[rgb(var(--primary-color-100))]"
                                    :class="{ 'rotate-0 text-[rgb(var(--primary-color-100))]': isExpanded, 'rotate-180 text-[rgb(var(--base-color-100))]': !isExpanded }"
                                >
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </button>
                        </h3>
                        <div x-cloak x-show="isExpanded" id="accordionItem-{{ $componentIndex }}-{{ $loop->index }}" role="region" aria-labelledby="controlsAccordionItem-{{ $componentIndex }}-{{ $loop->index }}"  x-collapse>
                            <div class="faq-content editor-content text-tc_sm md:[font-size:var(--answerFontSize,18px)] text-pretty pb-4 leading-7">
                                @php
                                    $answerField = collect($faq)->firstWhere('type', 'editor_js');
                                @endphp
                                @if ($answerField && $answerField->value && isset($answerField->value->blocks))
                                    <div id="faq-editor-{{$componentIndex}}-{{$loop->index}}"></div>
                                    <textarea type="hidden" id="faq-blocks-{{$componentIndex}}-{{$loop->index}}" class="hidden" name="blocks"
                                        hidden>{{ json_encode($answerField->value) }}</textarea>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@vite("resources/js/multi_editor.js")

