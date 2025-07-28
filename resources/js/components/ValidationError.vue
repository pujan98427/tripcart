<script setup lang="ts">
import ErrorSvg from '../svgs/EmailErrorSvg.vue';

interface PropsInterface {
    error?:string,
    errors?: Array<string>,
    field?: string,
    class?: string,
}

const props = defineProps<PropsInterface>();
</script>

<template>
    <span
        class="text-alert-red text-sm flex items-start my-2"
        :class="props.class"
        v-if="props.errors"
        v-for="(error, index) in props.errors"
        :key="index"
    >
        <span class="inline-block mr-2 align-middle">
            <ErrorSvg />
        </span>
        {{ props.field ? `The ${props.field} field is required`:  error }}
    </span>
    <span
        class="text-alert-red text-sm flex items-start my-2"
        :class="props.class"
        v-if="props.error"
    >
        <span class="inline-block mr-2 align-middle">
            <ErrorSvg />
        </span>
        {{ error }}
    </span>
</template>
