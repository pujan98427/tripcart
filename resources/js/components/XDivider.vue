<script setup lang="ts">
interface PropsInterface {
    text?: string;
    seperator?: boolean;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    seperator: false,
});
</script>

<template>
    <span
        v-if="props.separator"
        class="separator block border-t border-light my-6 mx-4"
    ></span>
    <div
        v-else
        class="coach-OR-divider w-[24%] font-medium mx-auto my-3 text-base-50 text-center"
    >
        <span class="px-3" v-if="props.text">{{ props.text }}</span>
    </div>
</template>
