<style>
    .notice-bar {
        --noticebar-color: {{ $backgroundColor }};
    }
</style>

<div class="notice-bar">
    @if (! is_null($title) && $title !== "")
        <div
            x-data="noticeBar"
            x-cloak
            x-bind="dialogue"
            x-transition
            class="relative shadow-[0px_-12px_24px_0px_#00000014] sm:pr-6 bg-[var(--noticebar-color)]"
        >
            <div
                class="container-1320 mx-auto flex sm:flex-row flex-col items-center sm:justify-center max-lg:px-6  py-3 sm:py-2 gap-2 sm:gap-4 "
            >
                <p class="text-tc_xs text-center sm:text-left md:text-tc_sm text-white notice-bar-title">
                    {{ $title }}
                </p>
                @if ($buttonLabel)
                <a
                    href="{{ $buttonLink }}"
                    target="{{ $openInNewTab ? '_blank' : '_self' }}"
                    class="py-[4px] sm:py-[9px] font-semibold  text-center notice-bar-button px-4 transition-all duration-300 text-[var(--noticebar-color)] text-tc_xs border-transparent border whitespace-nowrap hover:border-white bg-white hover:bg-transparent hover:text-white rounded"
                >
                    {{ $buttonLabel }}
                </a>
                @endif
            </div>
            <button x-bind="close" class="absolute w-3 h-3 flex  transition-all duration-300 notice-bar-close-button  top-3  sm:top-2/4 text-tc_xs sm:-translate-y-1/2 opacity-60 text-white hover:opacity-100 right-4">
                <x-svgs.CrossSvg />
            </button>
        </div>
        @push("scripts")
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('noticeBar', () => ({
                    state: Alpine.$persist('active').as('noticeBarState'),
                    lastActionTime:
                        Alpine.$persist(null).as('noticeBarLastClosed'),

                    init() {
                        this.checkConsentStatus();
                        this.dispatchEvent();
                    },

                    checkConsentStatus() {
                        if (
                            this.lastActionTime &&
                            this.state !== 'active'
                        ) {
                            try {
                                const actionDate = new Date(
                                    this.lastActionTime,
                                );
                                const currentDate = new Date();

                                // For production: use days
                                const hoursDifference = Math.floor(
                                    (currentDate - actionDate) /
                                        (1000 * 60 * 60 )
                                );

                                if (hoursDifference >= 24) {
                                    this.resetState();
                                }
                            } catch (error) {
                                console.error(
                                    'Error checking consent status:',
                                    error,
                                );
                                this.resetState();
                            }
                        }
                    },

                    resetState() {
                        this.state = 'active';
                        this.lastActionTime = null;
                    },

                    handleAction(newState) {
                        this.state = newState;
                        this.lastActionTime = new Date().toISOString();
                        this.dispatchEvent();
                    },

                    // Controls visibility of the banner
                    dialogue: {
                        ['x-show']() {
                            return this.state === 'active';
                        },
                        ['x-transition:enter']() {
                            return 'transition ease-out duration-300';
                        },
                        ['x-transition:enter-start']() {
                            return 'transform translate-y-full opacity-0';
                        },
                        ['x-transition:enter-end']() {
                            return 'transform translate-y-0 opacity-100';
                        },
                        ['x-transition:leave']() {
                            return 'transition ease-in duration-300';
                        },
                        ['x-transition:leave-start']() {
                            return 'transform translate-y-0 opacity-100';
                        },
                        ['x-transition:leave-end']() {
                            return 'transform translate-y-full opacity-0';
                        },
                    },

                    close: {
                        ['@click']() {
                            this.handleAction('closed');
                        },
                    },

                    dispatchEvent() {
                        const detail = {
                            state: this.state,
                            lastActionTime: this.lastActionTime,
                        };

                        window.dispatchEvent(
                            new CustomEvent('noticeBar', { detail }),
                        );
                    },
                }));
            });

            window.addEventListener('noticeBar', (event) => {
                const { state, lastActionTime } = event.detail;

                switch (state) {
                    case 'closed':
                        // Handle closed state
                        break;
                    case 'active':
                        // Handle active state
                        break;
                    
                }
            });
        </script>
    @endpush
    @endif
</div>
