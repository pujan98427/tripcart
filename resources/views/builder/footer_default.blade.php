<div>
    <div
        class="bg-[rgb(var(--bg-color))] border-t border-white/[0.08] text-center md:text-left py-6 footer-section px-4 text-[rgb(var(--footer-text-color))]"
        style="
            --bg-color: {{ $backgroundColor }};
            --footer-text-color: {{ $textColor }};
        "
    >
        <div
            class="flex container-1320 mx-auto md:items-center gap-4 flex-wrap {{ $showPaymentGateways && $copyrightMessage ? "flex-col md:flex-row flex-wrap md:flex-nowrap md:justify-between" : "md:justify-center" }}"
        >
            <p class="footer-credit text-tc_sm copyright-msg">
                {{ $copyrightMessage }}
            </p>
            @if ($showPaymentGateways)
                <div
                    class="payment-support inline-flex items-center gap-4 justify-center font-semibold payment-gateways"
                >
                    @foreach ($paymentGateways as $gateway)
                        <figure class="payment-thumbnail">
                            <img
                                loading="lazy"
                                src="{{ asset($gateway->icon) }}"
                                width="64"
                                height="40"
                                alt="{{ $gateway->name }}"
                                title="{{ $gateway->name }}"
                            />
                        </figure>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    @if ($style_settings && $style_settings[2] && $style_settings[2]->value)
        <style>
            {{ $style_settings[2]->value }}
        </style>
    @endif
</div>
@push("scripts")
    <script>
        const injectFooterHeight = {
            init: function () {
                const footerHeight = document.querySelector('footer');
                window.addEventListener('load', () => {
                    this.calcHeight(footerHeight);
                });
            },
            calcHeight: function (footerHeight) {
                document.documentElement.style.setProperty(
                    '--footer-height',
                    `${footerHeight.offsetHeight}px`,
                );
            },
        };
        injectFooterHeight.init();
    </script>
@endpush
