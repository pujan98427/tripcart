<div>
    @if($customScriptFooter)
        <script>
            let customScriptLoaded = false;

            document.addEventListener('DOMContentLoaded', function() {
                // Define elements that should trigger script loading
                const interactiveElements = document.querySelectorAll('a, button, input, select, .interactive');

                // Load on hover or touch
                interactiveElements.forEach(element => {
                    element.addEventListener('mouseenter', loadCustomScript, { once: true });
                    element.addEventListener('touchstart', loadCustomScript, { once: true });
                });

                // Fallback: Load after 5 seconds if no interaction
                setTimeout(loadCustomScript, 10000);

                function loadCustomScript() {
                    if (customScriptLoaded) return;
                    customScriptLoaded = true;

                    try {
                        const script = document.createElement('script');
                        script.textContent = {!! json_encode($customScriptFooter) !!};
                        script.setAttribute('data-custom-loaded', 'true');
                        document.head.appendChild(script);
                    } catch (error) {
                        console.error('Error loading custom script:', error);
                    }
                }
            });
        </script>
    @endif
</div>
