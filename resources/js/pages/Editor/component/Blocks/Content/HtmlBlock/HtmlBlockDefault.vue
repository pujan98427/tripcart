<script lang="ts" setup>
import {
    reactive,
    watch,
    computed,
    onMounted,
    ref,
    onUnmounted,
    nextTick,
} from "vue";

interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings: Object;
    style_settings: Object;
}
interface Styles {
    spacingTop: string;
    spacingBottom: string;
}
const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
    userBlockId: null,
    layout_settings: null,
    style_settings: null,
});

const styles = reactive<Styles>({
    spacingTop:
        props.style_settings &&
        props.style_settings[0] &&
        props.style_settings[0].options
            ? props.style_settings[0].options["top"].value + "px"
            : "96px",
    spacingBottom:
        props.style_settings &&
        props.style_settings[0] &&
        props.style_settings[0].options
            ? props.style_settings[0].options["bottom"].value + "px"
            : "0px",
});

const contentRef = ref(null);

// Observer for dynamically added iframes
const createIframeObserver = () => {
    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            mutation.addedNodes.forEach((node) => {
                if (node.nodeName === "IFRAME") {
                    handleIframe(node);
                }
            });
        });
    });

    return observer;
};

// Handle iframe security attributes
const handleIframe = (iframe) => {
    // Get existing sandbox attribute or create new one
    let sandbox = iframe.getAttribute("sandbox") || "";

    // Add necessary permissions if not present
    const requiredPermissions = [
        "allow-scripts",
        "allow-same-origin",
        "allow-presentation",
        "allow-popups",
        "allow-forms",
    ];

    requiredPermissions.forEach((permission) => {
        if (!sandbox.includes(permission)) {
            sandbox += ` ${permission}`;
        }
    });

    // Set the updated sandbox attribute
    iframe.setAttribute("sandbox", sandbox.trim());

    // Add other necessary attributes
    iframe.setAttribute("loading", "lazy");

    // Handle specific domains
    const src = iframe.src || "";
    if (src.includes("calendly.com")) {
        iframe.setAttribute("allow", "camera; microphone; fullscreen; payment");
    }
};

const processedContent = computed(() => {
    const content = props.layout_settings?.[0]?.value;
    if (!content) return "";

    const temp = document.createElement("div");
    temp.innerHTML = content;

    // Handle existing iframes
    const iframes = temp.getElementsByTagName("iframe");
    Array.from(iframes).forEach(handleIframe);

    // Mark scripts for processing
    const scripts = temp.getElementsByTagName("script");
    Array.from(scripts).forEach((script) => {
        if (script.src) {
            script.setAttribute("data-src", script.src);
            script.removeAttribute("src"); // Prevent immediate execution
        }
    });

    return temp.innerHTML;
});

// Handle script loading and execution
const processScripts = () => {
    if (!contentRef.value) return;

    const scripts = contentRef.value.querySelectorAll("script[data-src]");
    scripts.forEach((script) => {
        const newScript = document.createElement("script");
        newScript.src = script.getAttribute("data-src");
        newScript.async = true;

        // Handle specific scripts
        if (script.src.includes("calendly.com")) {
            newScript.onload = () => {
                // Start observing after Calendly script loads
                startObservingIframes();
            };
        }

        document.body.appendChild(newScript);
        script.remove();
    });
};

// Start observing for dynamically added iframes
const startObservingIframes = () => {
    if (!contentRef.value) return;

    const observer = createIframeObserver();
    observer.observe(contentRef.value, {
        childList: true,
        subtree: true,
    });

    // Store observer for cleanup
    return observer;
};

let iframeObserver = null;

const executeScripts = () => {
    if (!contentRef.value) return;

    // Find all script tags in the content
    const scriptTags = contentRef.value.getElementsByTagName("script");
    Array.from(scriptTags).forEach((oldScript) => {
        // Create a new script element
        const newScript = document.createElement("script");

        // Copy all attributes from old script to new script
        Array.from(oldScript.attributes).forEach((attr) => {
            newScript.setAttribute(attr.name, attr.value);
        });

        // Copy the content from old script to new script
        newScript.innerHTML = oldScript.innerHTML;

        // Replace old script with new one
        oldScript.parentNode.replaceChild(newScript, oldScript);
    });
};

onMounted(() => {
    executeScripts();
    iframeObserver = startObservingIframes();
});

watch(
    () => props.layout_settings?.[0]?.value,
    () => {
        // Clean up previous observer
        if (iframeObserver) {
            iframeObserver.disconnect();
        }

        // Use nextTick to ensure DOM is updated
        nextTick(() => {
            executeScripts();
            iframeObserver = startObservingIframes();
        });
    },
);
watch(
    props,
    () => {
        styles.spacingTop =
            props.style_settings &&
            props.style_settings[0] &&
            props.style_settings[0].options
                ? props.style_settings[0].options["top"].value + "px"
                : "96px";
        styles.spacingBottom =
            props.style_settings &&
            props.style_settings[0] &&
            props.style_settings[0].options
                ? props.style_settings[0].options["bottom"].value + "px"
                : "0px";
    },
    { deep: true },
);

onUnmounted(() => {
    if (iframeObserver) {
        iframeObserver.disconnect();
    }
});
</script>

<template>
    <component :is="'style'">
        #userBlockLayout-{{ index }} { --spacingTop:{{ styles.spacingTop }};
        --spacingBottom:{{ styles.spacingBottom }}; }
        {{ props.style_settings[1] ? props.style_settings[1].value : "" }}
    </component>
    <div
        class="html-block m-[var(--section-spacing)] md:mt-[var(--spacingTop)] mb-[var(--spacingBottom)]"
        
    >
        <div class="container-1320 mx-auto ">
            <div
                v-if="props.layout_settings?.[0]?.value"
                v-html="props.layout_settings[0].value"
                class="html-content"
                ref="contentRef"
            ></div>
        </div>
    </div>
</template>

<style>
.html-content {
    width: 100%;
}

.html-content iframe {
    max-width: 100%;
    border: 0;
}
</style>
