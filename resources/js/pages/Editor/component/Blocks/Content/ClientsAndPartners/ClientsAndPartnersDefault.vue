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
        {{ props.style_settings[1]?props.style_settings[1].value:'' }}
    </component>
    <div class="m-[var(--section-spacing)] relative partner-section">
        <div class=" container-1320 mx-auto">
            <h2 class=" text-center text-tc_sm  relative before:content-[''] before:absolute before:top-[50%] before:-translate-y-[50%] before:left-0 before:w-full before:h-[1px] before:bg-base-30 before:z-[0] section-title" v-if="props.layout_settings && props.layout_settings[0] && props.layout_settings[0].value">
                <span class="bg-[rgb(var(--white-color))] relative text-[clamp(16px,5vw,_var(--titleFontSize))]  inline-block px-6">
                    {{ props.layout_settings[0].value }}
                </span>
            </h2>
            <div class="flex items-center justify-center flex-wrap gap-5 md:gap-x-[100px] md:gap-y-[32px] mt-8 "
                v-if="props.layout_settings && props.layout_settings[1] && props.layout_settings[1].features.length">
                    <div class="max-w-[245px]" v-for="(brand, index) in props.layout_settings[1].features" :key="index"
                        >
                        <figure class="thumbnail" v-if="brand[0].value">
                            <a :href="brand[2].value?brand[2].value:'javascript:void(0);'" :target="brand[2].value?'_blank':'_self'">
                                <img :src="brand[0].value.path"
                                    class=" " :alt="brand[1].value" srcset="">
                            </a>
                        </figure>
                        <figure class="fallback-img" v-else>
                            <img
                            :src="`/images/blocks/clientandpartner/${index}.svg`"
                            alt="associated  fallback image"
                           class=" rounded-lg w-[200px] h-[200px]"
                        />
                        </figure>
                    </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5 md:gap-x-[100px] md:gap-y-[32px] mt-8 " v-else>
                    <div v-for="(i,index) in 6" class=" "  :key="i"
                        >
                        <figure class="fallback-img" >
                            <img
                            :src="`/images/blocks/clientandpartner/${index}.svg`"
                            alt="associated  fallback image"
                           class=" rounded-lg w-[200px] h-[200px]"
                        />
                        </figure>
                    </div>
            </div>
        </div>
    </div>
</template>
