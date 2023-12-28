<script setup lang="ts">
import { computed } from '@vue/reactivity';

interface ButtonProps {
    buttonType?: "button" | "submit" | "reset";
    grow?: boolean;
    classes?: string;
}

const props = withDefaults(defineProps<ButtonProps>(), {
    buttonType: 'button',
    grow: false,
    classes: '',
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

const emitElseSubmit = (): void => {
    if (props.buttonType !== 'submit') {
        emits('buttonClicked');
    }
};
</script>

<template>
    <button
        :type="props.buttonType"
        class="group relative  overflow-hidden rounded-lg border-2 text-white border-primary-100 bg-primary-100  font-medium transition-all  hover:bg-white hover:text-primary-100"
        :class="classes"
        @click="emitElseSubmit"
    >
    <span class="absolute inset-0 rounded-lg border-0 border-white transition-all duration-100 ease-linear group-hover:border-[25px] group-hover:z-[1]"></span>
        <span class="relative z-[1]"><slot></slot></span>
    </button>
</template>
