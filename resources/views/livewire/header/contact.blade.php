<div class="trip_cart_Title">
    <div
        class="flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-base-10 [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3"
        >
        @if ($this->contact_email)
            <div
                class="inline-flex items-center gap-2 text-sm text-[rgb(var(--headerIconTextColor))]"
            >
                <span class="inline-block align-middle text-[rgb(var(--headerIconColor))]">
                    <x-svgs.EmailSvg />
                </span>
                <p><a href="mailto:{{ $this->contact_email }}">{{ $this->contact_email }}</a></p>
            </div>
        @endif
        @if ($this->contact_phone)
            <div
                class="inline-flex items-center gap-2 text-sm text-[rgb(var(--headerIconTextColor))]"
            >
                <span class="inline-block align-middle text-[rgb(var(--headerIconColor))]">
                    <x-svgs.PhoneSvg />
                </span>
                <p><a href="tel:{{ $this->contact_phone }}">{{ $this->contact_phone }}</a></p>
            </div>
        @endif
    </div>
</div>