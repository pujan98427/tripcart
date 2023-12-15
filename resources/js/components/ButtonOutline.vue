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
        class="rounded-lg font-semibold border shadow-1 inline-block align-middle text-base-70 border-base-30 cursor-pointer text-white hover:bg-primary-100 hover:text-white"
        :class="classes"
        @click="emitElseSubmit"
    >
        <slot></slot>
    </button>
</template>
