@if ($this->style_settings && $this->style_settings[2] && $this->style_settings[2]->value)
    <style>
        {{ $this->style_settings[2]->value }}
    </style>
@endif
<footer class="  m-[var(--section-spacing)] ">
    <div class="bg-[rgb(var(--bg-color))]   text-center md:text-left py-6 px-4  text-[rgb(var(--footer-text-color))]"
    style="--bg-color:{{ $this->backgroundColor }};--footer-text-color:{{ $this->textColor }};">
        <div class="md:flex  md:items-center md:gap-4 md:flex-wrap {{ $this->showPaymentGateways && $this->copyrightMessage ? 'md:justify-between' : 'md:justify-center' }}">
            <p>{{$this->copyrightMessage}}</p>
            @if ($this->showPaymentGateways)
                <div class="hidden md:flex items-center gap-4 font-semibold">
                    <span class="">We Accept:</span>
                    <figure class="">
                        <img loading="lazy" src="{{ asset('images/payByCard.png') }}" alt="pay-by-card" width="154" height="32">
                    </figure>
                </div>
            @endif
        </div>
    </div>
</footer>
@push('scripts')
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