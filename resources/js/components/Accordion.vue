<script setup lang="ts">
import { ref, watch } from 'vue';
import ChevronDownSvg from '@/svgs/ChevronDownSvg.vue';

interface PropsInterface {
    isActive?: boolean;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    isActive: false,
});

const activeAccordion = ref<boolean>(false);

watch(() => props.isActive, () => activeAccordion.value = props.isActive);
</script>

<template>
    <div class="">
        <div class="flex justify-between items-center gap-4 cursor-pointer" @click="activeAccordion = !activeAccordion">
            <slot name="AccodionTitle"></slot>
            <span class="text-base-50 transition-all duration-300 ease-in-out"
                :class="activeAccordion ? 'rotate-0' : 'rotate-180'">
                <ChevronDownSvg />
            </span>
        </div>

        <div class="transition-all duration-300 ease-in-out" v-if="activeAccordion ">
            <slot></slot>
        </div>
    </div>
</template>
