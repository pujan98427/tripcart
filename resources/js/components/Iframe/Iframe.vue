<script setup lang="ts">
import { ref, computed, nextTick, onMounted } from "vue";
import { useElementSize } from "@vueuse/core";
import { iframeProps } from "./helper/iframe";

const props = defineProps(iframeProps);
const iframeRef = ref<HTMLIFrameElement | null>(null);
const hasLoad = ref(false);
const iframeBody = ref();
const { height: bodyHeight } = useElementSize(iframeBody);

onMounted(() => {
    const iframe = iframeRef.value;

    if (!iframe) return;

    // Handle both load and DOMContentLoaded events for better cross-browser compatibility
    if (iframe.contentDocument?.readyState === 'complete') {
        insertHeadContent(iframe);
    } else {
        iframe.addEventListener('load', () => {
            insertHeadContent(iframe);
        });
        iframe.contentDocument?.addEventListener('DOMContentLoaded', () => {
            insertHeadContent(iframe);
        });
    }
});

const insertHeadContent = (iframe: HTMLIFrameElement) => {
    const iframeHead = iframe.contentDocument?.head;
    const parentHead = iframe.contentWindow?.parent.document.head;

    if (parentHead && iframeHead) {
        const styles = parentHead.querySelectorAll("style, link[rel='stylesheet']");
        styles.forEach(style => {
            iframeHead.appendChild(style.cloneNode(true));
        });
    }

    // Insert Styles
    props.styles?.forEach((el) => insertStyle(iframe, el));

    // Insert Import Files
    props.importFiles?.forEach((file) => insertImportFile(iframe, file));

    hasLoad.value = true;
    iframeBody.value = iframe.contentWindow?.document.body;
};

const insertStyle = (iframe: HTMLIFrameElement, style: string) => {
    const styleEl = document.createElement("style");
    styleEl.innerHTML = style;
    styleEl.type = "text/css";
    iframe?.contentWindow?.document
        .getElementsByTagName("head")
        .item(0)
        ?.appendChild(styleEl);
    return styleEl;
};

const insertImportFile = (iframe: HTMLIFrameElement, file: string) => {
    const fileType = file.split(".").pop();

    if (fileType === "css") {
        const linkEl = document.createElement("link");
        linkEl.rel = "stylesheet";
        linkEl.href = file;
        iframe?.contentWindow?.document
            .getElementsByTagName("head")
            .item(0)
            ?.appendChild(linkEl);
    } else if (fileType === "js") {
        const scriptEl = document.createElement("script");
        scriptEl.src = file;
        scriptEl.type = "text/javascript";
        iframe?.contentWindow?.document
            .getElementsByTagName("head")
            .item(0)
            ?.appendChild(scriptEl);
    }
};

</script>

<template>
    <iframe
        ref="iframeRef"
        class="tripcart-iframe__body mx-auto transition duration-300 ease-in-out"
        sandbox="allow-same-origin allow-scripts allow-popups allow-forms allow-modals allow-top-navigation allow-presentation"

    >
            <Teleport
                v-if="hasLoad"
                :to="iframeRef?.contentWindow?.document.head"
            >
            
        </Teleport>
            <Teleport
                v-if="hasLoad"
                :to="iframeRef?.contentWindow?.document.body"
            >
            <slot />
        </Teleport>
    </iframe>
     
</template>
<style lang="scss" scoped>
.tripcart-iframe {
    &__body {
        display: block;
        width: 100%;
        border: 0;
        height: 100%;
        // padding-bottom: 79px;
    }
}

</style>
