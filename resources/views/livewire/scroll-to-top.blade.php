<div>
    @if ($scrollTopEnabled)
        <div
            x-data="{ showScrollTop: false }"
            @scroll.window="showScrollTop = window.scrollY > 300 ? true : false"
            @click="scrollToTop"
        >
            <div
                x-show="showScrollTop"
                x-transition:enter="transition-transform duration-300 ease-in-out"
                x-transition:enter-start="opacity-0 transform translate-y-full"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                x-transition:leave="transition-transform duration-700 ease"
                x-transition:leave-start="opacity-100 transform translate-y-0"
                x-transition:leave-end="opacity-0 transform translate-y-full"
                class="scroll-to-top cursor-pointer z-[999999999] fixed right-[var(--scroll-to-top-right-offset)] bottom-[var(--scroll-to-top-bottom-offset)]"
            >
                <span
                    class="inline-flex items-center justify-center w-[calc(var(--scroll-to-top-size)_+_20px)] text-[rgb(var(--white-color))] h-[calc(var(--scroll-to-top-size)_+_20px)] transition-all duration-300 ease-in-out rounded-full bg-[rgb(var(--scroll-to-top-bg))] hover:opacity-95"
                >
                    <x-svgs.AlignTopArrowSvg
                        class="w-[var(--scroll-to-top-size)] h-[var(--scroll-to-top-size)]"
                    />
                </span>
            </div>
        </div>
        <script>
            function scrollToTop() {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        </script>
    @endif
</div>
