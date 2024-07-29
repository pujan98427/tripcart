<div class="trip_cart_Title contact">
    <div
        class="{{$mobile_button ? '': 'flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-base-10 [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3' }} "
        >
        @if ($this->contact_email)
            <div
                class="inline-flex items-center gap-2 text-tc_xs group {{$mobile_button?'':'text-[rgb(var(--headerIconTextColor))]'}}"
            >
                <span class="inline-block align-middle  group-hover:text-[rgb(var(--primary-color-100))] {{$mobile_button?'text-[rgb(var(--primary-color-100))]':'text-[rgb(var(--headerIconColor))]'}}">
                    <x-svgs.EmailSvg />
                </span>
                <p><a class="group-hover:text-[rgb(var(--primary-color-100))]" href="mailto:{{ $this->contact_email }}" aria-label="Email">{{ $this->contact_email }}</a></p>
            </div>
        @endif
        @if ($this->contact_phone)
            <div
                class="inline-flex items-center gap-2  text-tc_xs group  {{$mobile_button?'mt-3':'text-[rgb(var(--headerIconTextColor))]'}}"
            >
                <span class="inline-block align-middle  group-hover:text-[rgb(var(--primary-color-100))] {{$mobile_button?'text-[rgb(var(--primary-color-100))]':'text-[rgb(var(--headerIconColor))]'}}">
                    <x-svgs.PhoneSvg />
                </span>
                <p><a class="group-hover:text-[rgb(var(--primary-color-100))]" href="tel:{{ $this->contact_phone }}" aria-label="Contact Number">{{ $this->contact_phone }}</a></p>
            </div>
        @endif
    </div>
</div>