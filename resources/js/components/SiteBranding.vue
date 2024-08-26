<script setup lang="ts">
import { computed } from 'vue';

type NameType = string | { name: string };
interface PropsInterface {
    main?: boolean;
    location?: NameType;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    location: '/login',
});

const logoURL = computed<string>(() => {
    get: return props.main
        ? '/images/tripCartLogoMain.svg'
        : '/images/tripCartLogo.svg';
});
// TravelSassLogo
const logoWidth = computed<number>(() => {
    return props.main ? 246 : 175;
});

const logoHeight = computed<number>(() => {
    return props.main ? 56 : 40;
});
</script>

<template>
    <div class="" v-once>
        <h1 class="inline-flex text-5xl">
            <router-link :to="props.location" class="inline-block"
                ><img
                    :width="logoWidth"
                    :height="logoHeight"
                    class="mx-auto w-full"
                    :src="logoURL"
                    alt="site logo"
            /></router-link>
        </h1>
    </div>
</template>
