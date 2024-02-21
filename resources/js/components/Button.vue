<script setup lang="ts">
import { computed } from "@vue/reactivity";

interface ButtonProps {
    buttonType?: "button" | "submit" | "reset";
    grow?: boolean;
    classes?: string;
    disabled?: boolean;
}

const props = withDefaults(defineProps<ButtonProps>(), {
    buttonType: "button",
    grow: false,
    classes: "",
    disabled: false,
});

const classes = computed<string>(() => {
    let className = "";
    if (props.grow) {
        className = `${className} w-full`;
    }
    if (props.classes) {
        className = `${className} ${props.classes}`;
    }
    return className.trim();
});

const emits = defineEmits<{
    (event: "buttonClicked"): void;
}>();

const emitElseSubmit = (): void => {
    if (props.buttonType !== "submit") {
        emits("buttonClicked");
    }
};
</script>

<template>
    <button
        :type="props.buttonType"
        class="group rounded border text-white border-primary-100 bg-primary-100 font-medium transition-all hover:bg-white hover:text-primary-100"
        :class="classes"
        @click="emitElseSubmit"
        :disabled="props.disabled"
    >
        <slot></slot>
    </button>
</template>
