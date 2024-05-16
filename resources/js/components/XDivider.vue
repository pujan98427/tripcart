<script setup lang="ts">
interface PropsInterface {
    text?: string;
    seperator?: boolean;
    fullWidth?: boolean;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    seperator: false,
    fullWidth: false,
});
</script>

<template>
    <span
        v-if="props.separator"
        class="separator block border-t border-base-20 my-6 mx-4"
    ></span>
    <div
        v-else
        class="excurlo-OR-divider  font-medium mx-auto  text-base-50 text-center "
        :class="props.fullWidth ? 'w-full before:border-base-20 ' : ' w-[40%] md:w-[24%] before:border-base-50'"
    >
        <span class="px-3" v-if="props.text">{{ props.text }}</span>
    </div>
</template>
