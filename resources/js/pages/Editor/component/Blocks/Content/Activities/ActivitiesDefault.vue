<script lang="ts" setup>
import { onMounted, ref, reactive, watch } from 'vue';

interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings:Object;
    style_settings:Object;
}
interface Style{
    "buttonType": string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
    userBlockId: null,
    layout_settings:null,
    style_settings:null
});

const styles = reactive<Style>({
    "buttonType": props.style_settings && props.style_settings[0] && props.style_settings[0].options?props.style_settings[0].value:'filled',
})

watch( props, () => {
    styles.buttonType= props.style_settings && props.style_settings[0] && props.style_settings[0].value?props.style_settings[0].value:'filled';
});
</script>
<template>
    <div :id="`userBlockLayout-${index}`" class="m-[var(--section-spacing)] relative">
        <div class="container-1320 mx-auto">
            <h2 class="text-center text-6xl">
                {{ props.layout_settings && props.layout_settings[1] && props.layout_settings[1].value?props.layout_settings[1].value:"Most Popular Activities" }}
            </h2>
            <p
                class="mt-2 md:mt-4 text-center lg:text-xl font-medium text-base-60"
            >
                {{ props.layout_settings && props.layout_settings[2] && props.layout_settings[2].value?props.layout_settings[2].value:"Find and book a great experience." }}
            </p>
        </div>
        <div
            class="container-1320 mx-auto grid grid-cols-2 lg:grid-cols-6 gap-5 md:gap-[22px] mt-8 md:mt-14"
        >
            <div
                v-for="index in 6"
                :key="index"
                class="text-center"
            >
                <figure class="pt-[139%] relative">
                    <img
                        src="https://picsum.photos/250/250"
                        alt=""
                        class="absolute top-0 left-0 rounded-[150px] object-cover mx-auto w-full h-full"
                        srcset=""
                    />
                </figure>
                <div class="pt-6">
                    <h2 class="text-2xl">
                        <a
                            class="hover:text-primary-100"
                            href="javascript:void()"
                        >Adventure
                        </a>
                    </h2>
                    <p class="text-base-40 text-lg mt-1">
                        50 tours
                    </p>
                </div>
            </div>
        </div>
        <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
            <a
                class="inline-block group relative w-full overflow-hidden rounded-lg font-medium transition-all py-3.5 px-6"
                :class="props.style_settings && props.style_settings[0] && props.style_settings[0].value && props.style_settings[0].value=='filled'?'text-white bg-gradient-custom':'border-2 text-primary-100 border-primary-100 hover:bg-primary-100 hover:text-white hover:border-primary-100'"
                :href="props.layout_settings && props.layout_settings[5] && props.layout_settings[5].value?props.layout_settings[5].value:'#'"
            >{{ props.layout_settings && props.layout_settings[4] && props.layout_settings[4].value?props.layout_settings[4].value:'View All Activities' }}</a
            >
        </div>
    </div>

</template>
