<script setup lang="ts">
import { computed } from "@vue/reactivity";

interface ButtonProps {
    buttonType?: "button" | "submit" | "reset";
    grow?: boolean;
    classes?: string;
    IsFrontEndWheel?: boolean;
    danger?: boolean;
}

const props = withDefaults(defineProps<ButtonProps>(), {
    buttonType: "button",
    grow: false,
    classes: "",
    IsFrontEndWheel: false,
    danger: false,
});

const classes = computed<string>(() => {
    let className = "";
    if (props.grow) {
        className = `${className} w-full`;
    }

    if (props.danger) {
        className = `${className} text-alert-red border-alert-red hover:bg-alert-red hover:text-white hover:border-alert-red`;
    } else {
        className = `${className} text-primary-100 border-primary-100 hover:bg-primary-100 hover:text-white hover:border-primary-100`;
    }

    if (props.classes) {
        className = `${className} ${props.classes}`;
    }
    return className.trim();
});
const emits = defineEmits<{
    (event: "buttonClicked"): void;
}>();

const emitElseSubmit = () => {
    if (props.buttonType !== "submit") {
        emits("buttonClicked");
    }
};
</script>

<template>
    <button
        :type="props.buttonType"
        class="group relative overflow-hidden rounded border font-medium transition-all"
        :class="classes"
        @click="emitElseSubmit"
    >
        <slot></slot>
    </button>
</template>
