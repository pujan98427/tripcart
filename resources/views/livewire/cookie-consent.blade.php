@if (!is_null($consentMessage) && $consentMessage !== '')
<div  
x-data="cookieConsent" x-cloak    x-bind="dialogue"
x-transition
class=" bg-white fixed bottom-0 left-0 right-0 z-50 shadow-[0px_-12px_24px_0px_#00000014]">
    <div class="max-w-[937px] mx-auto flex items-center justify-between p-4 ">
        <p class="text-sm">{{ $consentMessage }}
            @if ($pageName)
                <a href="{{'/'.$privacyPageUrl.'/'}} " target="_blank" class="font-semibold text-[#515064]">{{$pageName}}</a>
            @endif
        </p>
        <button   x-bind="accept"  class="py-2.5 px-14 bg-[#232242] hover:bg-[#232242]/90 text-[rgb(var(--white-color))] rounded">{{ $buttonLabel }}</button>
    </div>
</div>
@push('scripts')
<script>
    document.addEventListener("alpine:init", () => {
    Alpine.data('cookieConsent', () => ({
        state: Alpine.$persist('unknown').as('cookieConsent'),
        init() {
            this.dispatchEvent()
        },
        // Controls visibility of the banner
        dialogue: {
            ['x-show']() {
                return this.state === 'unknown'
            },
            // Add transition properties
            ['x-transition:enter']() {
                return 'transition ease-out duration-300'
            },
            ['x-transition:enter-start']() {
                return 'transform translate-y-full opacity-0'
            },
            ['x-transition:enter-end']() {
                return 'transform translate-y-0 opacity-100'
            },
            ['x-transition:leave']() {
                return 'transition ease-in duration-300'
            },
            ['x-transition:leave-start']() {
                return 'transform translate-y-0 opacity-100'
            },
            ['x-transition:leave-end']() {
                return 'transform translate-y-full opacity-0'
            }
        },

        // Accept button handler
        accept: {
            ['@click']() {
                this.state = 'accepted'
                this.dispatchEvent()
            }
        },

        // Decline button handler (if you need it)
        decline: {
            ['@click']() {
                this.state = 'declined'
                this.dispatchEvent()
            }
        },

        // Dispatch custom event when state changes
        dispatchEvent() {
            document.dispatchEvent(new CustomEvent('cookieConsent', {
                detail: this.state,
                bubbles: true
            }))
        }
    }))
})
    document.addEventListener('cookieConsent', (event) => {
        console.log('Cookie consent status:', event.detail)
        switch(event.detail) {
            case 'accepted':
                break
            case 'declined':
                break
            case 'unknown':
                break
        }
    })
</script>
@endpush
@endif