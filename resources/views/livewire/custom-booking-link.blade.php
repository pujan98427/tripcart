@push("styles")
    <style>
        .booking-widget-custom-link button {
            width: 100%;
        }
    </style>
@endpush

<div class="custom-booking-link {{ $parentClass ?? "" }}">
    @if ($show_custom_booking_link && $custom_booking_link)
        @if ($custom_booking_link->type == "external_link")
            <a
                href="{{ $custom_booking_link->link }}"
                target="{{ (bool)$custom_booking_link->open_in_new_tab ? "_blank" : "_self" }}"
                class="px-6 py-2.5 inline-block text-center whitespace-nowrap max-[1024px]:w-full max-[1024px]:mt-5 book-btn group rounded border-2 font-medium transition-all text-tc_sm text-[rgb(var(--white-color))] bg-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))] {{ $anchorClass ?? "" }}"
                aria-label="booking-link"
            >
                {{ $translations['book-now'] }}
            </a>
        @elseif ($custom_booking_link->type == "custom_html")
            {!! $custom_booking_link->html_code !!}
        @endif
    @endif
</div>
