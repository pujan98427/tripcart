<script setup lang="ts">
import { ref, onMounted, onUnmounted } from "vue";
import AlignTopArrowSvg from "@/svgs/AlignTopArrowSvg.vue";

const showScrollTop = ref(false);
const iframe = document.querySelector(".tripcart-iframe__body") as HTMLIFrameElement | null;
const iframeDocument = iframe?.contentDocument || iframe?.contentWindow.document;
function handleScroll() {
    showScrollTop.value = iframe.contentWindow.scrollY > 300 ? true : false;
}

function scrollToTop() {
    iframe.contentWindow.scrollTo({
        top: 0,
        behavior: "smooth",
    });
}

onMounted(() => {
    iframeDocument.addEventListener("scroll", handleScroll);
});

onUnmounted(() => {
    iframeDocument.removeEventListener("scroll", handleScroll);
});
</script>
<template>
    <transition
        enter-active-class="transition-transform duration-300 ease "
        leave-active-class="transition-transform duration-700 ease"
        enter-from-class="opacity-0 transform translate-y-full absolute"
        enter-to-class="opacity-100 transform translate-y-0 "
        leave-from-class="opacity-100 transform translate-y-0  "
        leave-to-class="opacity-0 transform translate-y-full "
    >
        <div
            v-if="showScrollTop"
            class="scroll-to-top cursor-pointer fixed right-[var(--scroll-to-top-right-offset)] bottom-[var(--scroll-to-top-bottom-offset)]"
        >
            <span
                class="inline-flex items-center justify-center w-[calc(var(--scroll-to-top-size)_+_20px)] text-[rgb(var(--white-color))] h-[calc(var(--scroll-to-top-size)_+_20px)] transition-all duration-300 ease-in-out rounded-full bg-[rgb(var(--scroll-to-top-bg))] hover:opacity-95"
                @click="scrollToTop"
            >
                <AlignTopArrowSvg
                    class="w-[var(--scroll-to-top-size)] h-[var(--scroll-to-top-size)]"
                />
            </span>
        </div>
    </transition>
</template>
