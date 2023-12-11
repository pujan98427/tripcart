<script setup lang="ts">
import {computed} from "vue";

const props = defineProps({
    white: {
        type: Boolean,
        required: false,
    },
    location: {
        type: [String, Object],
        required: false,
        default: { name: "login" },
    },
});
const logoURL = computed(() => {
    get: return props.white
        ? "/images/coachpodiumLogoWhite.svg"
        : "/images/coachpodiumLogo.svg";
});
const logoWidth = computed(() => {
    return props.white ? 165 : 248;
});
const logoHeight = computed(() => {
    return props.white ? 32 : 48;
});
</script>

<template>
    <div class="coach-branding" v-once>
        <h1 class="coach-branding__logo text-5xl text-center">
            <router-link :to="props.location" class="inline-block"
            ><img
                :width="logoWidth"
                :height="logoHeight"
                class="mx-auto w-full"
                :src="logoURL"
                alt="Coach Podium Logo"
            /></router-link>
        </h1>
    </div>
</template>