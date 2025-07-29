// Utility for extracting and executing <script> tags from HTML content
// Usage: extractScriptData(wrapper) and executeScriptsAfterInteraction(scriptData, wrapper)

/**
 * Extracts <script> tags from a DOM node, removes them, and returns their data.
 * @param {HTMLElement} wrapper - The DOM node containing potential <script> tags.
 * @returns {Array} Array of script data objects: { attributes: {}, content: string }
 */
export function extractScriptData(wrapper) {
    const scripts = wrapper.querySelectorAll("script");
    const scriptData = [];

    scripts.forEach(oldScript => {
        const scriptInfo = {
            attributes: {},
            content: oldScript.textContent
        };
        // Store all attributes
        Array.from(oldScript.attributes).forEach(attr => {
            scriptInfo.attributes[attr.name] = attr.value;
        });
        scriptData.push(scriptInfo);
        // Remove the original script to prevent double loading
        oldScript.remove();
    });
    return scriptData;
}

/**
 * Executes scripts after page load and user interaction.
 * @param {Array} scriptData - Array of script data objects.
 * @param {HTMLElement} wrapper - The DOM node to append scripts to.
 */
export function executeScriptsAfterInteraction(scriptData, wrapper) {
    let scriptsExecuted = false;
    let pageLoaded = false;
    let userInteracted = false;

    // Check if page is loaded
    if (document.readyState === "complete") {
        pageLoaded = true;
    } else {
        window.addEventListener("load", () => {
            pageLoaded = true;
            checkAndExecuteScripts();
        });
    }

    // Function to check conditions and execute scripts
    function checkAndExecuteScripts() {
        if (scriptsExecuted) {
            return;
        }
        // Only execute scripts if page is loaded AND user has interacted
        if (pageLoaded && userInteracted) {
            // Execute all stored scripts
            scriptData.forEach(scriptInfo => {
                const newScript = document.createElement("script");
                // Set all attributes
                Object.keys(scriptInfo.attributes).forEach(attrName => {
                    newScript.setAttribute(attrName, scriptInfo.attributes[attrName]);
                });
                // Set script content
                newScript.textContent = scriptInfo.content;
                // Append to wrapper to execute
                wrapper.appendChild(newScript);
            });
            scriptsExecuted = true;
        }
    }

    // Event listeners for user interaction
    const interactionEvents = ["mousedown", "mousemove", "keypress", "scroll", "touchstart", "click"];
    interactionEvents.forEach(eventType => {
        document.addEventListener(eventType, () => {
            if (!userInteracted) {
                userInteracted = true;
                checkAndExecuteScripts();
            }
        }, { once: true, passive: true });
    });

    // Initial check (but won't execute without interaction)
    checkAndExecuteScripts();
} 