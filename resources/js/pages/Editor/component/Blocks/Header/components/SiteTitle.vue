<script setup lang="ts">
import { reactive } from "vue";

interface PropsInterface {
    site_logo: string;
    site_logo_width: string;
    site_title: string;
    site_tagline: string;
    show_title: boolean;
    show_tagline: boolean;
    centered: boolean;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    site_logo: "/images/TravelSassLogoMain.svg",
    site_logo_width: "120",
    site_title: "Travel SaaS",
    site_tagline: "Awesome Site",
    show_title: false,
    show_tagline: false,
    centered: false,
});
</script>
<template>
    <component :is="'style'">
        .trip_cart_Title{
            --logoMaxWidth: {{ props.site_logo_width }}px;

        }
    </component>
    <div class="trip_cart_Title  gap-4" :class="props.centered ? 'text-center':'flex flex-col md:flex-row'" >
        <a class="inline-block no-underline max-w-[var(--logoMaxWidth)] " href="#" v-if="props.site_logo" >
            <img
                alt="Trip Cart Logo"
                class="mx-auto "
                :src="props.site_logo"
                :width="props.site_logo_width"
            />
        </a>
        <div class="">
            <p class="">
                <a class="text-[rgb(var(--siteTitleColor))] text-5xl inline-block text-[clamp(32px,45.07vw,var(--siteTitleFontSize))] no-underline"
                v-if="props.show_title">
                    {{ props.site_title }}
                </a>
            </p>
            <p class="mt-1.5 text-[rgb(var(--siteTaglineColor))] text-[clamp(14px,45.07vw,var(--siteTaglineFontSize))]" v-if="props.show_tagline">{{ props.site_tagline }}</p>

        </div>
    </div>
</template>


