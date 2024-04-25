<script lang="ts" setup>
import {reactive, watch} from 'vue';

interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings:Object;
    style_settings:Object;
}

interface Styles{
    buttonType: string,
    imageAlignment: string,
    titleFontSize: string,
    descriptionFontSize: string,
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: '',
    index: 0,
    userBlockId: null,
    layout_settings: null,
    style_settings: null,
})

const styles= reactive<Styles>({
    "imageAlignment": props.style_settings && props.style_settings[0] ? props.style_settings[0].value : 'left',
    "buttonType": props.style_settings && props.style_settings[1] ? props.style_settings[1].value : 'ghost',
    "titleFontSize": props.style_settings && props.style_settings[2].options['title'] ? props.style_settings[2].options['title'].value + 'px' : 40 + 'px',
    "descriptionFontSize": props.style_settings && props.style_settings[2].options['description'] ? props.style_settings[2].options['description'].value + 'px' : 18 + 'px',
})

watch(props, () => {
    styles.imageAlignment = props.style_settings && props.style_settings[0] ? props.style_settings[0].value : 'left';
    styles.buttonType = props.style_settings && props.style_settings[1] ? props.style_settings[1].value : 'ghost';
    styles.titleFontSize = props.style_settings && props.style_settings[2].options['title'] ? props.style_settings[2].options['title'].value + 'px' : 40+ 'px';
    styles.descriptionFontSize = props.style_settings && props.style_settings[2].options['description'] ? props.style_settings[2].options['description'].value + 'px' : 18+ 'px';
});

</script>
<template>
    <component :is="'style'">
        #userBlockLayout-{{index}} .about-section{
            --titleFontSize:{{ styles.titleFontSize }};
            --descriptionFontSize:{{styles.descriptionFontSize}};
        }
    </component>
    <div  class="m-[var(--section-spacing)] relative about-section" :alignment="styles.imageAlignment">
        <div
            class="container-1320 mx-auto flex items-center  gap-10 md:gap-24 about-alignment"
        >
            <figure class="md:basis-[572px]">
                <!-- <img
                    class="md:max-h-[672px] max-w-[426px] w-full h-full object-cover rounded-full"
                    src="https://img.freepik.com/free-photo/full-shot-people-jumping_23-2149153254.jpg?t=st=1709097673~exp=1709101273~hmac=4ff12c5c63e4221d94b54ff8cec40144c862ba8c179f6310418dc97a3b88fd0b&w=740"
                    alt=""
                /> -->
                <div class=" bg-[rgba(var(--primary-color-20),1)] md:h-[672px] w-[426px]  object-cover rounded-full" ></div>
                <div class="border-8 border-white max-w-[256px] relative rounded-full h-[354px] ml-auto  -mt-[50%]">
                    <!-- <img
                        class=" w-full h-full object-cover rounded-full"
                        src="https://img.freepik.com/free-photo/3d-illustration-traditional-mexican-table-celebrating-dia-de-los-muertos_1142-42906.jpg?t=st=1711516953~exp=1711520553~hmac=71712d63d31842c57e931c1d612fb286d512df604fa46a4578f49f5e3c69b70c&w=826"
                        alt=""
                    /> -->
                    <div class=" bg-[rgba(var(--primary-color-10),1)] w-full h-full object-cover rounded-full" ></div>

                </div>
            </figure>
            <div class="flex-1">
                <h2 class="text-[clamp(28px,0.7896rem_+_2.0033vw,_var(--titleFontSize))]/[1.3]">
                    {{props.layout_settings && props.layout_settings[3] && props.layout_settings[3].value ? props.layout_settings[3].value : "Unleashing the Power of Your Wanderlust"}}
                </h2>
                <div class="space-y-6 mt-6 text-base-80 text-[clamp(16px,0.284vw_+_0.898rem,_var(--descriptionFontSize))]">
                    <p v-if="props.layout_settings && props.layout_settings[4] && props.layout_settings[4].value">{{props.layout_settings[4].value}}</p>
                    <div v-else>
                        <p>Welcome to Travel Engine, where every journey is an exploration of passion, discovery, and the boundless beauty our world has to offer. Established with the vision of simplifying travel, we are not just a travel agency; we are your ultimate partner in crafting unforgettable experiences.</p>
                        <p>Welcome to Travel Engine, where every journey is an exploration of passion, discovery, and the boundless beauty our world has to offer. Established with the vision of simplifying travel, we are not just a travel agency; we are your ultimate partner in crafting unforgettable experiences.</p>
                    </div>
                </div>
                <a
                    :href="props.layout_settings && props.layout_settings[6] && props.layout_settings[6].value ? props.layout_settings[6].value : '#'"
                    class="inline-block group rounded-lg mt-10 py-3.5 px-6"
                    :class="
                            props.style_settings &&
                            props.style_settings[1] &&
                            props.style_settings[1].value &&
                            props.style_settings[1].value == 'filled'
                            ? 'text-white bg-gradient-custom'
                            : 'border-2 text-primary-100 border-primary-100 hover:bg-primary-100 hover:text-white hover:border-primary-100'
                        "
                >{{props.layout_settings && props.layout_settings[5] && props.layout_settings[5].value ? props.layout_settings[5].value : "More About Us"}}</a
                >
            </div>
        </div>
    </div>
</template>
<style lang="scss" scoped>
.about-section{
    &[alignment="right"] .about-alignment {
        @apply flex-col-reverse md:flex-row-reverse;
    }

    &[alignment="left"] .about-alignment{
        @apply flex-col-reverse md:flex-row;
    }

}
</style>
