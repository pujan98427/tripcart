<div class="trip_cart_Title contact">
    <div
        class="{{ $mobile_button ? "flex flex-col" : "flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-base-10 [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3" }}"
    >
        @if ($this->contact_email)
            <div
                class="inline-flex items-center gap-2 {{ $mobile_button ? "" : "text-tc_xs group text-[rgb(var(--headerIconTextColor))]" }}"
            >
                <span
                    class="inline-block align-middle group-hover:opacity-80 {{ $mobile_button ? "text-[rgb(var(--primary-color-100))]" : "text-[rgb(var(--headerIconColor))]" }}"
                >
                    <x-svgs.EmailSvg />
                </span>
                <p>
                    <a
                        class="group-hover:opacity-80"
                        href="mailto:{{ $this->contact_email }}"
                        aria-label="Email"
                    >
                        {{ $this->contact_email }}
                    </a>
                </p>
            </div>
        @endif

        @if ($this->contact_phone)
           
                <div
                    class="inline-flex items-center gap-2 group {{ $mobile_button ? "mt-3" : "text-tc_xs text-[rgb(var(--headerIconTextColor))]" }}"
                >
                    <span
                        class="inline-block align-middle group-hover:opacity-80 {{ $mobile_button ? "text-[rgb(var(--primary-color-100))]" : "text-[rgb(var(--headerIconColor))]" }}"
                    >
                    @if ($this->linkWhatsapp)
                        <x-svgs.WhatsappSvg />
                    @else
                        <x-svgs.PhoneSvg />
                    @endif
                    </span>
                    <p>
                        @if ($this->linkWhatsapp)
                        <a
                        target="_blank"
                        class="group-hover:opacity-80"
                        href="https://api.whatsapp.com/send?phone={{ $this->whatsapp_number }}"
                        aria-label="Contact Number"
                    >
                            {{ $this->contact_phone }}
                        </a>
                        @else
                        <a
                            class="group-hover:opacity-80"
                            href="tel:{{ $this->contact_phone }}"
                            aria-label="Contact Number"
                        >
                            {{ $this->contact_phone }}
                        </a>
                        @endif
                    </p>
                </div>
      
        @endif
    </div>
</div>
