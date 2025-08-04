<div>
    @if(isJqueryEnabled())
    <script>
        // Function to load jQuery
        function loadJQuery() {
            if (window.jQuery) return; // Already loaded

            const script = document.createElement('script');
            script.setAttribute('fetchpriority', 'high');
            script.src = "{{ isDevEnv() ? asset('js/jquery.min.js') . '?v=' . config('app.app_version') :  secure_asset('js/jquery.min.js') . '?v=' . config('app.app_version') }}";
            script.onload = () => {
            };
            document.head.appendChild(script);
        }

        // Only trigger once
        function setupLazyJQueryLoad() {
            const events = ['click', 'scroll', 'mousemove', 'keydown', 'touchstart'];
            const onFirstInteraction = () => {
            loadJQuery();
            events.forEach(event => window.removeEventListener(event, onFirstInteraction));
            };
            events.forEach(event => window.addEventListener(event, onFirstInteraction, { once: true }));
        }

        setupLazyJQueryLoad();
    </script>

    @endif
    @if($customScriptHeader)
        <script>
            (function() {
                // Global script registry to prevent duplicates
                window.loadedScripts = window.loadedScripts || new Set();
                let scriptsLoaded = false;

                // First, add only HTML elements (non-script) immediately
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = {!! json_encode($customScriptHeader) !!};

                // Add only non-script elements immediately
                Array.from(tempDiv.children).forEach(element => {
                    if (element.tagName !== 'SCRIPT') {
                        document.head.appendChild(element.cloneNode(true));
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

                        document.head.appendChild(newScript);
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