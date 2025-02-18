<div>
    @if (! is_null($consentMessage) && $consentMessage !== "")
        <div
            x-data="cookieConsent"
            x-cloak
            x-bind="dialogue"
            x-transition
            class="bg-white fixed bottom-0 left-0 right-0 z-[99999] shadow-[0px_-12px_24px_0px_#00000014]"
        >
            <div
                class="container-1320 mx-auto flex sm:flex-row flex-col sm:items-center sm:justify-center py-4 gap-4 sm:gap-14"
            >
                <p class="text-sm">
                    {{ $consentMessage }}
                    @if ($pageName)
                        <a
                            href="{{ "/" . $privacyPageUrl . "/" }} "
                            target="_blank"
                            class="font-semibold text-[#515064] underline underline-offset-4 hover:underline-offset-[6px] hover:text-[rgb(var(--primary-color-100))]"
                        >
                            {{ $pageName }}
                        </a>
                    @endif
                </p>
                <button
                    x-bind="accept"
                    class="py-2.5 px-14 text-tc_sm whitespace-nowrap bg-[#232242] hover:bg-[#232242]/90 text-[rgb(var(--white-color))] rounded"
                >
                    {{ $buttonLabel }}
                </button>
            </div>
        </div>
        @push("scripts")
            <script>
                document.addEventListener('alpine:init', () => {
                    Alpine.data('cookieConsent', () => ({
                        state: Alpine.$persist('unknown').as('cookieConsent'),
                        lastActionTime:
                            Alpine.$persist(null).as('cookieConsentTime'),

                        init() {
                            this.checkConsentStatus();
                            this.dispatchEvent();
                        },

                        checkConsentStatus() {
                            if (
                                this.lastActionTime &&
                                this.state !== 'unknown'
                            ) {
                                try {
                                    const actionDate = new Date(
                                        this.lastActionTime,
                                    );
                                    const currentDate = new Date();

                                    // For production: use days
                                    const daysDifference = Math.floor(
                                        (currentDate - actionDate) /
                                            (1000 * 60 * 60 * 24),
                                    );

                                    if (daysDifference >= 59) {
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
                            this.state = 'unknown';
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
                                return this.state === 'unknown';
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

                        accept: {
                            ['@click']() {
                                this.handleAction('accepted');
                            },
                        },

                        decline: {
                            ['@click']() {
                                this.handleAction('declined');
                            },
                        },

                        dispatchEvent() {
                            const detail = {
                                state: this.state,
                                lastActionTime: this.lastActionTime,
                            };

                            window.dispatchEvent(
                                new CustomEvent('cookieConsent', { detail }),
                            );
                        },
                    }));
                });

                window.addEventListener('cookieConsent', (event) => {
                    const { state, lastActionTime } = event.detail;

                    switch (state) {
                        case 'accepted':
                            // Handle accepted state
                            break;
                        case 'declined':
                            // Handle declined state
                            break;
                        case 'unknown':
                            // Handle unknown state
                            break;
                    }
                });
            </script>
        @endpush
    @endif
</div>
