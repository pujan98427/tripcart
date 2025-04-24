<script lang="ts" setup>
import { reactive, watch } from "vue";

interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings:Object;
    style_settings:Object;
}
interface Styles{
    titleFontSize: string;
    descriptionFontSize: string;
    selector: string;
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

const styles = reactive<Styles>({
    titleFontSize: props.style_settings && props.style_settings[0] && props.style_settings[0].options?props.style_settings[0].options['title'].value+'px':'16px',
    descriptionFontSize: props.style_settings && props.style_settings[0] && props.style_settings[0].options?props.style_settings[0].options['description'].value+'px':'16px',
    selector: '.hero-section',
    animation: props.style_settings && props.style_settings[1] && props.style_settings[1].value ? props.style_settings[1].value : 'none',
    animationSpeed: props.style_settings && props.style_settings[2] && props.style_settings[2].value ? props.style_settings[2].value : 'slow',
    animationDelay: props.style_settings && props.style_settings[3] && props.style_settings[3].value ? props.style_settings[3].value : 'none',
    cardAnimation: props.style_settings && props.style_settings[4] && props.style_settings[4].value ? props.style_settings[4].value : 'none',
})

watch( props, () => {
    styles.titleFontSize = props.style_settings && props.style_settings[0] && props.style_settings[0].options?props.style_settings[0].options['title'].value+'px':'16px';
    styles.descriptionFontSize= props.style_settings && props.style_settings[0] && props.style_settings[0].options?props.style_settings[0].options['description'].value+'px':'16px';
    styles.animation = props.style_settings && props.style_settings[1] && props.style_settings[1].value ? props.style_settings[1].value : 'none';
    styles.animationSpeed = props.style_settings && props.style_settings[2] && props.style_settings[2].value ? props.style_settings[2].value : 'slow';
    styles.animationDelay = props.style_settings && props.style_settings[3] && props.style_settings[3].value ? props.style_settings[3].value : 'none';
    styles.cardAnimation = props.style_settings && props.style_settings[4] && props.style_settings[4].value ? props.style_settings[4].value : 'none';
}, { deep: true });

    //function to convert hex color code to rgb
    const hexToRgb = (hex: string) => {
        if (!hex) {
            return null;
        }
        const shorthandRegex = /^#?([a-f\d])([a-f\d])([a-f\d])$/i;
        hex = hex.replace(
            shorthandRegex,
            (m, r, g, b) => r + r + g + g + b + b
        );
        const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
        return result
            ? `${parseInt(result[1], 16)},${parseInt(result[2], 16)}, ${parseInt(result[3], 16)}`
            : null;
    };
</script>
<template>
    <component :is="'style'">

        #userBlockLayout-{{index}} {
            --titleFontSize:{{ styles.titleFontSize }};
            --descriptionFontSize:{{styles.descriptionFontSize}};
        }
        {{ props.style_settings[1]?props.style_settings[1].value:'' }}
    </component>
    <div  class="mt-10 md:mt-24 relative feature-section">
        <h2
            class="text-center text-tc_5xl section-title max-w-[870px] mx-auto"
            :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
            :style="styles.animation !== 'none' ? {
                '--animation-delay': `${parseFloat(styles.animationDelay)*0}ms`
            } : {}"
            v-if="
                props.layout_settings &&
                props.layout_settings[0] &&
                props.layout_settings[0].value
            "
        >
            {{ props.layout_settings[0].value }}
        </h2>
        <p
            class="mt-2 md:mt-4 text-center lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto"
            :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
            :style="styles.animation !== 'none' ? {
                '--animation-delay': `${parseFloat(styles.animationDelay)*1}ms`
            } : {}"
            v-if="
                props.layout_settings &&
                props.layout_settings[1] &&
                props.layout_settings[1].value
            "
        >
            {{ props.layout_settings[1].value }}
        </p>
        <div
            class="container-1320 mx-auto flex flex-wrap justify-center gap-6 sm:gap-x-12 lg:gap-x-[86px] sm:gap-y-12 mt-8 md:mt-14"
            v-if="props.layout_settings && props.layout_settings[2] && props.layout_settings[2].features">
            <div v-for="(feature, index) in props.layout_settings[2].features" :key="index" class="text-center sm:max-w-[calc(50%_-_25px)] lg:max-w-[calc(33.33%_-_58px)]"
                :class="[styles.cardAnimation !== 'none' ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                :style="styles.cardAnimation !== 'none' ? {
                    '--animation-delay': `${parseFloat(styles.animationDelay)*(index+2)}ms`
                } : {}"
            >
                <span
                    class="inline-flex feature-icon items-center text-3xl feature-icon justify-center rounded-lg w-[70px] h-[70px] text-[rgb(var(--iconColor))] bg-[rgba(var(--iconColor),0.1)]"
                    :style="`--iconColor:${feature[1] && feature[1].value ?hexToRgb(feature[1].value):'rgb(0,0,0)'}`"
                >
                <i
                    v-if="feature[0] && feature[0].value"
                    :class="`fas fa-${feature[0].value}`"
                ></i>
                </span>
                <h2 class="text-2xl md:[font-size:var(--titleFontSize,24px)]  mt-4 md:mt-8 feature-title" v-if="feature[2] && feature[2].value ">
                    {{ feature[2].value }}
                </h2>
                <p class="mt-2 text-base md:[font-size:var(--descriptionFontSize,18px)]  feature-description" v-if="feature[3] && feature[3].value">
                    {{  feature[3].value }}
                </p>
            </div>
        </div>
    </div>
</template>

