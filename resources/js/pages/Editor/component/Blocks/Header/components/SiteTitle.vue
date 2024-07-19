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
    stickyMenu?:boolean;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    site_logo: "/images/TravelSassLogoMain.svg",
    site_logo_width: "120",
    site_title: "Travel SaaS",
    site_tagline: "Awesome Site",
    show_title: false,
    show_tagline: false,
    centered: false,
    stickyMenu:false
});
</script>
<template>
    <component :is="'style'">
        .trip_cart_Title{
            --logoMaxWidth: {{ props.site_logo_width }}px;

        }
    </component>
    <div class="trip_cart_Title site-branding gap-4" :class="props.centered ? 'text-center':'flex md:items-center flex-col md:flex-row'" v-if="props.site_logo || props.show_title || props.show_tagline" >
        <a class="inline-block no-underline max-w-[var(--logoMaxWidth)] " href="#" v-if="props.site_logo" >
            <img
                alt="Trip Cart Logo"
                class="mx-auto "
                :class="props.stickyMenu ? 'max-h-[50px]':''"
                :src="props.site_logo"
            />
        </a>
        <div class="">
            <p class="">
                <a class=" text-5xl inline-block text-[clamp(32px,5vw,var(--siteTitleFontSize))] font-semibold no-underline"
                :class="props.stickyMenu ? 'text-base-100':'text-[rgb(var(--siteTitleColor))]'"
                v-if="props.show_title">
                    {{ props.site_title }}
                </a>
            </p>
            <p class="mt-1.5  text-[clamp(14px,5vw,var(--siteTaglineFontSize))]"
            :class="props.stickyMenu ? 'text-base-80':'text-[rgb(var(--siteTaglineColor))]'"
            v-if="props.show_tagline">{{ props.site_tagline }}</p>

        </div>
    </div>
</template>


