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
        .header-icon{
            --headerSocialIcon: {{ styles.headerSocialIcon}};

        }
    </component>

    <div class="header-icon flex items-center gap-8 text-lg">
        <a
            class="text-[var(--headerSocialIcon)] hover:text-primary-100 text-sm"
            href=" "
        >
            <FacebookSvgVue />
        </a>
        <a
            class="text-[var(--headerSocialIcon)] hover:text-primary-100 text-sm"
            href=""
        >
            <TwitterSvgVue />
        </a>

        <a
            class="text-[var(--headerSocialIcon)] hover:text-primary-100"
            href=""
        >
            <InstagramSvgVue />
        </a>
    </div>
</template>

<style scoped></style>
