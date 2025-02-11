<div  
x-data="cookieConsent" x-cloak    x-bind="dialogue"
x-transition
class=" bg-white fixed bottom-0 left-0 right-0 z-50 shadow-[0px_-12px_24px_0px_#00000014]">
    <div class="max-w-[937px] mx-auto flex items-center justify-between p-4 ">
        <p class="text-sm">We use cookies to ensure that we give you the best experience on our website. <a href="#" target="_blank" class="font-semibold text-[#515064]">Privacy Policy</a></p>
        <button   x-bind="accept"  class="py-2.5 px-14 bg-[#232242] text-[rgb(var(--white-color))] rounded">Got It</button>
    </div>
</div>
@push('scripts')
<script>
    document.addEventListener("alpine:init", () => {
    Alpine.data('cookieConsent', () => ({
        // Persistent state management - will retain value across page reloads
        state: Alpine.$persist('unknown').as('cookieConsent'),

        // Initialize when component mounts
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

// Example of how to listen for cookie consent changes elsewhere in your application
document.addEventListener('cookieConsent', (event) => {
    console.log('Cookie consent status:', event.detail)
    // You can add additional logic here based on the consent status
    switch(event.detail) {
        case 'accepted':
            // Initialize tracking scripts, etc.
            break
        case 'declined':
            // Disable tracking scripts, etc.
            break
        case 'unknown':
            // Default state handling
            break
    }
})
</script>
@endpush