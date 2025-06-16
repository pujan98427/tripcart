<script lang="ts" setup>
import { reactive, watch, computed } from "vue";

interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings: Array<{ name: string; value: any; options?: Record<string, { value: any }>; features?: any[] }>;
    style_settings: Array<{ name: string; value: any; options?: Record<string, { value: any }>; features?: any[] }>;
}

interface Styles{
    questionFontSize: string;
    answerFontSize: string;
    animation: string;
    animationSpeed: string;
    animationDelay: string;
    cardAnimation: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: 'Default Section',
    index: 0,
    userBlockId: null,
    layout_settings:null,
    style_settings:null
});

function getPropValue(type: 'layout' | 'style', name: string, option?: string): any {
    const settings = type === 'layout' ? props.layout_settings : props.style_settings;
    if (!settings) return null;

    const setting = settings.find(setting => setting.name === name);
    if (!setting) return null;

    if (name === 'repeator') {
        return setting.features || null;
    }

    if (option && setting.options) {
        const optionValue = setting.options[option];
        return optionValue ? optionValue.value : null;
    }

    return setting.value ?? null;
}

const styles = reactive<Styles>({
    questionFontSize: getPropValue('style', 'font_size', 'title') || '24px',
    answerFontSize: getPropValue('style', 'font_size', 'description') || '16px',
    animation: getPropValue('style', 'animation') || 'none',
    animationSpeed: getPropValue('style', 'animation_speed') || 'slow',
    animationDelay: getPropValue('style', 'animation_delay') || '0',
    cardAnimation: getPropValue('style', 'card_animation') || 'none'
});

const title = computed(() => getPropValue('layout', 'title'));
const description = computed(() => getPropValue('layout', 'description'));
const customStyle = computed(() => getPropValue('style', 'custom_css'));

watch(props, () => {
    styles.questionFontSize = getPropValue('style', 'font_size', 'title') || '24px';
    styles.answerFontSize = getPropValue('style', 'font_size', 'description') || '16px';
    styles.animation = getPropValue('style', 'animation') || 'none';
    styles.animationSpeed = getPropValue('style', 'animation_speed') || 'slow';
    styles.animationDelay = getPropValue('style', 'animation_delay') || '0';
    styles.cardAnimation = getPropValue('style', 'card_animation') || 'none';
}, { deep: true });

</script>

<template>
    <component :is="'style'">
        #userBlockLayout-{{index}} {
            --questionFontSize:{{ styles.questionFontSize }}px;
            --answerFontSize:{{ styles.answerFontSize }}px;
        }
        {{ customStyle }}
    </component>
    <div id="userBlockLayout-{{index}}" class="mt-10 md:mt-24 relative faqs-section faqs-section-default">
        <h2
            class="text-center text-tc_5xl section-title max-w-[870px] mx-auto"
            :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
            :style="styles.animation !== 'none' ? {
                '--animation-delay': `${parseFloat(styles.animationDelay)*0}ms`
            } : {}"
            v-if="title"
        >
            {{ title }}
        </h2>
        <p
            class="mt-2 md:mt-4 text-center lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto"
            :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
            :style="styles.animation !== 'none' ? {
                '--animation-delay': `${parseFloat(styles.animationDelay)*1}ms`
            } : {}"
            v-if="description"
        >
            {{ description }}
        </p>
    </div>
</template>