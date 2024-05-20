<script setup lang="ts">
import { computed } from "vue";

interface PropsInterface {
    modelValue: Object | boolean | string | number;
    value: Object | boolean | string | number;
    label: string;
}

const props = defineProps<PropsInterface>();

let model = computed({
    get: () => props.modelValue,
    set: (value) => emit("update:modelValue", value),
});

const emit = defineEmits(["update:modelValue"]);
</script>

<template>
    <input
        class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
        type="checkbox"
        v-model="model"
        :value="value"
    />
    <span class="text-base-100 ml-3 font-medium text-sm cursor-pointer">{{
        label
    }}</span>
</template>
