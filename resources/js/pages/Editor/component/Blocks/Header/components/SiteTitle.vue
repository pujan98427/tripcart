<script setup lang="ts">
import { reactive } from "vue";
interface Styles {
    siteTitleColor:String,
    siteTaglineColor:String,
    siteTitleFont:String,
    siteTaglineFont:String
}
const styles = reactive<Styles>({
    siteTitleColor:"#30374f",
    siteTaglineColor:"#fff",
    siteTitleFont:'48px',
    siteTaglineFont:'16px',

});
</script>
<template>
    <component :is="'style'">
        .trip_cart_Title {
            --siteTitleColor:{{ styles.siteTitleColor }};
             --siteTaglineColor: {{ styles.siteTaglineColor}};
             --siteTitleFont: {{ styles.siteTitleFont}};
             --siteTaglineFont: {{ styles.siteTaglineFont}};
        }
    </component>
    <div class="trip_cart_Title">
        <h1 class="text-5xl">
            <a class="inline-block" href="#">
                <img
                    alt="Travel SaaS Logo"
                    class="mx-auto w-full"
                    height="56"
                    src="/images/TravelSassLogoMain.svg"
                    width="246"
                />
            </a>
            <!-- <a class="text-[rgb(var(--siteTitleColor))] text-[clamp(32px,45.07vw,var(--siteTitleFont))]">
                titleName
            </a> -->
        </h1>
        <!-- <p class="mt-1.5 text-[rgb(var(--siteTaglineColor))] text-[clamp(14px,45.07vw,var(--siteTaglineFont))]">Subtitle</p> -->
    </div>
</template>

<style scoped></style>
