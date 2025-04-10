<script setup lang="ts">
interface PropsInterface {
    filled?: boolean;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    filled: false,
});
</script>

<template>
<svg width="12" height="11" viewBox="0 0 12 11" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M5.82578 0L4.45036 4.05836L0.2621 4.1459L3.60031 6.74164L2.38724 10.8541L5.82578 8.4L9.26432 10.8541L8.05125 6.74164L11.3895 4.1459L7.2012 4.05836L5.82578 0Z" fill="currentcolor"/>
</svg>

</template>
