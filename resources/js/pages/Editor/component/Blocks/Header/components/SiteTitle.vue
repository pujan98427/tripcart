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
    site_logo: "/images/tripCartLogoMain.svg",
    site_logo_width: "120",
    site_title: "Tripcart",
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
        <a class="inline-block no-underline flex-shrink-0 max-w-[var(--logoMaxWidth)] " href="javascript:void(0)" v-if="props.site_logo" >
            <img
            alt="Tripcart Logo"
                class="mx-auto "
                :class="props.stickyMenu ? 'max-h-[50px]':''"
                :src="props.site_logo"
            />
        </a>
        <div class="">
            <p class="leading-none">
                <a class="inline-block leading-none text-4xl [font-size:var(--siteTitleFontSize)] font-semibold no-underline"
                :class="props.stickyMenu ? 'text-base-100':'text-[rgb(var(--siteTitleColor))]'"
                v-if="props.show_title">
                    {{ props.site_title }}
                </a>
            </p>
            <p class="mt-1.5 text-sm md:[font-size:var(--siteTaglineFontSize)] "
            :class="props.stickyMenu ? 'text-base-80':'text-[rgb(var(--siteTaglineColor))]'"
            v-if="props.show_tagline">{{ props.site_tagline }}</p>

        </div>
    </div>
</template>


