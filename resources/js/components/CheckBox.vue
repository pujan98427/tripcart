<script setup lang="ts">
interface PropsInterface {
    label?: string;
    cssClass?: string;
    modelValue: Object | boolean | string | number;
}

const props = defineProps<PropsInterface>();

defineEmits(['update:modelValue']);
const unique: string = Math.random().toString(36).slice(2);
</script>

<template>
    <div class="inline-flex items-center">
        <span class="inline-flex items-center">
            <input
                class="hidden simple-checkbox1"
                type="checkbox"
                :checked="props.modelValue"
                @change="$emit('update:modelValue', $event.target.checked)"
                :id="unique"
            />
            <label
                :for="unique"
                class="rounded-md border bg-white border-base-20 w-5 h-5 cursor-pointer"
            ></label>
        </span>
        <label
            v-if="props.label"
            :for="unique"
            class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
            :class="cssClass"
        >
            {{ props.label }}
        </label>
    </div>
</template>
