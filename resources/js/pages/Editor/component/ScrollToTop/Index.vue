<script setup lang="ts">
import { ref, onMounted, onUnmounted } from "vue";
import AlignTopArrowSvg from "@/svgs/AlignTopArrowSvg.vue";

const showScrollTop = ref(false);

function handleScroll() {
    showScrollTop.value = window.scrollY > 300 ? true : false;
}

function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: "smooth",
    });
}

onMounted(() => {
    window.addEventListener("scroll", handleScroll);
});

onUnmounted(() => {
    window.removeEventListener("scroll", handleScroll);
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
                    class="w-[rgb(var(--scroll-to-top-size))] h-[rgb(var(--scroll-to-top-size))]"
                />
            </span>
        </div>
    </transition>
</template>


