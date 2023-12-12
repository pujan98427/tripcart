<script setup>
const props = defineProps({
    label: {
        type: String,
        required: false,
    },
});
defineEmits(["clicked"]);
</script>

<template>
        <button
            type="button"
            class=" inline-flex max-[767px]:text-sm items-center justify-center rounded-lg shadow-1 py-2.5 font-semibold px-4 border border-[#D0D5DD] w-full hover:label-primary-400 hover:border-primary-400 hover:text-primary-500 cursor-pointer "
        >
            <slot></slot>
           
            <span class="pl-3" v-if="props.label">{{ props.label }}</span>
        </button>
</template>
