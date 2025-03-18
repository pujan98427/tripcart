<div id="google_translate_element" x-data="initGoogleTranslate($el)" x-init="init()" class="google-translate-element fixed scroll-to-top cursor-pointer z-[999999999] right-[var(--scroll-to-top-right-offset)] top-1/2 -translate-y-1/2">
    <h1 class="text-2xl font-bold text-red-200">Google Translate</h1>
</div>

@push('scripts')
<script>
    function initGoogleTranslate(googleTranslateElement) {
        let isLoading = false;
        let isLoaded = false;
        
        // Define the callback function Google will use
        window.googleTranslateElementInit = function() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                autoDisplay: true,
                layout: google.translate.TranslateElement.InlineLayout.HORIZONTAL
            }, 'google_translate_element');
            
            // Remove loading indicator when done
            googleTranslateElement.classList.remove('loading');
            isLoaded = true;
        };
        
        function load() {
            if (isLoaded || isLoading) return Promise.resolve();
            
            isLoading = true;
            googleTranslateElement.classList.add('loading');
            
            // Add a small loading text indicator
            const loadingIndicator = document.createElement('span');
            loadingIndicator.className = 'translate-loading';
            loadingIndicator.textContent = 'Loading translator...';
            googleTranslateElement.appendChild(loadingIndicator);
            
            return new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.type = 'text/javascript';
                script.src = '//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
                script.async = true;
                script.onload = resolve;
                script.onerror = (error) => {
                    googleTranslateElement.classList.remove('loading');
                    isLoading = false;
                    const errorMsg = document.createElement('span');
                    errorMsg.className = 'translate-error';
                    errorMsg.textContent = 'Failed to load translator';
                    googleTranslateElement.appendChild(errorMsg);
                    reject(error);
                };
                document.head.appendChild(script);
            });
        }

        return {
            init() {
                // Use click instead of mouseenter for more intentional loading
                googleTranslateElement.addEventListener('click', () => {
                    load().catch(error => console.error('Failed to load Google Translate:', error));
                });
            }
        }
    }
</script>
@endpush