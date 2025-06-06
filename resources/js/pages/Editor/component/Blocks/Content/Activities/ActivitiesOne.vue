<script lang="ts" setup>
import { onMounted, ref, reactive, watch, computed } from 'vue';
import { getActivity } from "@/services/editor";

interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings:Object;
    style_settings:Object;
}
interface Style{
    "buttonType": string;
    animation: string;
    animationSpeed: string;
    animationDelay: string;
    cardAnimation: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
    userBlockId: null,
    layout_settings:null,
    style_settings:null
});

// Helper function to safely get values from props
const getPropValue = (type: 'layout' | 'style', index: number, option?: string) => {
    const settings = type === 'layout' ? props.layout_settings : props.style_settings;
    if (!settings || !settings[index]) return null;
    
    if (option && settings[index].options) {
        return settings[index].options[option]?.value;
    }
    return settings[index].value;
};

const styles = reactive<Style>({
    buttonType: getPropValue('style', 0) || 'filled',
    animation: getPropValue('style', 1) || 'none',
    animationSpeed: getPropValue('style', 2) || 'slow',
    animationDelay: getPropValue('style', 3) || 'none',
    cardAnimation: getPropValue('style', 4) || 'none',
});

// Computed properties for layout values
const title = computed(() => props.layout_settings?.[1]?.value);
const description = computed(() => props.layout_settings?.[2]?.value);
const buttonLabel = computed(() => props.layout_settings?.[4]?.value);
const buttonUrl = computed(() => props.layout_settings?.[5]?.value);
const customStyle = computed(() => props.style_settings?.[5]?.value || '');
const isFilledButton = computed(() => props.style_settings?.[0]?.value === 'filled');

const activitiesData = ref([]);
const showDummyData = ref(true);
const defaultLayoutSettings =ref(
    [
        {
            "type":"layout_selection",
            "text" : "Layout",
            "name":"layout_selector",
            "options" : {
                "image" : {"text" : "Image", "value" : null},
                "video" : {"text" : "Video", "value" : null}
            },
            "value":null,
            "classes":'border-b my-4',
        },
        {
            "type":"text",
            "name":"title",
            "text" : "Title",
            "value" : "Most Popular Activities",
            "classes":'my-2',
        },
        {
            "type":"description",
            "name":"description",
            "text" : "Description",
            "value" : "You can change this section from Website Settings > Website Builder > Activities.",
            "classes":'border-b my-4',
        },
        {
            "type":"select",
            "name":"activity_filter",
            "text" : "Choose Activity",
            "value":"custom",
            "options":[
                "custom"
            ],
            "activities_id":null,
            "classes":'border-b my-4',
        },
        {
            "type":"text",
            "name":"button_label",
            "text" : "Button Label",
            "value" : "View All Activities",
            "classes":'my-2',
        },
        {
            "type":"url",
            "name":"button_url",
            "text" : "Button URL",
            "value" : null,
            "classes":'border-b my-4',
        },
    ]);
const defaultStyleSettings = ref(
    [
        {
            "type":"selection_option",
            "text" : "Button Type",
            "name" : "button_type",
            "value" : "ghost",
            "options" : {
                "filled" : {"text" : "Filled", "value" : null},
                "ghost" : {"text" : "Ghost", "value" : null},
            },
            "classes":'border-b my-4',
        },
        {
        type: "select",
        name: "animation",
        text: "Animation",
        value: "none",
        options: ["none",
            "slide_up_fade_in",
            "slide_down_fade_in",
            "slide_left_fade_in",
            "slide_right_fade_in",
            "clip_in",
            "zoom_in",
            "zoom_out",
            "zoom_in_up",
            "zoom_in_down",
            "zoom_in_left",
            "zoom_in_right",
            "zoom_out_up",
            "zoom_out_down",
            "zoom_out_left",
            "zoom_out_right",
            "flip_left",
            "flip_right",
            "flip_up",
            "flip_down"],
        classes: "mt-4"
        },
        {
            type: "selection_option",
            name: "animation_speed",
            text: "Animation Speed",
            value: "slow",
            options: {
                slow : {
                    text: "Slow",
                    value: "slow"
                },
                medium : {
                    text: "Medium",
                    value: "medium"
                },
                fast : {
                    text: "Fast",
                    value: "fast"
                },
            },
            classes: "mt-4"
        },
        {
            type: "select",
            name: "animation_delay",
            text: "Animation Delay",
            value: "none",
            options: ["none",
                "100ms",
                "200ms",
                "300ms",
                "400ms",
                "500ms",],
            classes: "mt-4"
        },
        {
            type: "select",
            name: "card_animation",
            text: "Card Animation",
            value: "none",
            options: ["none",
                "slide_up_fade_in",
                "slide_down_fade_in",
                "slide_left_fade_in",
                "slide_right_fade_in",
                "clip_in",
                "zoom_in",
                "zoom_out",
                "zoom_in_up",
                "zoom_in_down",
                "zoom_in_left",
                "zoom_in_right",
                "zoom_out_up",
                "zoom_out_down",
                "zoom_out_left",
                "zoom_out_right",
                "flip_left",
                "flip_right",
                "flip_up",
                "flip_down"],
            classes: "mt-4"
        },
        {
            "name": "custom_css",
            "type": "custom_css",
            "text": "Custom CSS",
            "value": null,
            "classes": "",
        },
    ]);
watch(props, () => {
    showDummyData.value = false;
    styles.buttonType = getPropValue('style', 0) || 'filled';
    styles.animation = getPropValue('style', 1) || 'none';
    styles.animationSpeed = getPropValue('style', 2) || 'slow';
    styles.animationDelay = getPropValue('style', 3) || 'none';
    styles.cardAnimation = getPropValue('style', 4) || 'none';
    getActivitiesData();
}, { deep: true });
onMounted(() => {
    if(JSON.stringify(props.layout_settings) !== JSON.stringify(defaultLayoutSettings.value)){
        showDummyData.value = false;
    }
    if(JSON.stringify(props.style_settings) !== JSON.stringify(defaultStyleSettings.value)){
        showDummyData.value = false;
    }
    getActivitiesData();
});
const getActivitiesData = async () => {
    try{
        const response = await getActivity({layout_settings:props.layout_settings,count:6});
        activitiesData.value = response.data.data;
    }catch (error) {
        console.warn(error.message);
    }
}
</script>
<template>
    <component :is="'style'">
        {{ customStyle }}
    </component>
    <div  class="m-[var(--section-spacing)] relative activity-section activity-one">
        <div class="container-1320 mx-auto">
            <h2 class="text-center text-tc_5xl section-title max-w-[870px] mx-auto" 
                :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                :style="styles.animation !== 'none' ? {
                '--animation-delay': `${parseFloat(styles.animationDelay)*0}ms`
                } : {}" 
                v-if="props.layout_settings && props.layout_settings[1] && props.layout_settings[1].value">
                {{ title }}
            </h2>
            <p
                class="mt-2 md:mt-4 text-center lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto"
                :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                :style="styles.animation !== 'none' ? {
                '--animation-delay': `${parseFloat(styles.animationDelay)*1}ms`
                } : {}"
                v-if="props.layout_settings && props.layout_settings[2] && props.layout_settings[2].value"
            >
                {{ description }}
            </p>
        </div>
        <div
            class="container-1320 mx-auto grid grid-cols-2 lg:grid-cols-4 gap-5 md:gap-[22px] mt-8 md:mt-14"
        >
            <template v-if="showDummyData">
                <div
                    v-for="(item,index) in 8"
                    :key="index"
                    class="border border-base-30 rounded-[32px] p-6 shadow-[0_0_0_0px_#00000000] hover:shadow-[16px_32px_40px_0px_#00000014] transition-all duration-300 ease-in-out"
                    :class="[styles.cardAnimation !== 'none' ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                    :style="styles.cardAnimation !== 'none' ? {
                        '--animation-delay': `${parseFloat(styles.animationDelay)*(item+2)}ms`
                    } : {}"
                >
                    <figure>

                        <img
                            :src="`/images/blocks/blog/blog-1.jpg`"
                            alt="activity fallback image"
                            class="w-[72px] h-[72px] rounded-2xl"
                        />
                    </figure>
                    <div class="pt-6">
                        <h3 class="text-tc_lg act-title">
                            <a
                                class="hover:text-[rgb(var(--primary-color-100))]"
                                href="javascript:void(0);"
                            >Adventure
                            </a>
                        </h3>
                        <p class="text-tc_sm  mt-1 act-description">
                            74 tours
                        </p>
                    </div>
                </div>
            </template>
            <template v-else>
                <div
                    v-for="(activity,index) in activitiesData"
                    :key="index"
                    class="border border-base-30 rounded-[32px] p-6 shadow-[0_0_0_0px_#00000000] hover:shadow-[16px_32px_40px_0px_#00000014] transition-all duration-300 ease-in-out"
                    :class="[styles.cardAnimation !== 'none' ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                    :style="styles.cardAnimation !== 'none' ? {
                        '--animation-delay': `${parseFloat(styles.animationDelay)*(index+2)}ms`
                    } : {}"
                >
                    <figure class="act-thumbnail">
                        <img
                            :src="activity.image"
                            alt=""
                            v-if="activity.image"
                            class="rounded-2xl object-cover w-[72px] h-[72px]"
                            srcset=""
                        />
                        <img v-else
                            :src="`/images/blocks/activities/activities-1.jpg`"
                            alt="activity fallback image"
                            class="w-[72px] h-[72px] rounded-2xl"
                        />
                    </figure>
                    <div class="pt-6">
                        <h3 class="text-tc_lg act-title">
                            <a
                                class="hover:text-[rgb(var(--primary-color-100))]"
                                href="javascript:void(0);"
                            >{{ activity.name }}
                            </a>
                        </h3>
                        <p class="text-tc_sm  mt-1 act-description">
                            {{ activity.trips_count }}{{ activity.trips_count>1?' tours':' tour'}}
                        </p>
                    </div>
                </div>
            </template>
        </div>
        <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
            <a
                v-if="props.layout_settings && props.layout_settings[4] && props.layout_settings[4].value"
                class="inline-block text-tc_sm group relative w-full overflow-hidden rounded font-medium transition-all py-3.5 px-6 section-btn"
                :class="
                        [ isFilledButton ? 'border-2 hover:text-[rgb(var(--primary-color-100))] bg-[rgb(var(--primary-color-100))] hover:bg-transparent text-white border-[rgb(var(--primary-color-100))]'
                            : 'border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))] hover:text-white hover:border-[rgb(var(--primary-color-100))]',
                        styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '',
                    ]"
                    :style="styles.animation !== 'none' ? {
                    '--animation-delay': `${parseFloat(styles.animationDelay)}ms`
                    } : {}"
                 :target="
                    props.layout_settings &&
                    props.layout_settings[5] &&
                    props.layout_settings[5].value
                        ? '_blank'
                        : '_self'
                "
                :href="buttonUrl"
            >{{ buttonLabel }}</a
            >
        </div>
    </div>

</template>
