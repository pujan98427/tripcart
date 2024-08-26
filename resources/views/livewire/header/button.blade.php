@if ($button_url)
    <a
        class="header_button text-tc_sm inline-block group bg-[rgb(var(--headerButtonBackgroundColor))] text-[rgb(var(--headerButtonTextColor))] font-medium transition-all   px-6 hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--headerButtonBackgroundColor))] hover:shadow-lg {{ $mobile_button ? 'rounded':''}} {{ $radius?'rounded-lg py-[11px]':'py-3.5' }}"
        href="{{ $button_url ?? '#' }}"
        aria-label="Call to Action Button"
        >
        {{ $button_label??'Departure Calendar'}}
        <span
            class="inline-block transition-all ease-in-out ml-0 group-hover:ml-1 "
        >
            <x-svgs.ArrowRightSvg />
        </span>
    </a>
@endif