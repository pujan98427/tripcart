<style>
    body>.skiptranslate,
    .goog-logo-link,
    .gskiptranslate,
    .goog-te-gadget span,
    .goog-te-banner-frame,
    #goog-gt-tt,
    .goog-te-balloon-frame,
    div#goog-gt- {
        display: none !important;
    }

    body:has(.skiptranslate) {
        position: initial !important;
        min-height: initial !important;
        top: auto !important;
    }

    .goog-te-gadget {
        color: transparent !important;
        font-size: 0px;
    }

    .goog-text-highlight {
        background: none !important;
        box-shadow: none !important;
    }

    .google-translate-element select {
        background: transparent;
        color: rgb(var(--base-color-100));
        border: none;
        font-weight: bold;
        padding: 0;
        cursor: pointer;
        max-width: 80px;
        box-shadow: none !important;
    }
</style>

<div id="google_translate_element_{{$source}}" x-data="initGoogleTranslate($el)" x-init="init()" class="google-translate-element items-center justify-center gap-2.5 {{$source === 'main' ? 'fixed z-[999999999] right-0 top-[calc(50%+60px)] -translate-y-1/2 p-2.5 bg-white rounded-s-[50px] border border-gray-200 shadow-2 hidden lg:flex' : ''}}">
    <div class="flex items-center justify-center">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 3H8.88L8 0H2C1.46957 0 0.960859 0.210714 0.585786 0.585786C0.210714 0.960859 0 1.46957 0 2V15C0 15.5304 0.210714 16.0391 0.585786 16.4142C0.960859 16.7893 1.46957 17 2 17H9L10 20H18C18.5304 20 19.0391 19.7893 19.4142 19.4142C19.7893 19.0391 20 18.5304 20 18V5C20 4.46957 19.7893 3.96086 19.4142 3.58579C19.0391 3.21071 18.5304 3 18 3ZM5.17 12.59C4.08526 12.59 3.04496 12.1591 2.27793 11.3921C1.51091 10.625 1.08 9.58474 1.08 8.5C1.08 7.41526 1.51091 6.37496 2.27793 5.60793C3.04496 4.84091 4.08526 4.41 5.17 4.41C6.21 4.41 7.16 4.78 7.91 5.5L8 5.54L6.75 6.72L6.69 6.67C6.4 6.4 5.91 6.08 5.17 6.08C3.86 6.08 2.79 7.17 2.79 8.5C2.79 9.83 3.86 10.92 5.17 10.92C6.54 10.92 7.13 10.05 7.29 9.46H5.08V7.91H9.03L9.04 8C9.08 8.19 9.09 8.38 9.09 8.59C9.09 10.94 7.5 12.59 5.17 12.59ZM11.2 10.88C11.53 11.5 11.94 12.06 12.39 12.58L11.85 13.11L11.2 10.88ZM11.97 10.12H11L10.67 9.08H14.66C14.66 9.08 14.32 10.39 13.1 11.82C12.58 11.2 12.21 10.59 11.97 10.12ZM19 18C19 18.2652 18.8946 18.5196 18.7071 18.7071C18.5196 18.8946 18.2652 19 18 19H11L13 17L12.19 14.23L13.11 13.31L15.79 16L16.5 15.27L13.81 12.59C14.71 11.56 15.41 10.34 15.73 9.08H17V8.04H13.36V7H12.32V8.04H10.36L9.18 4H18C18.2652 4 18.5196 4.10536 18.7071 4.29289C18.8946 4.48043 19 4.73478 19 5V18Z" fill="#21759B" />
        </svg>
        <div class="loading-spinner absolute inset-0 flex items-center justify-center z-10" style="display: none;">
            <svg class="mr-3 -ml-1 size-5 animate-spin text-[rgb(var(--primary-color-100))]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function initGoogleTranslate(googleTranslateElement) {
        const loadingSpinner = googleTranslateElement.querySelector('.loading-spinner');
        let isLoading = false;
        let isLoaded = false;

        // Define the callback function Google will use
        window.googleTranslateElementInit = function() {
            if (googleTranslateElement.id === 'google_translate_element_main') {
                new google.translate.TranslateElement({
                    pageLanguage: 'en',
                    layout: google.translate.TranslateElement.InlineLayout.HORIZONTAL
                }, 'google_translate_element_main');
            } else if (googleTranslateElement.id === 'google_translate_element_mobile') {
                new google.translate.TranslateElement({
                    pageLanguage: 'en',
                    layout: google.translate.TranslateElement.InlineLayout.HORIZONTAL
                }, 'google_translate_element_mobile');
            }

            // Remove loading indicator when done
            loadingSpinner.style.display = 'none';
            isLoaded = true;
        };

        function load() {
            if (isLoaded || isLoading) return Promise.resolve();

            // Create a global tracking variable to ensure script is loaded only once
            if (!window.googleTranslateScriptPromise) {
                window.googleTranslateScriptPromise = new Promise((resolve, reject) => {
                    // Check if script is already in the document
                    if (document.querySelector('script[src*="translate.google.com/translate_a/element.js"]')) {
                        resolve();
                        return;
                    }

                    isLoading = true;
                    loadingSpinner.style.display = 'flex';
                    
                    const script = document.createElement('script');
                    script.type = 'text/javascript';
                    script.src = '//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
                    script.async = true;
                    script.onload = resolve;
                    script.onerror = (error) => {
                        loadingSpinner.style.display = 'none';
                        isLoading = false;
                        const errorMsg = document.createElement('span');
                        errorMsg.className = 'translate-error';
                        errorMsg.textContent = 'Failed to load translator';
                        googleTranslateElement.appendChild(errorMsg);
                        reject(error);
                    };
                    document.head.appendChild(script);
                });
            } else {
                isLoading = true;
                loadingSpinner.style.display = 'flex';
            }
            
            return window.googleTranslateScriptPromise
                .then(() => {
                    // Individual component cleanup after shared script loads
                    loadingSpinner.style.display = 'none';
                    isLoaded = true;
                })
                .catch(error => {
                    loadingSpinner.style.display = 'none';
                    isLoading = false;
                    throw error;
                });
        }

        return {
            init() {
                // Keep click event as backup and for users who need it sooner
                googleTranslateElement.addEventListener('click', () => {
                    load().catch(error => console.error('Failed to load Google Translate:', error));
                });

                // Load after a delay using requestIdleCallback (or setTimeout as fallback)
                if ('requestIdleCallback' in window) {
                    // Load during browser idle time (best option)
                    requestIdleCallback(() => {
                        // Add a small delay to ensure critical content loads first
                        setTimeout(() => {
                            load().catch(error => console.error('Failed to load Google Translate:', error));
                        }, 3000); // 3 second delay
                    }, {
                        timeout: 5000
                    }); // 5 second timeout for requestIdleCallback
                } else {
                    // Fallback for browsers without requestIdleCallback
                    setTimeout(() => {
                        load().catch(error => console.error('Failed to load Google Translate:', error));
                    }, 3000); // 3 second delay
                }
            }
        }
    }
</script>
@endpush

