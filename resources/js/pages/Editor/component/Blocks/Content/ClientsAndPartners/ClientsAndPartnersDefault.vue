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
})

watch( props, () => {
        styles.titleFontSize = props.style_settings && props.style_settings[0] && props.style_settings[0].options?props.style_settings[0].options['title'].value+'px':'16px';
    });
</script>
<template>
    <component :is="'style'">
        #userBlockLayout-{{index}} {
            --titleFontSize:{{ styles.titleFontSize }};
        }
        {{ props.layout_settings[2]?props.layout_settings[2].value:'' }}
    </component>
    <div class="m-[var(--section-spacing)] relative">
        <div class=" container-1320 mx-auto">
            <h2 class=" text-center  relative before:content-[''] before:absolute before:top-4 before:left-0 before:w-full before:h-[1px] before:bg-base-30 before:-z-[1]">
                <span class="bg-[rgb(var(--white-color)),_var(--titleFontSize)] inline-block px-6">
                    {{props.layout_settings && props.layout_settings[0] && props.layout_settings[0].value? props.layout_settings[0].value : 'Associated with:' }}
                </span>
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5 md:gap-[22px] mt-8 "
                v-if="props.layout_settings && props.layout_settings[1] && props.layout_settings[1].features">
                    <div v-for="(brand, index) in props.layout_settings[1].features" :key="index"
                        >
                        <figure class="" v-if="brand[0].value">
                            <a :href="brand[2].value?brand[2].value:'#'">
                                <img :src="brand[0].value.path"
                                    class="rounded-full max-w-[202px] max-h-[280px] w-full h-full" :alt="brand[1].value" srcset="">
                            </a>
                        </figure>
                        <figure class="w-full h-full min-h-[187px]" v-else>
                            <div class="rounded-lg bg-[rgba(var(--primary-color-20),1)] h-full md:aspect-square"></div>
                        </figure>
                    </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5 md:gap-[22px] mt-8 " v-else>
                    <div v-for="i in 6" class=" "  :key="i"
                        >
                        <figure class="">
                            <img src="https://img.freepik.com/free-vector/gradient-quill-pen-logo-template_23-2149840303.jpg?w=826&t=st=1709111687~exp=1709112287~hmac=bfe21b2c660b684897e34eba5cbe9d97ae93b01db5ea5866b844c08ed1a33eac"
                                class="rounded-full max-w-[202px] max-h-[280px] w-full h-full" alt="" srcset="">
                        </figure>
                    </div>
            </div>
        </div>
    </div>
</template>
