<script setup>
import ErrorSvg from "../svgs/EmailErrorSvg.vue";

const props = defineProps({
    property: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <span
        class="text-alert-red text-sm flex items-center my-2"
        v-if="props.property.$error"
        v-for="(error, index) in props.property.$errors"
        :key="index"
    >
        <span class="inline-block mr-2 align-middle">
            <ErrorSvg />
        </span>
        {{ error.$message }}
    </span>
</template>
