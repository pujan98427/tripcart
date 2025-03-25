<script lang="ts" setup>
import { reactive, watch, onMounted, ref, onUnmounted, nextTick } from "vue";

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
        props.style_settings?.[0]?.options?.["top"]?.value + "px" || "96px",
    spacingBottom:
        props.style_settings?.[0]?.options?.["bottom"]?.value + "px" || "0px",
});

const contentRef = ref(null);

// Handle script execution
const executeScripts = () => {
    if (!contentRef.value) return;

    const scriptTags = contentRef.value.getElementsByTagName("script");
    Array.from(scriptTags).forEach((oldScript) => {
        const newScript = document.createElement("script");
        
        // Copy attributes
        Array.from(oldScript.attributes).forEach((attr) => {
            newScript.setAttribute(attr.name, attr.value);
        });

        // Copy content
        newScript.innerHTML = oldScript.innerHTML;

        // Replace script
        oldScript.parentNode.replaceChild(newScript, oldScript);
    });

    // Handle iframes after script execution
    handleIframes();
};

// Handle iframes
const handleIframes = () => {
    if (!contentRef.value) return;

    const iframes = contentRef.value.getElementsByTagName("iframe");
    Array.from(iframes).forEach((iframe) => {
        let sandbox = iframe.getAttribute("sandbox") || "";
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

        iframe.setAttribute("sandbox", sandbox.trim());
        iframe.setAttribute("loading", "lazy");

        // Add specific permissions for Calendly
        if (iframe.src?.includes("calendly.com")) {
            iframe.setAttribute("allow", "camera; microphone; fullscreen; payment");
        }
    });
};

// Lifecycle hooks
onMounted(() => {
    executeScripts();
});

// Watch for content changes
watch(
    () => props.layout_settings?.[0]?.value,
    () => {
        nextTick(() => {
            executeScripts();
        });
    }
);

// Watch for style changes
watch(
    props,
    () => {
        styles.spacingTop =
            props.style_settings?.[0]?.options?.["top"]?.value + "px" || "96px";
        styles.spacingBottom =
            props.style_settings?.[0]?.options?.["bottom"]?.value + "px" || "0px";
    },
    { deep: true }
);
</script>

<template>
    <component :is="'style'">
        #userBlockLayout-{{ index }} {
            --spacingTop: {{ styles.spacingTop }};
            --spacingBottom: {{ styles.spacingBottom }};
        }
        {{ props.style_settings[1]?.value || "" }}
    </component>

    <div
        class="html-block m-[var(--section-spacing)] md:mt-[var(--spacingTop)] mb-[var(--spacingBottom)]"
    >
        <div class="container-1320 mx-auto">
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