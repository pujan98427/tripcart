<script lang="ts" setup>
import { ref,reactive, watch } from 'vue';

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
    "buttonType": props.style_settings && props.style_settings[2] && props.style_settings[2].options?props.style_settings[2].value:'filled',
})

watch( props, () => {
    styles.buttonType= props.style_settings && props.style_settings[0] && props.style_settings[0].value?props.style_settings[0].value:'filled';
});
</script>
<template>
    <div :id="`userBlockLayout-${index}`" class="m-[var(--section-spacing)] relative">
        <h2 class="text-center text-6xl">{{ props.layout_settings && props.layout_settings[1] && props.layout_settings[1].value?props.layout_settings[1].value:"Next Travel Destinations" }}</h2>
        <p
            class="mt-2 md:mt-4 text-center lg:text-xl font-medium text-base-60"
        >
        {{ props.layout_settings && props.layout_settings[2] && props.layout_settings[2].value?props.layout_settings[2].value:"Popular Destinations" }}
        </p>
        <div
            class="container-1320 mx-auto grid md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-[22px] mt-8 md:mt-14"
        >
            <div
                v-for="item in 3"
                class="relative group "
            >
            <!-- group-hover:h-[calc(100%_-_50px)] h-full -->
                <figure class="group-hover:scale-y-[0.9] origin-top scale-100 duration-300 transition-all ease-in-out">
                    <img
                        src="https://img.freepik.com/free-photo/maldives-island_1203-7357.jpg"
                        alt=""
                        class="rounded-lg w-full object-cover h-full"
                    />
                </figure>
                <div class="translate-y-0 group-hover:-translate-y-[50px] duration-300 transition-all ease-in-out">
                    <div
                        class="pt-8  text-center "
                    >
                        <div
                            class="group-hover:translate-y-0  duration-300 transition-all ease-in-out"
                        >
                            <h3 class="text-2xl text-base-100">
                                <a
                                    class="hover:text-primary-100"
                                    href="javascript:void()"
                                >Nepal</a
                                >
                            </h3>

                            <p class="text-base-70 mt-2 text-lg">
                                15 tours
                            </p>
                        </div>
                        <div
                            class="relative mt-4 translate-y-[97px] opacity-0 group-hover:opacity-100 group-hover:translate-y-0 group-hover:block duration-300 transition-all ease-in-out"
                        >
                            <a
                                class="inline-block rounded-lg py-[7px] px-6 group text-white font-medium transition-all bg-gradient-custom"
                                href="javascript:void();"
                            >{{ props.layout_settings && props.layout_settings[4] && props.layout_settings[4].value?props.layout_settings[4].value:'Explore All Tours' }}</a
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
            <a
                class="inline-block group relative w-full overflow-hidden rounded-lg font-medium transition-all py-3.5 px-6"
                :class="props.style_settings && props.style_settings[0] && props.style_settings[0].value && props.style_settings[0].value=='filled'?'text-white bg-gradient-custom':'border-2 text-primary-100 border-primary-100 hover:bg-primary-100 hover:text-white hover:border-primary-100'"
                :href="props.layout_settings && props.layout_settings[6] && props.layout_settings[6].value?props.layout_settings[6].value:'#'"
            >{{ props.layout_settings && props.layout_settings[5] && props.layout_settings[5].value?props.layout_settings[5].value:'View All Destinations' }}</a>
        </div>
    </div>
    <!--    </section>-->
</template>
