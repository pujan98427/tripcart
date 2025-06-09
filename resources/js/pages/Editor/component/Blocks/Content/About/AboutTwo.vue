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
    buttonType: string;
    imageAlignment: string;
    titleFontSize: string;
    descriptionFontSize: string;
    animation: string;
    animationSpeed: string;
    animationDelay: string;
    imageAnimation: string;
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
    imageAlignment: getPropValue('style', 0) || 'left',
    buttonType: getPropValue('style', 1) || 'ghost',
    titleFontSize: (getPropValue('style', 2, 'title') || 40) + 'px',
    descriptionFontSize: (getPropValue('style', 2, 'description') || 18) + 'px',
    animation: getPropValue('style', 3) || 'none',
    animationSpeed: getPropValue('style', 4) || 'slow',
    animationDelay: getPropValue('style', 5) || 'none',
    imageAnimation: getPropValue('style', 6) || 'none',
});

// Computed properties for layout values
const primaryImage = computed(() => getPropValue('layout', 0, 'image'));
const title = computed(() => getPropValue('layout', 3));
const description = computed(() => getPropValue('layout', 4));
const buttonText = computed(() => getPropValue('layout', 5) || "Plan Your Trip");
const buttonUrl = computed(() => getPropValue('layout', 6) || 'javascript:void(0);');
const customStyle = computed(() => getPropValue('style', 7));
const isFilledButton = computed(() => styles.buttonType === 'filled');

watch(props, () => {
    styles.imageAlignment = getPropValue('style', 0) || 'left';
    styles.buttonType = getPropValue('style', 1) || 'ghost';
    styles.titleFontSize = (getPropValue('style', 2, 'title') || 40) + 'px';
    styles.descriptionFontSize = (getPropValue('style', 2, 'description') || 18) + 'px';
    styles.animation = getPropValue('style', 3) || 'none';
    styles.animationSpeed = getPropValue('style', 4) || 'slow';
    styles.animationDelay = getPropValue('style', 5) || 'none';
    styles.imageAnimation = getPropValue('style', 6) || 'none';
}, { deep: true });
</script>
<template>
    <component :is="'style'">
        #userBlockLayout-{{ index }} .about-section{ --titleFontSize:{{
            styles.titleFontSize
        }}; --descriptionFontSize:{{ styles.descriptionFontSize }}; }
        {{ customStyle }}
    </component>
    <div
        class="m-[var(--section-spacing)] relative about-section about-two"
        :alignment="styles.imageAlignment"
    >
        <div class="bg-primary-10 mx-5 rounded-[32px] py-6 md:py-14">
            <div
                class="container-1320 mx-auto flex items-center about-section-alignment gap-10 lg:gap-24"
            >
                <div class="flex-1">
                    <h2
                        class="text-5xl md:[font-size:var(--titleFontSize,40px)] about-title"
                        :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                        :style="styles.animation !== 'none' ? {
                        '--animation-delay': `${parseFloat(styles.animationDelay)*0}ms`
                        } : {}"
                        v-if="title"
                    >
                        {{ title }}
                    </h2>
                    <div class="space-y-6 mt-6 text-base md:[font-size:var(--descriptionFontSize,18px)] about-description"
                    :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                    :style="styles.animation !== 'none' ? {
                    '--animation-delay': `${parseFloat(styles.animationDelay)*1}ms`
                    } : {}"
                    >
                        <p v-if="description">
                            {{ description }}
                        </p>
                        <div v-else>
                            <p class="about-description">
                                Start your next adventure with Travel Engine –
                                your ultimate travel companion. Let your
                                wanderlust soar! Start exploring today and let
                                unforgettable experiences await!
                            </p>
                        </div>
                    </div>
                    <a
                        :href="buttonUrl"
                        v-if="buttonUrl !== 'javascript:void(0);'"
                        class="inline-block text-tc_sm group rounded mt-10 py-3.5 px-6 section-btn"
                        :class="[
                        isFilledButton
                            ? 'border-2 hover:text-[rgb(var(--primary-color-100))] bg-[rgb(var(--primary-color-100))] hover:bg-transparent text-white border-[rgb(var(--primary-color-100))]'
                            : 'border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))] hover:text-white hover:border-[rgb(var(--primary-color-100))]',
                        styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '',
                        ]"
                        :style="styles.animation !== 'none' ? {
                            '--animation-delay': `${parseFloat(styles.animationDelay)*2}ms`
                        } : {}"
                    >{{ buttonText }}</a>
                </div>
                <figure class="md:max-w-[561px] flex-1 thumbnail-wrapper"
                    :class="[styles.imageAnimation !== 'none' ? `${styles.imageAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                    :style="styles.imageAnimation !== 'none' ? {
                        '--animation-delay': `${parseFloat(styles.animationDelay)*0}ms`
                    } : {}"
                >
                    <img
                        class="max-h-[450px] w-full h-full object-cover rounded-3xl primary"
                        :src="primaryImage?.path"
                        :alt="primaryImage?.alt_text"
                        v-if="primaryImage"
                    />
                    <img v-else
                        src="/images/blocks/about/about-3.jpg"
                        alt="about fallback image"
                        class="rounded-3xl fallback-img"
                    />
                </figure>
            </div>
        </div>
    </div>
</template>
<style lang="scss" scoped>
.about-section {
    &[alignment="left"] .about-section-alignment {
        @apply flex-col-reverse md:flex-row-reverse;
    }

    &[alignment="right"] .about-section-alignment {
        @apply flex-col-reverse md:flex-row;
    }
}
</style>