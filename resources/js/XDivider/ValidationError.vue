<script setup>
import ErrorSvg from "../svgs/EmailErrorSvg.vue";

const props = defineProps({
    errors: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <span
        class="text-alert-red text-sm flex items-start my-2"
        v-if="props.errors"
        v-for="(error, index) in props.errors"
        :key="index"
    >
        <span class="inline-block mr-2 align-middle">
            <ErrorSvg />
        </span>
        {{ error }}
    </span>
</template>
