<script setup lang="ts">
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
    <div class="flex items-center flex-wrap gap-2">
        <figure
            class="basis-7"
            v-for="(icon, index) in props.social_icons"
            :key="index"
        >
            <a
                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--socialIconColor))] text-[rgb(var(--socialIconColor))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))] social-icons"
                :href="
                    props.urls[icon]
                        ? props.urls[icon].value
                        : 'javascript:void(0);'
                "
                :target="props.urls[icon] ? '_blank' : '_self'"
            >
                <component :is="getComponent(icon)" />
            </a>
        </figure>
    </div>
</template>
