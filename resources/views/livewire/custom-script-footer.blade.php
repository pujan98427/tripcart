<div>
    @if($customScriptFooter)
        <script>
            (function() {
                // Global script registry to prevent duplicates
                window.loadedScripts = window.loadedScripts || new Set();
                let scriptsLoaded = false;

                // First, add only HTML elements (non-script) immediately
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = {!! json_encode($customScriptFooter) !!};

                // Add only non-script elements immediately
                Array.from(tempDiv.children).forEach(element => {
                    if (element.tagName !== 'SCRIPT') {
                        document.body.appendChild(element.cloneNode(true));
                    }
                });

                function loadScripts() {
                    if (scriptsLoaded) return;
                    scriptsLoaded = true;

                    const scripts = tempDiv.getElementsByTagName('script');
                    Array.from(scripts).forEach(oldScript => {
                        // For external scripts, check URL
                        const scriptKey = oldScript.src || oldScript.textContent;
                        if (window.loadedScripts.has(scriptKey)) {
                            console.log('Script already loaded:', scriptKey);
                            return;
                        }

                        const newScript = document.createElement('script');
                        
                        // Copy script attributes
                        Array.from(oldScript.attributes).forEach(attr => {
                            newScript.setAttribute(attr.name, attr.value);
                        });

                        // Handle external scripts
                        if (oldScript.src) {
                            newScript.src = oldScript.src;
                            newScript.async = true;
                            window.loadedScripts.add(oldScript.src);
                        } else {
                            // Handle inline scripts
                            newScript.textContent = oldScript.textContent;
                            window.loadedScripts.add(oldScript.textContent);
                        }

                        // Add load error handling
                        newScript.onerror = () => {
                            console.error('Script failed to load:', scriptKey);
                            window.loadedScripts.delete(scriptKey);
                        };

                        document.body.appendChild(newScript);
                    });
                }

                // Load scripts on user interaction
                const handleInteraction = () => {
                    loadScripts();
                    // Remove listeners after first interaction
                    ['mousemove', 'click', 'scroll', 'touchstart'].forEach(event => {
                        document.removeEventListener(event, handleInteraction);
                    });
                };

                // Add interaction listeners
                ['mousemove', 'click', 'scroll', 'touchstart'].forEach(event => {
                    document.addEventListener(event, handleInteraction, { once: true });
                });
            })();
        </script>
    @endif
</div>