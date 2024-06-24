<script lang="ts" setup>
import { onMounted, ref } from "vue";

interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings: Object;
    style_settings: Object;
}
interface Styles {
    backgroundColor: string;
    textColor: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
    userBlockId: null,
    layout_settings: null,
    style_settings: null,
});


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
    <footer class=" footer m-[var(--section-spacing)]  "
    >
        <div class="bg-[rgb(var(--bg-color))]   text-center md:text-left py-6 px-4  text-[rgb(var(--footer-text-color))]"
       >
            <div class="flex  container-1320 mx-auto md:items-center gap-4 flex-wrap flex-col md:flex-row flex-wrap md:flex-nowrap md:justify-between ">
                <p class='footer-credit'>Wow 1</p>
                <div class="payment-support flex items-center justify-center gap-4 font-semibold">
                    <span class="">We Accept:</span>
                    <figure class="">
                        <img alt="payment_gateway.name" src="">
                    </figure>
                </div>
            </div>
        </div>
    </footer>
</template>
