<script setup lang="ts">
import { computed } from 'vue';

type NameType = string | { name: string };
interface PropsInterface {
    white?: boolean;
    location?: NameType;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    location: '/login',
});

const logoURL = computed<string>(() => {
    get: return props.white
        ? '/images/coachpodiumLogoWhite.svg'
        : '/images/TravelSassLogo.svg';
});

const logoWidth = computed<number>(() => {
    return props.white ? 165 : 248;
});

const logoHeight = computed<number>(() => {
    return props.white ? 32 : 48;
});
</script>

<template>
    <div class="coach-branding" v-once>
        <h1 class="coach-branding__logo text-5xl">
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
