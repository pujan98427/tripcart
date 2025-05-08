<script lang="ts" setup>
import axios from "axios";
import { onMounted, ref, reactive, watch } from "vue";
import { getActivity } from "@/services/editor";

interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings: Object;
    style_settings: Object;
}
interface Style {
    buttonType: string;
    animation: string;
    animationSpeed: string;
    animationDelay: string;
    cardAnimation: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
    userBlockId: null,
    layout_settings: null,
    style_settings: null,
});

const styles = reactive<Style>({
    buttonType:
        props.style_settings &&
        props.style_settings[0] &&
        props.style_settings[0].options
            ? props.style_settings[0].value
            : "filled",
    animation: props.style_settings && props.style_settings[1] && props.style_settings[1].value ? props.style_settings[1].value : 'none',
    animationSpeed: props.style_settings && props.style_settings[2] && props.style_settings[2].value ? props.style_settings[2].value : 'slow',
    animationDelay: props.style_settings && props.style_settings[3] && props.style_settings[3].value ? props.style_settings[3].value : 'none',
    cardAnimation: props.style_settings && props.style_settings[4] && props.style_settings[4].value ? props.style_settings[4].value : 'none',
});

const activitiesData = ref([]);
const showDummyData = ref(true);
const defaultLayoutSettings = ref([
    {
        type: "layout_selection",
        text: "Layout",
        name: "layout_selector",
        options: {
            image: { text: "Image", value: null },
            video: { text: "Video", value: null },
        },
        value: null,
        classes: "border-b my-4",
    },
    {
        type: "text",
        name: "title",
        text: "Title",
        value: "Most Popular Activities",
        classes: "my-2",
    },
    {
        type: "description",
        name: "description",
        text: "Description",
        value: "You can change this section from Website Settings > Website Builder > Activities.",
        classes: "border-b my-4",
    },
    {
        type: "select",
        name: "activity_filter",
        text: "Choose Activity",
        value: "custom",
        options: ["custom"],
        activities_id: null,
        classes: "border-b my-4",
    },
    {
        type: "text",
        name: "button_label",
        text: "Button Label",
        value: "View All Activities",
        classes: "my-2",
    },
    {
        type: "url",
        name: "button_url",
        text: "Button URL",
        value: null,
        classes: "border-b my-4",
    },
]);
const defaultStyleSettings = ref([
    {
        type: "selection_option",
        text: "Button Type",
        name: "button_type",
        value: "ghost",
        options: {
            filled: { text: "Filled", value: null },
            ghost: { text: "Ghost", value: null },
        },
        classes: "border-b my-4",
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
        name: "custom_css",
        type: "custom_css",
        text: "Custom CSS",
        value: null,
        classes: "",
    },
]);
watch(props, () => {
    showDummyData.value = false;
    styles.buttonType =
        props.style_settings &&
        props.style_settings[0] &&
        props.style_settings[0].value
            ? props.style_settings[0].value
            : "filled";
    styles.animation = props.style_settings && props.style_settings[1] && props.style_settings[1].value ? props.style_settings[1].value : 'none';
    styles.animationSpeed = props.style_settings && props.style_settings[2] && props.style_settings[2].value ? props.style_settings[2].value : 'slow';
    styles.animationDelay = props.style_settings && props.style_settings[3] && props.style_settings[3].value ? props.style_settings[3].value : 'none';
    styles.cardAnimation = props.style_settings && props.style_settings[4] && props.style_settings[4].value ? props.style_settings[4].value : 'none';
    getActivitiesData();
}, { deep: true });
onMounted(() => {
    if (
        JSON.stringify(props.layout_settings) !==
        JSON.stringify(defaultLayoutSettings.value)
    ) {
        showDummyData.value = false;
    }
    if (
        JSON.stringify(props.style_settings) !==
        JSON.stringify(defaultStyleSettings.value)
    ) {
        showDummyData.value = false;
    }
    getActivitiesData();
});
const getActivitiesData = async () => {
    try {
        const response = await getActivity({
            layout_settings: props.layout_settings,
            count: 6,
        });
        activitiesData.value = response.data.data;
    } catch (error) {
        console.warn(error.message);
    }
};
</script>
<template>
    <component :is="'style'">
        {{ props.style_settings[5] ? props.style_settings[5].value : "" }}
    </component>
    <div class="m-[var(--section-spacing)] relative activity-section">
        <div class="container-1320 mx-auto">
            <h2
                class="text-center text-tc_5xl section-title max-w-[870px] mx-auto"
                :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                :style="styles.animation !== 'none' ? {
                '--animation-delay': `${parseFloat(styles.animationDelay)*0}ms`
            } : {}"
                v-if="
                    props.layout_settings &&
                    props.layout_settings[1] &&
                    props.layout_settings[1].value
                "
            >
                {{ props.layout_settings[1].value }}
            </h2>
            <p
                class="mt-2 md:mt-4 text-center lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto"
                :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                :style="styles.animation !== 'none' ? {
                    '--animation-delay': `${parseFloat(styles.animationDelay)*1}ms`
                } : {}"
                v-if="
                    props.layout_settings &&
                    props.layout_settings[2] &&
                    props.layout_settings[2].value
                "
            >
                {{ props.layout_settings[2].value }}
            </p>
        </div>
        <div
            class="container-1320 mx-auto flex items-center justify-center flex-wrap gap-5 md:gap-[22px] mt-8 md:mt-14"
        >
            <template v-if="showDummyData">
                <div
                    v-for="(item, index) in 6"
                    :key="index"
                    class="text-center basis-[193px] shrink-0"
                    :class="[styles.cardAnimation !== 'none' ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                    :style="styles.cardAnimation !== 'none' ? {
                        '--animation-delay': `${parseFloat(styles.animationDelay)*(item+2)}ms`
                    } : {}"
                >
                    <figure class="pt-[139%] relative">
                        <!-- <div class="absolute top-0 left-0 rounded-[150px] object-cover mx-auto bg-[rgba(var(--primary-color-100),0.2)]  w-full h-full fallback-img"></div> -->

                        <img
                            :src="`/images/blocks/activities/activities-4.jpg`"
                            alt="activity fallback image"
                            class="absolute top-0 left-0 rounded-[150px]"
                        />
                    </figure>
                    <div class="pt-6">
                        <h3 class="text-tc_xl act-title">
                            <a
                                class="hover:text-[rgb(var(--primary-color-100))]"
                                href="javascript:void(0);"
                                >Adventure
                            </a>
                        </h3>
                        <p class="mt-1 act-description">50 tours</p>
                    </div>
                </div>
            </template>
            <template v-else>
                <div
                    v-for="(activity, index) in activitiesData"
                    :key="index"
                    class="text-center basis-[200px] shrink-0"
                    :class="[styles.cardAnimation !== 'none' ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                    :style="styles.cardAnimation !== 'none' ? {
                        '--animation-delay': `${parseFloat(styles.animationDelay)*(index+2)}ms`
                    } : {}"
                >
                    <figure class="pt-[139%] relative act-thumbnail">
                        <img
                            :src="activity.image"
                            alt=""
                            v-if="activity.image"
                            class="absolute top-0 left-0 rounded-[150px] object-cover mx-auto w-full h-full"
                        />
                        <img
                            v-else
                            :src="`/images/blocks/activities/activities-4.jpg`"
                            alt="destination fallback image"
                            class="absolute top-0 left-0 rounded-[150px]"
                        />
                        <!-- <div v-else class="absolute top-0 left-0 rounded-[150px] object-cover mx-auto bg-[rgba(var(--primary-color-100),0.2)]  w-full h-full fallback-img"></div> -->
                    </figure>
                    <div class="pt-6">
                        <h3 class="text-tc_xl act-title">
                            <a
                                class="hover:text-[rgb(var(--primary-color-100))]"
                                href="javascript:void(0);"
                                >{{ activity.name }}
                            </a>
                        </h3>
                        <p class="mt-1 act-description">
                            {{ activity.trips_count
                            }}{{
                                activity.trips_count > 1 ? " tours" : " tour"
                            }}
                        </p>
                    </div>
                </div>
            </template>
        </div>
        <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
            <a
                v-if="
                    props.layout_settings &&
                    props.layout_settings[4] &&
                    props.layout_settings[4].value
                "
                class="inline-block text-tc_sm group relative w-full overflow-hidden rounded font-medium transition-all py-3.5 px-6 section-btn"
                :class="
                        [ props.style_settings &&
                        props.style_settings[0] &&
                        props.style_settings[0].value &&
                        props.style_settings[0].value == 'filled'
                            ? 'border-2 hover:text-[rgb(var(--primary-color-100))] bg-[rgb(var(--primary-color-100))] hover:bg-transparent text-white border-[rgb(var(--primary-color-100))]'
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
                :href="
                    props.layout_settings &&
                    props.layout_settings[5] &&
                    props.layout_settings[5].value
                        ? props.layout_settings[5].value
                        : 'javascript:void(0);'
                "
                >{{ props.layout_settings[4].value }}</a
            >
        </div>
    </div>
</template>
