<script setup lang="ts">
import { reactive } from "vue";

interface PropsInterface {
    site_logo: string;
    site_title: string;
    site_tagline: string;
    show_title: boolean;
    show_tagline: boolean;
    centered: boolean;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    site_logo: "/images/TravelSassLogoMain.svg",
    site_title: "Travel SaaS",
    site_tagline: "Awesome Site",
    show_title: false,
    show_tagline: false,
});
</script>
<template>
    <div class="trip_cart_Title  gap-4" :class="props.centered ? 'text-center':'flex flex-col md:flex-row'" >
        <a class="inline-block" href="#" v-if="props.site_logo">
            <img
                alt="Travel SaaS Logo"
                class="mx-auto w-full"
                height="56"
                :src="props.site_logo"
                width="246"
            />
        </a>
        <div class="">
            <h1 class="text-5xl">
                <a class="text-[rgb(var(--siteTitleColor))] text-[clamp(32px,45.07vw,var(--siteTitleFontSize))]"
                v-if="props.show_title">
                    {{ props.site_title }}
                </a>
            </h1>
            <p class="mt-1.5 text-[rgb(var(--siteTaglineColor))] text-[clamp(14px,45.07vw,var(--siteTaglineFontSize))]" v-if="props.show_tagline">{{ props.site_tagline }}</p>

        </div>
    </div>
</template>


