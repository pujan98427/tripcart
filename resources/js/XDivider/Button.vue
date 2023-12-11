<script setup>
import { computed } from "@vue/reactivity";
const props = defineProps({
    buttonType: {
        type: String,
        required: false,
        default: "button",
    },
    grow: {
        type: Boolean,
        required: false,
        default: false,
    },
    classes: {
        type: String,
        required: false,
    },
    IsFrontEndWheel: {
        type: Boolean,
        required: false,
        default: false,
    },
});
const classes = computed({
    get: () => {
        let className = "";
        if (props.grow) {
            className = `${className} w-full`;
        }
        if (props.classes) {
            className = `${className} ${props.classes}`;
        }
        return className.trim();
    },
});
const emits = defineEmits(["buttonClicked"]);
const emitElseSubmit = () => {
    if (props.buttonType !== "submit") {
        emits("buttonClicked");
    }
};
</script>

<template>
    <button
        :type="props.buttonType"
        class="rounded-lg border shadow-1 inline-block align-middle cursor-pointer text-white hover:bg-transparent border-primary-500 bg-primary-500 hover:text-primary-500"
        :class="classes"
        @click="emitElseSubmit"
    >
        <slot></slot>
    </button>
</template>