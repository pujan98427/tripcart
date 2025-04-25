<script lang="ts" setup>
import axios from "axios";
import { ref, reactive, watch, onMounted } from "vue";
import { getActivity } from "@/services/editor";
import { getDestination } from "@/services/editor";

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
const destinationsData = ref([]);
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
            "value" : "Choose Your Destination",
            "classes":'my-2',
        },
        {
            "type":"description",
            "name":"description",
            "text" : "Description",
            "value" : "You can change this section from Website Settings > Website Builder > Destinations.",
            "classes":'border-b my-4',
        },
        {
            "type":"select",
            "name":"destination_filter",
            "text" : "Choose Destinations",
            "value":"custom",
            "options":[
                "custom"
            ],
            "destinations_id":null,
            "classes":'border-b my-4',
        },
        {
            "type":"text",
            "name":"destionation_button_label",
            "text" : "Destination Button Label",
            "value" : "Explore All Tours",
            "classes":'my-2',
        },
        {
            "type":"text",
            "name":"button_label",
            "text" : "Button Label",
            "value" : "View All Destinations",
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
watch( props, () => {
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
    getDestinationsData();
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
    getDestinationsData();
});
const getDestinationsData = async () => {
    try {
        const response = await getDestination({
            layout_settings: props.layout_settings,
        });
        destinationsData.value = response.data.data;
    } catch (error) {
        console.warn(error.message);
    }
};
</script>
<template>
    <component :is="'style'">
        {{ props.style_settings[5] ? props.style_settings[5].value : "" }}
    </component>
    <div class="m-[var(--section-spacing)] relative destination-section">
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
        <div
            class="container-1320 mx-auto flex flex-wrap justify-center gap-5 auto-rows-auto content-start grid-row md:gap-[22px] mt-8 md:mt-14"
        >
            <template v-if="showDummyData">
                <div v-for="(item,index) in 3" class="relative group overflow-hidden sm:max-w-[calc(50%_-_15px)] lg:max-w-[calc(33.33%_-_15px)]"
                :class="[styles.cardAnimation !== 'none' ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                :style="styles.cardAnimation !== 'none' ? {
                    '--animation-delay': `${parseFloat(styles.animationDelay)*(item+2)}ms`
                } : {}"
                >
                    <figure class="rounded-lg aspect-[5/6] flex items-center justify-center dest-thumbnail">
                        <img
                            :src="`/images/blocks/destination/destination-0.jpg`"
                            alt="destination fallback image"
                            class="rounded-lg max-[767px]:w-full"
                        />
                    </figure>
                    <div class="absolute bottom-0 text-center left-0 right-0">
                        <div
                            class="pb-8 rounded-b-lg pt-24 bg-[linear-gradient(180deg,rgba(0,0,0,0)0%,rgba(0,0,0,0.8)100%)]"
                        >
                            <div
                                class="group-hover:translate-y-0 translate-y-[64px] duration-300 transition-all ease-in-out"
                            >
                                <h3 class="text-tc_xl !text-white dest-title">
                                    <a
                                        class="hover:text-[rgb(var(--primary-color-100))]"
                                        href="javascript:void(0);"
                                        >Nepal</a
                                    >
                                </h3>

                                <p
                                    class="text-white mt-2 dest-description"
                                >
                                    15 tours
                                </p>
                            </div>
                            <div
                                class="relative mt-4 translate-y-[97px] opacity-0 group-hover:opacity-100 group-hover:translate-y-0 group-hover:block duration-300 transition-all ease-in-out"
                            >
                                <a
                                    v-if="
                                        props.layout_settings &&
                                        props.layout_settings[4] &&
                                        props.layout_settings[4].value
                                    "
                                    class="inline-block text-tc_sm rounded py-[7px] px-6 group font-medium transition-all border-2 hover:text-[rgb(var(--primary-color-100))] bg-[rgb(var(--primary-color-100))] hover:bg-white text-white border-[rgb(var(--primary-color-100))] dest-btn"
                                    href="javascript:void();"
                                    >{{ props.layout_settings[4].value }}</a
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </template>
            <template v-else>
                <div
                    v-for="(destination, index) in destinationsData"
                    :key="index"
                    class="relative group overflow-hidden sm:max-w-[calc(50%_-_15px)] lg:max-w-[calc(33.33%_-_15px)]"
                    :class="[styles.cardAnimation !== 'none' ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                    :style="styles.cardAnimation !== 'none' ? {
                        '--animation-delay': `${parseFloat(styles.animationDelay)*(index+2)}ms`
                    } : {}"
                >
                    <figure
                        class="rounded-lg  overflow-hidden flex items-center justify-center dest-thumbnail"
                    >
                        <img
                            :src="destination.image"
                            alt=""
                            v-if="destination.image"
                            class="rounded-lg aspect-[5/6]    object-cover"
                        />
                        <img
                            v-else
                            :src="`/images/blocks/destination/destination-0.jpg`"
                            alt="destination fallback image"
                            class="rounded-lg aspect-[5/6] h-full object-cover"
                        />
                    </figure>
                    <div class="absolute bottom-0 text-center left-0 right-0">
                        <div
                            class="pb-8 rounded-b-lg pt-24 bg-[linear-gradient(180deg,rgba(0,0,0,0)0%,rgba(0,0,0,0.8)100%)]"
                        >
                            <div
                                class="group-hover:translate-y-0 duration-300 transition-all ease-in-out"
                                :class="
                                    props.layout_settings &&
                                    props.layout_settings[4] &&
                                    props.layout_settings[4].value
                                        ? 'translate-y-[64px]'
                                        : ''
                                "
                            >
                                <h3 class="text-tc_xl !text-white">
                                    <a
                                        class="hover:text-[rgb(var(--primary-color-100))] dest-title"
                                        href="javascript:void(0)"
                                        >{{ destination.name }}</a
                                    >
                                </h3>

                                <p
                                    class="text-white mt-2 dest-description"
                                >
                                    {{ destination.trips_count }}
                                    {{
                                        destination.trips_count > 1
                                            ? "tours"
                                            : "tour"
                                    }}
                                </p>
                            </div>
                            <div
                                v-if="
                                    props.layout_settings &&
                                    props.layout_settings[4] &&
                                    props.layout_settings[4].value
                                "
                                class="relative mt-4 translate-y-[97px] opacity-0 group-hover:opacity-100 group-hover:translate-y-0 group-hover:block duration-300 transition-all ease-in-out"
                            >
                                <a
                                    class="inline-block text-tc_sm rounded py-[7px] px-6 group font-medium transition-all border-2 hover:text-[rgb(var(--primary-color-100))] bg-[rgb(var(--primary-color-100))] hover:bg-white text-white border-[rgb(var(--primary-color-100))] dest-btn"
                                    href="javascript:void(0);"
                                    >{{ props.layout_settings[4].value }}</a
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
            <a
                v-if="
                    props.layout_settings &&
                    props.layout_settings[5] &&
                    props.layout_settings[5].value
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
                    '--animation-delay': `${parseFloat(styles.animationDelay)*(destinationsData.length+2)}ms`
                    } : {}"
                :target="
                    props.layout_settings &&
                    props.layout_settings[6] &&
                    props.layout_settings[6].value
                        ? '_blank'
                        : '_self'
                "
                :href="
                    props.layout_settings &&
                    props.layout_settings[6] &&
                    props.layout_settings[6].value
                        ? props.layout_settings[6].value
                        :'javascript:void(0);'
                "
                >{{ props.layout_settings[5].value }}</a
            >
        </div>
    </div>
    <!--    </section>-->
</template>
