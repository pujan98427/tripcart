<script lang="ts" setup>
import { reactive, watch, computed } from "vue";

interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings: Object;
    style_settings: Object;
}

interface Styles {
    textAlignment: string;
    titleFontSize: string;
    descriptionFontSize: string;
    animation: string;
    animationSpeed: string;
    animationDelay: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "",
    index: 0,
    userBlockId: null,
    layout_settings: null,
    style_settings: null,
});

// Helper function to safely get values from props
const getPropValue = (type: 'layout' | 'style', index: number, option?: string) => {
    const settings = type === 'layout' ? props.layout_settings : props.style_settings;
    if (!settings || !settings[index]) return null;
    
    if (option && settings[index].options) {
        return settings[index].options[option]?.value;
    }
    return settings[index].value;
};

const styles = reactive<Styles>({
    textAlignment: getPropValue('style', 0) || "center",
    titleFontSize: getPropValue('style', 1, 'title') ? getPropValue('style', 1, 'title') + 'px' : '40px',
    descriptionFontSize: getPropValue('style', 1, 'description') ? getPropValue('style', 1, 'description') + 'px' : '18px',
    animation: props.style_settings && props.style_settings[2] && props.style_settings[2].value ? props.style_settings[2].value : "none",
    animationSpeed: props.style_settings && props.style_settings[3] && props.style_settings[3].value ? props.style_settings[3].value : "none",
    animationDelay: props.style_settings && props.style_settings[4] && props.style_settings[4].value ? props.style_settings[4].value : "none",
});

// Computed properties for layout values
const backgroundImage = computed(() => {
    const image = getPropValue('layout', 0, 'image');
    return image && image.path ? `background-image: url(${image.path});` : 'background-image:url(/images/static/hero_bg.jpg)';
});

const title = computed(() => getPropValue('layout', 2));
const description = computed(() => getPropValue('layout', 3));
const buttonText = computed(() => getPropValue('layout', 4));
const buttonLink = computed(() => getPropValue('layout', 5) || 'javascript:void(0);');
const customStyle = computed(() => getPropValue('style', 5));

watch(props, () => {
    styles.textAlignment = getPropValue('style', 0) || "center";
    styles.titleFontSize = getPropValue('style', 1, 'title') ? getPropValue('style', 1, 'title') + 'px' : '40px';
    styles.descriptionFontSize = getPropValue('style', 1, 'description') ? getPropValue('style', 1, 'description') + 'px' : '18px';
    styles.animation = props.style_settings && props.style_settings[2] && props.style_settings[2].value ? props.style_settings[2].value : "none";
    styles.animationSpeed = props.style_settings && props.style_settings[3] && props.style_settings[3].value ? props.style_settings[3].value : "none";
    styles.animationDelay = props.style_settings && props.style_settings[4] && props.style_settings[4].value ? props.style_settings[4].value : "none";
}, { deep: true });

const overlayComputed = computed(() => {
    const opacity = props.layout_settings?.[0]?.options?.image?.opacity || 80;
    return {
        backgroundColor: `rgba(0,0,0,${opacity/100})`
    };
});
</script>
<template>
    <component :is="'style'">
        #userBlockLayout-{{ index }} .cta{ --titleFontSize:{{ styles.titleFontSize }}; --descriptionFontSize:{{ styles.descriptionFontSize }}; }
        {{ customStyle }}
    </component>

    <div
        aria-labelledby="cta-section"
        class="m-[var(--section-spacing)] relative rounded-[32px] px-4 cta cta-default"
        :alignment="styles.textAlignment"
    >
        <div
            class="relative overflow-hidden rounded-[32px] bg-fixed bg-cover"
            :style="backgroundImage"
        >
            <div
                class="relative rounded-[32px] bg-gradient"
                :style="overlayComputed"
            >
                <div class="relative container-1320 mx-auto py-16 md:py-32 text-center">
                    <div class="relative max-w-[874px] cta-alignment" style="">
                        <h2
                            class="text-5xl md:[font-size:var(--titleFontSize,40px)] !text-[rgb(var(--white-color))] cta-title"
                            :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                            :style="styles.animation !== 'none' ? {
                                '--animation-delay': `${parseFloat(styles.animationDelay)*0}ms`
                            } : {}"
                            v-if="title"
                        >
                            {{ title }}
                        </h2>
                        <div
                            class="space-y-6 mt-6 text-[rgb(var(--white-color))] text-lg"
                        >
                            <p
                                class="text-base md:[font-size:var(--descriptionFontSize,22px)] cta-description"
                                :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                                :style="styles.animation !== 'none' ? {
                                    '--animation-delay': `${parseFloat(styles.animationDelay)*1}ms`
                                } : {}"
                                v-if="description"
                            >
                                {{ description }}
                            </p>
                        </div>
                        <a
                            v-if="buttonText"
                            :href="buttonLink"
                            :target="buttonLink !== 'javascript:void(0);' ? '_blank' : '_self'"
                            class="inline-block text-tc_sm rounded mt-8 font-medium transition-all bg-[rgb(var(--white-color))] text-[rgb(var(--base-color-100))] hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--primary-color-100))] py-3.5 px-6 cta-btn"
                            :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                            :style="styles.animation !== 'none' ? {
                                '--animation-delay': `${parseFloat(styles.animationDelay)*2}ms`
                            } : {}"
                        >
                            {{ buttonText }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<style lang="scss" scoped>
.cta {
    &[alignment="left"] .cta-alignment {
        @apply text-left;
    }
    &[alignment="center"] .cta-alignment {
        @apply mx-auto text-center;
    }
    &[alignment="right"] .cta-alignment {
        @apply ml-auto text-right;
    }
}
</style>