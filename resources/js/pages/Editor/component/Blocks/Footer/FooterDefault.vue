<script lang="ts" setup>
import { getAgencyPaymentGateways } from "@/services/editor";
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
interface PaymentGateway {
    name: string;
    icon: string;
    slug: string;
}
const paymentGateways = ref<Array<PaymentGateway>>([]);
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
const replaceToken = (str: string) => {
    //replace {curent_year} with current year
    return str.replace("{current_year}", new Date().getFullYear().toString());
};
const getPaymentGateways = async () => {
    try{
        const response = await getAgencyPaymentGateways();
        paymentGateways.value = response.data;
    }catch (error) {
        console.warn(error.message);
    }
}

onMounted(() => {
    getPaymentGateways();
});
</script>
<template>
    <component :is="'style'">
        {{ props.style_settings[2]?props.style_settings[2].value:'' }}
    </component>
    <footer class=" footer-credit  border-t  border-white/[0.08]"
    :style="`--bg-color:${props.style_settings[0] && props.style_settings[0].value ?hexToRgb(props.style_settings[0].value):'rgb(16,31,55)'};
        --footer-text-color:${props.style_settings[1] && props.style_settings[1].value ?hexToRgb(props.style_settings[1].value):'rgb(255,255,255)'}`"
    >
        <div class="bg-[rgb(var(--bg-color))]   text-center md:text-left py-6 px-4  text-[rgb(var(--footer-text-color))] "
       >
            <div class="flex  container-1320 mx-auto md:items-center gap-4 flex-wrap" :class="((props.layout_settings && props.layout_settings[0]) && props.layout_settings[0].value && (props.layout_settings && props.layout_settings[1] && props.layout_settings[1].value==true) && paymentGateways.length)? 'flex-col md:flex-row flex-wrap md:flex-nowrap md:justify-between':'md:justify-center'">
                <p class='footer-credit text-tc_sm copyright-msg' v-if="props.layout_settings && props.layout_settings[0] && props.layout_settings[0].value">{{ replaceToken(props.layout_settings[0].value) }}</p>
                <div class="payment-support text-white flex items-center justify-center gap-4 font-semibold payment-gateways" v-if="(props.layout_settings && props.layout_settings[1] && props.layout_settings[1].value==true) && paymentGateways.length">
                    <figure class="payment-thumbnail" v-for="(payment_gateway,index) in paymentGateways" :key="index">
                        <img :alt="payment_gateway.name" :title="payment_gateway.name" :src="'/'+payment_gateway.icon">
                    </figure>
                </div>
            </div>
        </div>
    </footer>
</template>
