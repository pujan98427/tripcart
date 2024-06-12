<script setup>
import { ref, onMounted, onUnmounted, watch } from "vue";

let isSticky = ref(false);
let header = ref(null);

onMounted(() => {
    header.value = document.querySelector(".site-header");
});

watch(
    () => header.value,
    (newVal, oldVal) => {
        if (newVal) {
            const checkScroll = () => {
                isSticky.value = window.scrollY > newVal.offsetHeight;
            };

            window.addEventListener("scroll", checkScroll);

            onUnmounted(() => {
                window.removeEventListener("scroll", checkScroll);
            });
        }
    },
    { immediate: true },
);
</script>
<template>
    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 translate-y-10"
        enter-to-class="transform opacity-100 translate-y-0"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 translate-y-0"
        leave-to-class="transform opacity-0 translate-y-10"
    >
        <template v-if="isSticky">
            <div
                class="bg-white top-[79px] left-[321px] right-0 shadow-4 fixed z-[9999] transition-all"
            >
                <div class="container-1320 mx-auto">
                    <nav
                        aria-label="Global"
                        class="flex items-center justify-between py-2"
                    >
                        <slot></slot>
                    </nav>
                </div>
            </div>
        </template>
    </transition>
</template>
