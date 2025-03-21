<script setup lang="ts">
import { onMounted, onUnmounted, computed } from 'vue';

interface PropsInterface {
    heading?: string;
    subheading?: string;
    subheadingAction?: () => void;
    left?: boolean;
    pointedArrow?: boolean;
    pointedArrowBottom?: boolean;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    left: false,
    pointedArrow: true,
    pointedArrowBottom: false,
});


const emit = defineEmits<{
    (e: 'outside'): void;
    (e: 'markAsRead'): void;
}>();

const emitAfterClickOutside = (event): void => {
    if (!event.target.closest('.header-dropdown--card')) {
        emit('outside');
    }
};

onMounted(() => {
    window.addEventListener('click', emitAfterClickOutside, false);
});

onUnmounted(() => {
    window.removeEventListener('click', emitAfterClickOutside, false);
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
        class="bg-white shadow-2 rounded-lg w-full py-4 absolute  header-dropdown--card"
        :class="props.pointedArrow ?? 'top-[calc(100%_+_11px)]' "
    >
        <span v-if="props.pointedArrow"
            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute border-transparent border-b-white "
            :class="props.left ? 'right-6' : 'left-1/2 -translate-x-1/2'"
        ></span>
        <div
            class="flex items-center justify-between mb-3 px-6"
            v-if="headingPanel"
        >
            <h2 class="text-base-100 text-3xl" v-if="props.heading">
                {{ props.heading }}
            </h2>
            <button
                class="text-base-100 text-sm underline decoration-base-500 decoration-solid hover:text-primary-100 hover:decoration-primary-500 hover:underline-offset-2"
                v-if="props.subheading"
                @click="emit('markAsRead')"
            >
                Mark all as read
            </button>
        </div>

        <slot></slot>
        <span v-if="props.pointedArrowBottom"
            class="border-8 -bottom-4 inline-block w-[7.08px] h-2.5] absolute border-transparent border-t-white "
            :class="props.left ? 'right-6' : 'left-1/2 -translate-x-1/2'"
        ></span>
    </div>
</template>
