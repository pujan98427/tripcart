@props([
    "id" => "id",
    "class" => "",
    "type" => "submit",
    "link" => false,
    "href" => "#",
    "outline" => false,
    "disabled" => false,
])

@php
    $baseClasses = "group rounded border-2 font-medium transition-all text-tc_sm";
    $filledClasses = "text-[rgb(var(--white-color))] bg-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))] ";
    $goshClasses = "text-[rgb(var(--primary-color-100))] bg-[rgb(var(--white-color))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]";
    $finalClasses = $outline ? $goshClasses : $filledClasses;
    
    // Add disabled styles if button is disabled
    if ($disabled) {
        $finalClasses .= " opacity-50 cursor-not-allowed pointer-events-none";
    }
@endphp

@if ($link)
    <a
        href="{{ $href }}"
        aria-label="link"
        {{ $attributes->merge(["class" => $class . " " . $baseClasses . " " . $finalClasses]) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        id="{{ $id }}"
        {{ $attributes->merge(["class" => $class . " " . $baseClasses . " " . $finalClasses]) }}
        aria-label="{{$id}}"
        @if($disabled) disabled @endif
    >
        {{ $slot }}
    </button>
@endif

{{-- <button
    type="{{ $type }}"
    {{ $attributes->merge(["class" => $class . "  text-[rgb(var(--button-font-color))] bg-[rgb(var(--button-bg-color))] border-[rgb(var(--button-border-color))] hover:bg-[rgb(var(--button-hover-bg-color))] hover:text-[rgb(var(--button-hover-font-color))] hover:border-[rgb(var(--button-hover-border-color))]     "]) }}
>
    {{ $slot }}
</button> --}}

{{-- <button
        type="{{$type}}"
        {{ $attributes->merge(['class' => $class . ' group rounded-lg  border-2 text-[rgb(var(--button-font-color))] bg-[rgb(var(--button-bg-color))] border-[rgb(var(--button-border-color))] hover:bg-[rgb(var(--button-hover-bg-color))] hover:text-[rgb(var(--button-hover-font-color))] hover:border-[rgb(var(--button-hover-border-color))]  font-medium transition-all    ']) }}
>
    {{$slot}}
</button> --}}
