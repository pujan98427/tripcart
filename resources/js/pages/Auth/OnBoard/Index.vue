<script setup lang="ts">
import { onMounted, onUnmounted, ref } from "vue";
import useAuthHelper from "@/composables/useAuthHelper";
import { useEventBus } from "@/eventBus";

const { redirectIfAuthenticated } = useAuthHelper();
const disabled = ref(true);
const { onEvent, offEvent } = useEventBus();
onMounted(() => {
    redirectIfAuthenticated();
    onEvent("enableLink", () => {
        disabled.value = false;
    });
});

onUnmounted(() => {
    offEvent("enableLink");
});
</script>

<template>
    <div class="m-10">
        <div class="flex gap-4 mb-4">
            <router-link @enable-link="disabled" active-class="active" :to="{name:'agency-info'}">Website Setup</router-link>
            <component :is="disabled ? 'span' : 'router-link'" active-class="active" :to="{name:'website-info'}">Website Information</component>
            <component :is="disabled ? 'span' : 'router-link'" active-class="active" :to="{name:'agency-address'}">Business Address</component>
        </div>
        <hr>
        <div class="mt-4">
            <router-view/>
        </div>
    </div>
</template>
<style scoped>
.active {
    color: red;
}
</style>
