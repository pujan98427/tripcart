<footer class=" absolute bottom-0 left-0 right-0 p-[var(--section-spacing)] ">
    <div class="bg-[rgb(var(--bg-color))]   text-center md:text-left py-6 px-4  text-[rgb(var(--footer-text-color))]"
    style="--bg-color:{{ $backgroundColor }};--footer-text-color:{{ $textColor }};">
        <div class="md:flex  md:items-center md:gap-4 md:flex-wrap {{ $showPaymentGateways && $copyrightMessage ? 'md:justify-between' : 'md:justify-center' }}">
            <p>{{$copyrightMessage}}</p>
            @if ($showPaymentGateways)
                <div class="hidden md:flex items-center gap-4 font-semibold">
                    <span class="">We Accept:</span>
                    <figure class="">
                        <img src="{{ asset('images/payByCard.png') }}" alt="">
                    </figure>
                </div>
            @endif
        </div>
    </div>
    @if ($style_settings && $style_settings[2] && $style_settings[2]->value)
        <style>
            {{ $style_settings[2]->value }}
        </style>
    @endif
</footer>
@push('scritps')
<script>
    const injectFooterHeight = {
        init:function() {
            const footerHeight = document.querySelector('footer');
            window.addEventListener('load', ()=>{this.calcHeight(footerHeight)});
        },
        calcHeight: function(footerHeight) {
            document.documentElement.style.setProperty(
          "--footer-height",`${footerHeight.offsetHeight}px`
        );
        }
    }
    injectFooterHeight.init();
</script>
@endpush