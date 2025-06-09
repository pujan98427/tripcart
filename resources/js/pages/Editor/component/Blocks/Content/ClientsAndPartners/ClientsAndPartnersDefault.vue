<script lang="ts" setup>
import { reactive, watch, computed } from "vue";

interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings:Object;
    style_settings:Object;
}
interface Styles{
    titleFontSize: string;
    animation: string;
    animationSpeed: string;
    animationDelay: string;
    imageAnimation: string;
}
const props = withDefaults(defineProps<PropsInterface>(), {
    name: 'Default Section',
    index: 0,
    userBlockId: null,
    layout_settings:null,
    style_settings:null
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
    titleFontSize: getPropValue('style', 0, 'title') ? getPropValue('style', 0, 'title') + 'px' : '16px',
    animation: getPropValue('style', 1) ? getPropValue('style', 1) : 'none',
    animationSpeed: getPropValue('style', 2) ? getPropValue('style', 2) : 'slow',
    animationDelay: getPropValue('style', 3) ? getPropValue('style', 3) : 'none',
    imageAnimation: getPropValue('style', 4) ? getPropValue('style', 4) : 'none',
});

// Computed properties for layout values
const title = computed(() => getPropValue('layout', 0));
const partners = computed(() => props.layout_settings?.[1]?.features || []);
const customStyle = computed(() => getPropValue('style', 5));

watch(props, () => {
    styles.titleFontSize = getPropValue('style', 0, 'title') ? getPropValue('style', 0, 'title') + 'px' : '16px';
    styles.animation = getPropValue('style', 1) ? getPropValue('style', 1) : 'none';
    styles.animationSpeed = getPropValue('style', 2) ? getPropValue('style', 2) : 'slow';
    styles.animationDelay = getPropValue('style', 3) ? getPropValue('style', 3) : 'none';
    styles.imageAnimation = getPropValue('style', 4) ? getPropValue('style', 4) : 'none';
}, { deep: true });
</script>
<template>
    <component :is="'style'">
        #userBlockLayout-{{index}} {
            --titleFontSize:{{ styles.titleFontSize }};
        }
        {{ customStyle }}
    </component>
    <div class="m-[var(--section-spacing)] relative partner-section partner-default">
        <div class="container-1320 mx-auto">
            <h2 class="text-center text-tc_sm relative before:content-[''] before:absolute before:top-[50%] before:-translate-y-[50%] before:left-0 before:w-full before:h-[1px] before:bg-base-30 before:z-[0] section-title"
                :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                    :style="styles.animation !== 'none' ? {
                        '--animation-delay': `${parseFloat(styles.animationDelay)*0}ms`
                    } : {}"
                v-if="title"
            >
                <span class="bg-[rgb(var(--white-color))] relative text-[clamp(16px,5vw,_var(--titleFontSize))] inline-block px-6">
                    {{ title }}
                </span>
            </h2>
            <div class="flex items-center justify-center flex-wrap gap-8 md:gap-x-[100px] md:gap-y-[32px] mt-8"
                v-if="partners.length">
                <div class="max-w-[245px]" v-for="(brand, index) in partners" :key="index"
                :class="[styles.imageAnimation !== 'none' ? `${styles.imageAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                :style="styles.imageAnimation !== 'none' ? {
                    '--animation-delay': `${parseFloat(styles.animationDelay)*(index+1)}ms`
                } : {}"
                >
                    <figure class="thumbnail" v-if="brand[0].value">
                        <a :href="brand[2].value ? brand[2].value : 'javascript:void(0);'" :target="brand[2].value ? '_blank' : '_self'">
                            <img :src="brand[0].value.path" class="" :alt="brand[1].value" srcset="">
                        </a>
                    </figure>
                    <figure class="fallback-img" v-else>
                        <img :src="`/images/blocks/clientandpartner/${index}.svg`" alt="associated fallback image" class="rounded-lg" />
                    </figure>
                </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8 md:gap-x-[100px] md:gap-y-[32px] mt-8" v-else>
                <div v-for="(i,index) in 6" :key="i"
                :class="[styles.imageAnimation !== 'none' ? `${styles.imageAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                :style="styles.imageAnimation !== 'none' ? {
                    '--animation-delay': `${parseFloat(styles.animationDelay)*0}ms`
                } : {}"
                >
                    <figure class="fallback-img">
                        <img :src="`/images/blocks/clientandpartner/${index}.svg`" alt="associated fallback image" class="rounded-lg" />
                    </figure>
                </div>
            </div>
        </div>
    </div>
</template>