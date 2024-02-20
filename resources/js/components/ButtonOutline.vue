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
    <button
        :type="props.buttonType"
        class="group relative overflow-hidden inline-flex shadow-1 items-center gap-2 rounded border  text-base-70 border-base-30 font-medium transition-all hover:bg-primary-100 hover:text-white hover:border-primary-100"
        :class="classes"
        @click="emitElseSubmit"
    >
       
       
            <slot></slot>
       
    </button>
</template>
