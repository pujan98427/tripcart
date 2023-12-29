<script setup lang="ts">
import { computed } from '@vue/reactivity';

interface ButtonProps {
    buttonType?: string;
    grow?: boolean;
    classes?: string;
    IsFrontEndWheel?: boolean;
}

const props = withDefaults(defineProps<ButtonProps>(), {
    buttonType: 'button',
    grow: false,
    classes: '',
    IsFrontEndWheel: false,
});

const classes = computed<string>(() => {
    let className = '';
    if (props.grow) {
        className = `${className} w-full`;
    }
    if (props.classes) {
        className = `${className} ${props.classes}`;
    }
    return className.trim();
});
const emits = defineEmits<{
    (event: 'buttonClicked'): void;
}>();

const emitElseSubmit = () => {
    if (props.buttonType !== 'submit') {
        emits('buttonClicked');
    }
};
</script>

<template>
    <!-- <button
        :type="props.buttonType"
        class="rounded-lg font-semibold border shadow-1 inline-block align-middle   cursor-pointer  hover:bg-primary-100 hover:text-white"
        :class="classes"
        @click="emitElseSubmit"
    >
        <slot></slot>
    </button> -->
    <button
        :type="props.buttonType"
        class="group relative  overflow-hidden rounded-lg border-2 text-primary-100 border-primary-100  font-medium transition-all  hover:bg-primary-100 hover:text-white hover:border-primary-100"
        :class="classes"
        @click="emitElseSubmit"
    >
    <span class="absolute inset-0 rounded-lg border-0 border-primary-100 transition-all duration-100 ease-linear group-hover:border-[25px] group-hover:z-[1]"></span>
        <span class="relative z-[1] inline-flex items-center gap-2"><slot></slot></span>
    </button>
</template>
