<script setup lang="ts">
import { reactive } from "vue";
import YoutubeSvgVue from "@/svgs/YoutubeSvg.vue";
import LinkedinSvgVue from "@/svgs/LinkedinSvg.vue";
import TripadvisorSvgVue from "@/svgs/TripadvisorSvg.vue";
import TrustpilotSvgVue from "@/svgs/TrustpilotSvg.vue";
import TwitterSvgVue from "@/svgs/TwitterSvg.vue";
import FacebookSvgVue from "@/svgs/FacebookSvg.vue";
import InstagramSvgVue from "@/svgs/InstagramSvg.vue";

interface PropsInterface {
    social_icons: Array<string>;
    urls: Array<string>;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    social_icons: [],
    urls: [],
});
const getComponent = (icon: string) => {
    switch (icon) {
        case "youtube":
            return YoutubeSvgVue;
        case "linkedin":
            return LinkedinSvgVue;
        case "tripadvisor":
            return TripadvisorSvgVue;
        case "trustpilot":
            return TrustpilotSvgVue;
        case "facebook":
            return FacebookSvgVue;
        case "twitter(X)":
            return TwitterSvgVue;
        case "instagram":
            return InstagramSvgVue;
        default:
            return null;
    }
};
</script>
<template>

    <div class="header-icon flex items-center gap-8 text-lg socials" v-if="props.social_icons && props.social_icons.length">
        <a
            class="text-[rgb(var(--socialIconColor))] hover:text-[rgb(var(--primary-color-100))] text-sm"
            v-for="(icon,index) in props.social_icons" :key="index"
            :href="props.urls[icon]?props.urls[icon].value:'javascript:void(0);'"
            :target="props.urls[icon] ? '_blank' : '_self'"
        >
           <component :is="getComponent(icon)"/>
        </a>
    </div>
</template>

