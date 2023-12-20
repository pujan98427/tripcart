<script setup lang="ts">
import { ref } from '@vue/reactivity';
import ChevronDownSvg from '@/svgs/ChevronDownSvg.vue';

interface PropsInterface {
    isActive?: boolean;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    isActive: false,
});

const activeAccordion = ref(props.isActive);
</script>

<template>
    <div
        class="flex justify-between items-center gap-4 cursor-pointer"
        @click="activeAccordion = !activeAccordion"
    >
        <slot name="AccodionTitle"></slot>
        <span class="text-base-50 rotate-180 transition-all duration-300 ease-in-out" :class="{ 'rotate-0': activeAccordion }">
            <ChevronDownSvg />
        </span>
    </div>

    <div class="transition-all duration-300 ease-in-out" v-if="activeAccordion">
        <slot></slot>
    </div>
</template>
