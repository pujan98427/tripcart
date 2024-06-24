<script setup lang="ts">
import YoutubeSvgVue from "@/svgs/YoutubeSvg.vue";
import LinkedinSvgVue from "@/svgs/LinkedinSvg.vue";
import TripadvisorSvgVue from "@/svgs/TripadvisorSvg.vue";
import TrustpilotSvgVue from "@/svgs/TrustpilotSvg.vue";
import TwitterSvgVue from "@/svgs/TwitterSvg.vue";
import FacebookSvgVue from "@/svgs/FacebookSvg.vue";
import InstagramSvgVue from "@/svgs/InstagramSvg.vue";

interface PropsInterface {
    follow_label: string|null;
    social_icons: Array<string>;
    urls: Array<string>;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    follow_label: 'Follow Us',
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
    <div class="space-y-6">
        <label for="" class="text-2xl font-semibold">{{ props.follow_label }}:</label>
        <div class="flex items-center gap-4">
            <figure class="basis-7" >
                <a
                    v-for="(icon,index) in props.social_icons" :key="index"
                    :href="props.urls[icon]?props.urls[icon].value:'#'"
                >
                    <component :is="getComponent(icon)"/>
                </a>
            </figure>
        </div>
    </div>
</template>