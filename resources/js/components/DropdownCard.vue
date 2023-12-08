<script setup lang="ts">
import { computed } from "@vue/reactivity";
import { onMounted, onUnmounted } from "vue";

const props = defineProps({
    heading: {
        type: String,
        required: false,
    },
    subheading: {
        type: String,
        required: false,
    },
    subheadingAction: {
        type: Function,
        required: false,
    },
    left: {
        type: Boolean,
        required: false,
        default: false,
    },
});

const emit = defineEmits<{
    (e: "outside"): void;
    (e: "markAsRead"): void;
}>();

const emitAfterClickOutside = (event) => {
    if (!event.target.closest(".header-dropdown--card")) {
        emit("outside");
    }
};

onMounted(() => {
    window.addEventListener("click", emitAfterClickOutside, false);
});

onUnmounted(() => {
    window.removeEventListener("click", emitAfterClickOutside, false);
});

const headingPanel = computed<boolean>(() => {
    if (props.heading) {
        return true;
    }
    return false;
});
</script>

<template>
    <div
        class="bg-white shadow-2 rounded-lg w-full py-4 absolute top-[calc(100%_+_17px)] header-dropdown--card"
    >
		<span
            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute border-transparent border-b-white"
            :class="props.left ? 'right-8' : 'left-1/2 -translate-x-1/2'"
        ></span>
        <div
            class="flex items-center justify-between mb-3 px-6"
            v-if="headingPanel"
        >
            <h2 class="text-base-500 text-3xl" v-if="props.heading">
                {{ props.heading }}
            </h2>
            <button
                class="text-base-500 text-sm underline decoration-base-500 decoration-solid hover:text-primary-500 hover:decoration-primary-500 hover:underline-offset-2"
                v-if="props.subheading"
                @click="emit('markAsRead')"
            >
                Mark all as read
            </button>
        </div>

        <slot></slot>
    </div>
</template>