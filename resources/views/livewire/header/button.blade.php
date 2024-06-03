@if ($button_url)
    <a
        class="header_button inline-block group bg-[rgb(var(--headerButtonBackgroundColor))] text-[rgb(var(--headerButtonTextColor))] font-medium transition-all   px-6 hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--headerButtonBackgroundColor))] hover:shadow-lg {{ $mobile_button ? 'rounded':''}} {{ $radius?'rounded-lg py-[11px]':'py-3.5' }}"
        href="{{ $button_url }}"
        >
        {{ $button_label??'Departure Calendar'}}
        <span
            class="inline-block transition-all ease-in-out ml-0 "
        >
            <svg
                fill="none"
                height="10"
                viewBox="0 0 14 10"
                width="14"
                xmlns="http://www.w3.org/2000/svg"
            >
                <path
                    d="M1.66732 5.06641H12.334M12.334 5.06641L8.33399 9.06641M12.334 5.06641L8.33399 1.06641"
                    stroke="currentcolor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.67"
                ></path>
            </svg>
        </span>
    </a>
@endif