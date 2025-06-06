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
        {{ props.style_settings[1]?props.style_settings[1].value:'' }}
    </component>
    <!-- removed text color from below line -->
    <footer class=" footer-section footer-default border-t  border-white/[0.08]"
    :style="`--footer-text-color:${props.style_settings[0] && props.style_settings[0].value ?hexToRgb(props.style_settings[0].value):'rgb(74, 85, 120)'}`"
    >
        <div class="bg-white   text-center md:text-left py-4   "
       >
            <div class=" flex container-1320 mx-auto md:items-center gap-4 flex-wrap" :class="(props.layout_settings && props.layout_settings[1] && props.layout_settings[1].value==true) && paymentGateways.length? ' flex-col md:flex-row flex-wrap md:flex-nowrap md:justify-between gap-2':'justify-center'">
                 <div class="" :class="(props.layout_settings && props.layout_settings[1] && props.layout_settings[1].value==true) && paymentGateways.length ? ' flex-1 ':''">
                     <span class='footer-credit max-sm:block  text-tc_sm copyright-msg text-[rgb(var(--footer-text-color))]' v-if="props.layout_settings && props.layout_settings[0] && props.layout_settings[0].value">{{ replaceToken(props.layout_settings[0].value) }}</span>
                   
                    <a href="javascript:void(0);" class="text-[15px] text-base-100 hover:text-secondary-100 group !inline-flex whitespace-nowrap  gap-1   " :class="(props.layout_settings && props.layout_settings[0]) && props.layout_settings[0].value ? 'max-sm:mt-1 sm:pl-4 sm:ml-4 sm:border-l sm:border-base-30':''" rel="no-follow">
                        <p class="text-[#4A5578]">Powered by</p>
                        <svg width="83" height="24" viewBox="0 0 83 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12.0315 24.0001C18.6764 24.0001 24.0632 18.6275 24.0632 12C24.0632 5.3726 18.6764 0 12.0315 0C5.38654 0 -0.000244141 5.3726 -0.000244141 12C-0.000244141 18.6275 5.38654 24.0001 12.0315 24.0001ZM1.74581 12.1467C1.74513 12.0979 1.74478 12.049 1.74478 12C1.74478 6.33381 6.3503 1.74043 12.0315 1.74043C17.6705 1.74043 22.2498 6.26588 22.3174 11.8741L18.0117 7.94088L17.4807 7.45583L16.9388 7.92871L16.2681 8.51403L12.721 5.32566L12.1792 4.83864L11.6404 5.32899L8.15535 8.50072L7.53965 7.94004L7.00251 7.4509L6.46072 7.93488L1.74581 12.1467ZM1.9631 14.1127L6.99214 9.62026L7.61287 10.1855L8.15503 10.6792L8.69734 10.1857L12.1859 7.01075L15.7218 10.189L16.2524 10.6659L16.7899 10.1968L17.4562 9.61534L22.1428 13.8964C21.9338 15.0118 21.5439 16.0636 21.0045 17.0205L12.7182 9.64141L12.1841 9.16579L11.6486 9.63986L3.14387 17.1691C2.59616 16.2344 2.19246 15.2055 1.9631 14.1127ZM4.07166 18.4993C4.42639 18.9309 4.81573 19.3332 5.23545 19.7019L11.6504 14.0565L12.1865 13.5848L12.7191 14.0605L18.9316 19.6092C19.3532 19.2287 19.743 18.8138 20.0966 18.369L12.181 11.3201L4.07166 18.4993ZM17.6312 20.6077L12.1786 15.7377L6.55512 20.6865C7.01729 20.9769 7.50427 21.2317 8.01216 21.4469L11.6515 18.2556L12.184 17.7887L12.7152 18.257L16.2404 21.3643C16.7251 21.1473 17.1898 20.8939 17.6312 20.6077ZM14.4864 21.9657L12.1812 19.9337L9.80382 22.0184C10.5211 22.1764 11.2666 22.2596 12.0315 22.2596C12.8775 22.2596 13.6997 22.1578 14.4864 21.9657Z" fill="currentcolor"/>
                            <path d="M78.8915 14.1855V10.3884H77.5964V8.63125H78.8915V6.78479H80.8565V8.63125H82.1665V10.3884H80.8565V14.0813C80.8565 14.7663 80.9458 15.2874 81.4817 15.2874C81.8241 15.2874 82.3302 15.1981 82.6279 15.0492L83.0001 16.9552C82.6875 17.1041 81.7943 17.3126 81.2286 17.3126C79.8591 17.3126 78.8915 16.4489 78.8915 14.1855Z" fill="currentcolor"/>
                            <path d="M71.2086 17.1935V8.63133H73.1736V9.30142C73.6351 8.75046 74.2454 8.51221 74.9153 8.51221C75.7489 8.51221 76.4932 8.79513 76.9547 9.19718L76.002 10.8947C75.5554 10.4927 75.079 10.3587 74.6324 10.3587C73.6202 10.3587 73.1736 11.2968 73.1736 12.5476V17.1935H71.2086Z" fill="currentcolor"/>
                            <path d="M65.9772 17.3127C64.2504 17.3127 62.9106 16.3001 62.9106 14.5281C62.9106 12.6816 64.4588 11.6988 66.1261 11.6988C66.9597 11.6988 67.57 11.7882 68.1953 11.9967V11.5797C68.1953 10.8352 67.5849 10.3587 66.3345 10.3587C65.4264 10.3587 64.5332 10.5522 63.8782 10.7607L63.4912 8.91426C64.4886 8.64622 65.2329 8.51221 66.394 8.51221C68.8056 8.51221 70.1602 9.55456 70.1602 11.5797V17.1191H68.1953V16.7468C67.5105 17.0893 66.9002 17.3127 65.9772 17.3127ZM64.8607 14.5728C64.8607 15.0642 65.352 15.5556 66.3196 15.5556C66.9002 15.5556 67.4807 15.4662 68.1953 15.1237V13.6346C67.5552 13.4262 66.7364 13.3368 66.2749 13.3368C65.2478 13.3368 64.8607 13.9176 64.8607 14.5728Z" fill="currentcolor"/>
                            <path d="M59.3289 17.3127C56.7387 17.3127 55.1757 15.2428 55.1757 12.9199C55.1757 10.6118 56.6941 8.5271 59.2098 8.5271C60.624 8.5271 61.6661 9.00361 62.5295 10.3587L60.9962 11.4159C60.5496 10.8054 60.0881 10.4778 59.1801 10.4778C57.9445 10.4778 57.1704 11.6244 57.1704 12.9199C57.1704 14.2601 58.004 15.362 59.2694 15.362C60.2072 15.362 60.8027 15.0344 61.1748 14.5132L62.6485 15.6598C61.9638 16.6128 60.8771 17.3127 59.3289 17.3127Z" fill="currentcolor"/>
                            <path d="M50.7908 17.3127C49.6893 17.3127 48.8854 16.8213 48.3495 16.0469V21.2438H46.3845V8.63133H48.3495V9.73325C48.8705 8.98871 49.6595 8.51221 50.7611 8.51221C53.2322 8.51221 54.5868 10.5522 54.5868 12.8454C54.5868 15.3173 53.128 17.3127 50.7908 17.3127ZM50.5527 15.4364C51.8924 15.4364 52.6516 14.1856 52.6516 12.8603C52.6516 11.6542 51.8924 10.4331 50.5378 10.4331C48.945 10.4331 48.409 11.6244 48.409 12.8603C48.409 14.0516 48.945 15.4364 50.5527 15.4364Z" fill="currentcolor"/>
                            <path d="M43.4299 17.1936V8.63135H45.38V17.1936H43.4299ZM44.3975 7.72301C43.8021 7.72301 43.3109 7.2465 43.3109 6.65087C43.3109 6.05524 43.8021 5.56384 44.3975 5.56384C45.0079 5.56384 45.4842 6.05524 45.4842 6.65087C45.4842 7.2465 45.0079 7.72301 44.3975 7.72301Z" fill="currentcolor"/>
                            <path d="M37.1912 17.1935V8.63133H39.1562V9.30142C39.6177 8.75046 40.228 8.51221 40.8979 8.51221C41.7315 8.51221 42.4758 8.79513 42.9373 9.19718L41.9846 10.8947C41.538 10.4927 41.0616 10.3587 40.6151 10.3587C39.6028 10.3587 39.1562 11.2968 39.1562 12.5476V17.1935H37.1912Z" fill="currentcolor"/>
                            <path d="M31.4266 17.1934V7.64844H27.9135V5.65308H37.0387V7.64844H33.5107V17.1934H31.4266Z" fill="currentcolor"/>
                        </svg>
                     </a>
               
                 </div>
                <div class="payment-support text-white flex items-center justify-center gap-4 font-semibold payment-gateways" v-if="(props.layout_settings && props.layout_settings[1] && props.layout_settings[1].value==true) && paymentGateways.length">
                    <figure class="payment-thumbnail " v-for="(payment_gateway,index) in paymentGateways" :key="index">
                        <img class="h-7" :alt="payment_gateway.name" :title="payment_gateway.name" :src="'/'+payment_gateway.icon">
                    </figure>
                </div>
                
            </div>
        </div>
    </footer>
</template>
