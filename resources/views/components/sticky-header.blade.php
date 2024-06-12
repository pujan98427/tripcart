
    <div x-data="stickyHeader()" x-init="initStickyHeader" class="hidden transition-all duration-300 ease-in-out shadow-4 py-2 -top-[200px]" :class="{ 'bg-white is_sticky': isSticky, ' hidden': !isSticky }" x-transition:enter="transition ease-out duration-500 transform" x-transition:enter-start="-translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-500 transform" x-transition:leave-start="translate-y-0" x-transition:leave-end="-translate-y-full" >
        <div class="container-1320 mx-auto">
            {{ $slot }}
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
