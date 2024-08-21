<script setup lang="ts">
import { ref, computed, nextTick, onMounted } from "vue";
import { useElementSize } from "@vueuse/core";
import { iframeProps } from "./helper/iframe";

const props = defineProps(iframeProps);

const iframeRef = ref<HTMLIFrameElement>();
const hasLoad = ref(false);
const iframeBody = ref();

const { height: bodyHeight } = useElementSize(iframeBody);

const onLoad = () => {
    nextTick(() => {
        cloneParentHead();
        props.styles?.forEach((el) => {
            insertStyle(iframeRef.value, el);
        });

        // Add import files
        props.importFiles?.forEach((file) => {
            insertImportFile(iframeRef.value, file);
        });

        hasLoad.value = true;
        nextTick(() => {
            iframeBody.value = iframeRef.value?.contentWindow?.document.body;
        });
    });
    
};
const containerStyle = computed(() => {
    const width = props.width === "auto" ? "100%" : props.width;
    const height =
        props.height === "auto" ? `${bodyHeight.value}px` : props.height;
    return {
        width,
        height,
        maxHeight: props.maxHeight,
    };
});

const cloneParentHead = () => {
    const parentHead = iframeRef.value?.contentWindow?.parent.document.head;
    const iframeHead = iframeRef.value?.contentDocument?.head;

    if (parentHead && iframeHead) {
        const styles = parentHead.querySelectorAll("style, link[rel='stylesheet']");
        styles.forEach((style) => {
            iframeHead.appendChild(style.cloneNode(true));
        });
    }
};

const insertStyle = (target: HTMLIFrameElement, style: string) => {
    const styleEl = document.createElement("style");
    styleEl.innerHTML = style;
    styleEl.type = "text/css";
    target?.contentWindow?.document
        .getElementsByTagName("head")
        .item(0)
        ?.appendChild(styleEl);
    return styleEl;
};

const insertImportFile = (target: HTMLIFrameElement, file: string) => {
    const fileType = file.split('.').pop();
    let fileEl;

    if (fileType === 'css') {
        fileEl = document.createElement("link");
        fileEl.rel = "stylesheet";
        fileEl.href = file;
    } else if (fileType === 'js') {
        fileEl = document.createElement("script");
        fileEl.src = file;
        fileEl.type = "text/javascript";
    }

    if (fileEl) {
        target?.contentWindow?.document
            .getElementsByTagName("head")
            .item(0)
            ?.appendChild(fileEl);
    }
};

</script>

<template>
    <div class="tripcart-iframe mx-auto transition-all duration-300 ease-in-out ">
        <div
           
            v-show="$slots.default"
            class="min-h-[calc(100%_-_79px)] h-full"
        >
            <iframe
                ref="iframeRef"
                class="tripcart-iframe__body"
                :style="iframeStyle"
                :onload="onLoad"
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
        </div>
    </div>
</template>
<style lang="scss" scoped>
.tripcart-iframe {
    &__body {
        display: block;
        width: 100%;
        border: 0;
        height: 100vh;
    }
}

</style>
