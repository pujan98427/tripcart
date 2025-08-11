<script setup>
defineProps({
    label: { type: String, required: true },
    labelFor: { type: String, required: false },
    description: { type: String, default: "" },
    alignLabel: { type: String, default: "self-center" },
});
</script>

<!-- FormRow.vue -->
<template>
    <div class="lg:grid lg:grid-cols-[minmax(0,280px)_1fr] gap-x-8 w-full">
        <!-- Label -->
        <div class="row-start-1 row-end-2" :class="alignLabel">
            <label :for="labelFor" class="text-sm font-semibold text-base-100">
                {{ label }}
            </label>
        </div>

        <!-- Input slot -->
        <div class="mt-2 lg:mt-0 row-start-1 row-end-2">
            <slot name="input"></slot>
        </div>

        <!-- Description -->
        <div
            v-if="description"
            class="col-start-1 col-end-3 row-start-2 row-end-3 lg:grid lg:grid-cols-[minmax(0,280px)_1fr] gap-x-8 mt-2"
        >
            <span
                class="inline-block text-xs text-base-70 row-start-1 row-end-2 col-start-2 col-end-2"
            >
                {{ description }}
            </span>
        </div>
    </div>
</template>