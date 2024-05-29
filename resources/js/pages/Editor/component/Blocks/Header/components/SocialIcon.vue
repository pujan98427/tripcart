<script setup lang="ts">
import { reactive } from "vue";
import TwitterSvgVue from "@/svgs/TwitterSvg.vue";
import FacebookSvgVue from "@/svgs/FacebookSvg.vue";
import InstagramSvgVue from "@/svgs/InstagramSvg.vue";
interface Styles {
    siteTitleColor: String;
    siteTaglineColor: String;
    siteTitleFont: String;
    siteTaglineFont: String;
}
const styles = reactive<Styles>({
    siteTitleColor: "#30374f",
    siteTaglineColor: "#fff",
    siteTitleFont: "48px",
    siteTaglineFont: "16px",
});
</script>
<template>
    <component :is="'style'">
        .trip_cart_Title { --siteTitleColor:{{ styles.siteTitleColor }};
        --siteTaglineColor: {{ styles.siteTaglineColor }}; --siteTitleFont:
        {{ styles.siteTitleFont }}; --siteTaglineFont:
        {{ styles.siteTaglineFont }}; }
    </component>

    <div class="flex items-center gap-8 text-lg">
        <a
            class="text-[var(--topHeaderTextColor)] hover:text-primary-100 text-sm"
            href=" "
        >
            <FacebookSvgVue />
        </a>
        <a
            class="text-[var(--topHeaderTextColor)] hover:text-primary-100 text-sm"
            href=""
        >
            <TwitterSvgVue />
        </a>

        <a
            class="text-[var(--topHeaderTextColor)] hover:text-primary-100"
            href=""
        >
            <InstagramSvgVue />
        </a>
    </div>
</template>

<style scoped></style>
