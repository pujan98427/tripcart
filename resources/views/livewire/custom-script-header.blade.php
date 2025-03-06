
<div>
    @if($customScriptHeader)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Wait for everything to load (images, styles, etc.)
                window.addEventListener('load', function() {
                    // Add 5 second delay
                    setTimeout(() => {
                        try {
                            const script = document.createElement('script');
                            script.textContent = {!! json_encode($customScriptHeader) !!};
                            script.setAttribute('data-custom-delayed', 'true');
                            document.head.appendChild(script);
                        } catch (error) {
                            console.error('Error loading delayed custom script:', error);
                        }
                    }, 5000); // 5 second delay
                });
            });
        </script>
    @endif
</div>
