<script setup lang="ts">
import { ref, watch } from 'vue';
import ChevronDownSvg from '@/svgs/ChevronDownSvg.vue';

interface PropsInterface {
    isActive?: boolean;
    class?: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    isActive: false,
    class: '',
});

const activeAccordion = ref<boolean>(props.isActive);

watch(() => props.isActive, () => activeAccordion.value = props.isActive);
</script>

<template>
    <div class="">
        <div class="flex justify-between items-center gap-4 cursor-pointer"  :class="class"
        @click="activeAccordion = !activeAccordion">
            <slot name="AccodionTitle"></slot>
            <div class="flex items-center gap-2.5">
                <slot name="action"></slot>
                <span class="text-base-50 transition-all duration-300 ease-in-out"
                    :class="activeAccordion ? 'rotate-0' : 'rotate-180'">
                    <ChevronDownSvg />
                </span>

            </div>
        </div>
        <transition enter-active-class="transition ease-out duration-100"
                enter-from-class="transform opacity-0 scale-95"
                enter-to-class="transform opacity-100 scale-100"
                leave-active-class="transition ease-in duration-75"
                leave-from-class="transform opacity-100 scale-100"
                leave-to-class="transform opacity-0 scale-95">
                <div class="transition-all duration-300 ease-in-out" v-if="activeAccordion ">
                    <slot></slot>
                </div>
        </transition>
    </div>
</template>
