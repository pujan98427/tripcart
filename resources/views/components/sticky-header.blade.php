
    <div x-data="stickyHeader()" x-init="initStickyHeader" x-cloak >
        <div x-show="isSticky" x-transition:enter=" transition ease-out duration-300 transform" x-transition:enter-start="-translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-300 transform" x-transition:leave-start="translate-y-0" x-transition:leave-end="-translate-y-full" class="sticky-menu fixed top-0 left-0 right-0 bg-white shadow-lg py-2 z-[9999]">
        <div class="container-1320 mx-auto">
            {{ $slot }}
        </div>
        </div>
    </div>
    <script>
       function stickyHeader() {
        return {
            isSticky: false,
            initStickyHeader() {
                window.addEventListener('scroll', () => {
                    this.isSticky = window.scrollY > this.$refs.header.offsetHeight;
                });
            }
        }
    }
    </script>
    <style>
        [x-cloak] { display: none; }
    </style>
