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
        class="rounded-lg border shadow-1 inline-block align-middle cursor-pointer text-white hover:bg-transparent border-primary-100 bg-primary-100 hover:text-primary-100"
        :class="classes"
        @click="emitElseSubmit"
    >
        <slot></slot>
    </button>
</template>
