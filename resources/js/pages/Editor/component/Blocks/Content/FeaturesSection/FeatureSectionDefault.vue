<script lang="ts" setup>
import { reactive } from "vue";

interface PropsInterface {
    name: string;
    index: string | number;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
});
interface Styles {
    iconColor: string;
    titleFontSize: string;
    descriptionFontSize: string;
}
const styles = reactive<Styles>({
    iconColor: "135,140,255",
    titleFontSize: "24px",
    descriptionFontSize: "16px",
});
</script>
<template>
    <component :is="'style'">
      
        .feature-section{
            --titleFontSize:{{ styles.titleFontSize }};
            --descriptionFontSize:{{styles.descriptionFontSize}}; 
        }
        .feature-icon{
            --iconColor:{{ styles.iconColor }};
        }
    </component>
    <div :id="`userBlockLayout-${index}`" class="mt-10 md:mt-24 relative feature-section">
        <div
            class="container-1320 mx-auto grid md:grid-cols-3 gap-10 md:gap-20"
        >
            <div v-for="i in 3" :key="i" class="text-center">
                <span
                    class="inline-flex items-center feature-icon justify-center rounded-lg w-[70px] h-[70px] text-[rgb(var(--iconColor))] bg-[rgb(var(--iconColor),0.1)]"
                >
                    <svg
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M5.13372 18.7826L0.867058 16.4493L2.26706 15.0493L5.60039 15.5159L10.8004 10.3159L0.400391 4.64925L2.26706 2.78258L15.0004 6.04925L20.2337 0.882585C20.6115 0.504807 21.0839 0.315918 21.6511 0.315918C22.2182 0.315918 22.6902 0.504807 23.0671 0.882585C23.4448 1.26036 23.6337 1.73281 23.6337 2.29992C23.6337 2.86703 23.4448 3.33903 23.0671 3.71592L17.8671 8.91592L21.1337 21.6493L19.2671 23.5159L13.6004 13.1159L8.40039 18.3159L8.86706 21.6493L7.46706 23.0493L5.13372 18.7826Z"
                            fill="currentcolor"
                        />
                    </svg>
                </span>
                <h2 class="text-[clamp(1.375rem,calc(1.375rem_+_((1vw_-_7.68px)_*_0.1736)),_var(--titleFontSize))] mt-4 md:mt-8">Best Price Guarantee</h2>
                <p class="mt-2 text-[clamp(16px,0.284vw_+_0.898rem,_var(--descriptionFontSize))]">
                    Discover diverse destinations tailored to your interests
                    through our user-friendly platform.
                </p>
            </div>
        </div>
    </div>
</template>

