<script lang="ts" setup>
import { ref, reactive, onMounted, watch } from "vue";
import { TabGroup, TabList, Tab, TabPanels, TabPanel } from "@headlessui/vue";
import { fetchPlatformReviews } from "@/services/review";
import TrustpilotColorSvg from "@/svgs/TrustpilotColorSvg.vue";
import TripadvisorColorSvg from "@/svgs/TripadvisorColorSvg.vue";
import GoogleColorSvg from "@/svgs/GoogleColorSvg.vue";
import TripadvisorRating from "@/pages/Reviews/components/TripadvisorRating.vue";
import TrustpilotRating from "@/pages/Reviews/components/TrustpilotRating.vue";
import GoogleRating from "@/pages/Reviews/components/GoogleRating.vue";
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";

// const defaultLayoutSettings = ref([
//     {
//         type: "text",
//         name: "title",
//         text: "Title",
//         value: "Trusted by Thousands of Explorers",
//         classes: "my-2",
//     },
//     {
//         type: "description",
//         name: "description",
//         text: "Description",
//         value: "Hear directly from our travelers - real experiences, honest feedback, and memories that last a lifetime.",
//         classes: "border-b my-4",
//     },
//     {
//         type: "select",
//         name: "review_platforms",
//         text: "Review Platforms",
//         value: "custom",
//         options: ["custom"],
//         platform_id: null,
//         classes: "my-4",
//     },
//     {
//         type: "slider",
//         name: "no_of_reviews",
//         text: "No. of Reviews",
//         value: 6,
//         default: 6,
//         max: 12,
//         classes: "my-4",
//     },
//     {
//         type: "slider",
//         name: "reviews_per_row",
//         text: "Reviews per Row",
//         value: 3,
//         default: 3,
//         max: 4,
//         classes: "border-b my-4",
//     },
//     {
//         type: "text",
//         name: "button_label",
//         text: "Button Label",
//         value: "View All Reviews",
//         classes: "my-2",
//     },
//     {
//         type: "url",
//         name: "button_url",
//         text: "Button URL",
//         value: null,
//         classes: "border-b my-4",
//     },
// ]);

// const defaultStyleSettings = ref([
//     {
//         type: "selection_option",
//         text: "Button Type",
//         name: "button_type",
//         value: "ghost",
//         options: {
//             filled: {
//                 text: "Filled",
//                 value: null,
//             },
//             ghost: {
//                 text: "Ghost",
//                 value: null,
//             },
//         },
//         classes: "border-b my-4",
//     },
//     {
//         type: "color_picker",
//         text: "Background Color",
//         name: "background_color",
//         value: "#FFFFFF",
//         default: "#FFFFFF",
//         classes: "py-3",
//     },
//     {
//         type: "slider",
//         text: "Padding",
//         name: "padding",
//         options: {
//             top: { text: "Top", value: 24, default: 24, name: "padding" },
//             right: { text: "Right", value: 24, default: 24, name: "padding" },
//             bottom: { text: "Bottom", value: 24, default: 24, name: "padding" },
//             left: { text: "Left", value: 24, default: 24, name: "padding" },
//         },
//         classes: "border-b my-4",
//     },
//     {
//         type: "slider",
//         text: "Margin",
//         name: "margin",
//         options: {
//             top: { text: "Top", value: 24, default: 24, name: "margin" },
//             bottom: { text: "Bottom", value: 24, default: 24, name: "margin" },
//         },
//         classes: "border-b my-4",
//     },
//     // Add more style settings as needed
// ]);

interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings: Object;
    style_settings: Object;
}

interface Style {
    reviewsPerRow: string;
    buttonType: string;
    sectionBackgroundColor: string;
    paddingTop: string;
    paddingRight: string;
    paddingLeft: string;
    paddingBottom: string;
    marginTop: string;
    marginBottom: string;
}

interface ReviewPlatformData {
    data: any[];
    meta: {
        total: number;
        average_rating: number;
    };
}
interface Layout {
    noOfReviews: string;
    reviewsPlatform: string[];
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
    userBlockId: null,
    layout_settings: null,
    style_settings: null,
});

const styles = reactive<Style>({
    reviewsPerRow:
        props.layout_settings &&
        props.layout_settings[4] &&
        props.layout_settings[4].value
            ? props.layout_settings[4].value
            : 3,
    buttonType:
        props.style_settings &&
        props.style_settings[0] &&
        props.style_settings[0].options
            ? props.style_settings[0].value
            : "filled",
    sectionBackgroundColor:
        props.style_settings &&
        props.style_settings[1] &&
        props.style_settings[1].value
            ? props.style_settings[1].value
            : "#ffffff",
    paddingTop:
        props.style_settings &&
        props.style_settings[2] &&
        props.style_settings[2].options
            ? props.style_settings[2].options["top"].value + "px"
            : "24px",
    paddingRight:
        props.style_settings &&
        props.style_settings[2] &&
        props.style_settings[2].options
            ? props.style_settings[2].options["right"].value + "px"
            : "24px",
    paddingLeft:
        props.style_settings &&
        props.style_settings[2] &&
        props.style_settings[2].options
            ? props.style_settings[2].options["left"].value + "px"
            : "24px",
    paddingBottom:
        props.style_settings &&
        props.style_settings[2] &&
        props.style_settings[2].options
            ? props.style_settings[2].options["bottom"].value + "px"
            : "24px",
    marginTop:
        props.style_settings &&
        props.style_settings[3] &&
        props.style_settings[3].options
            ? props.style_settings[3].options["top"].value + "px"
            : "24px",
    marginBottom:
        props.style_settings &&
        props.style_settings[3] &&
        props.style_settings[3].options
            ? props.style_settings[3].options["bottom"].value + "px"
            : "24px",
});

const layouts = reactive<Layout>({
    noOfReviews:
        props.layout_settings &&
        props.layout_settings[3] &&
        props.layout_settings[3].value
            ? props.layout_settings[3].value
            : 6,
    reviewsPlatform:
        props.layout_settings &&
        props.layout_settings[2] &&
        props.layout_settings[2].value
            ? props.layout_settings[2].value
            : [],
});

watch(
    props,
    () => {
        for (const key in platformReviews) {
            delete platformReviews[key];
        }
        layouts.noOfReviews =
            props.layout_settings &&
            props.layout_settings[3] &&
            props.layout_settings[3].value
                ? props.layout_settings[3].value
                : 6;
        layouts.reviewsPlatform =
            props.layout_settings &&
            props.layout_settings[2] &&
            props.layout_settings[2].value
                ? props.layout_settings[2].value
                : [];
        styles.reviewsPerRow =
            props.layout_settings &&
            props.layout_settings[4] &&
            props.layout_settings[4].value
                ? props.layout_settings[4].value
                : 3;
        styles.sectionBackgroundColor =
            props.style_settings &&
            props.style_settings[1] &&
            props.style_settings[1].value
                ? props.style_settings[1].value
                : "#ffffff";
        styles.buttonType =
            props.style_settings &&
            props.style_settings[0] &&
            props.style_settings[0].value
                ? props.style_settings[0].value
                : "filled";
        styles.paddingTop =
            props.style_settings &&
            props.style_settings[2] &&
            props.style_settings[2].options
                ? props.style_settings[2].options["top"].value + "px"
                : "24px";
        styles.paddingRight =
            props.style_settings &&
            props.style_settings[2] &&
            props.style_settings[2].options
                ? props.style_settings[2].options["right"].value + "px"
                : "24px";
        styles.paddingLeft =
            props.style_settings &&
            props.style_settings[2] &&
            props.style_settings[2].options
                ? props.style_settings[2].options["left"].value + "px"
                : "24px";
        styles.paddingBottom =
            props.style_settings &&
            props.style_settings[2] &&
            props.style_settings[2].options
                ? props.style_settings[2].options["bottom"].value + "px"
                : "24px";
        styles.marginTop =
            props.style_settings &&
            props.style_settings[3] &&
            props.style_settings[3].options
                ? props.style_settings[3].options["top"].value + "px"
                : "24px";
        styles.marginBottom =
            props.style_settings &&
            props.style_settings[3] &&
            props.style_settings[3].options
                ? props.style_settings[3].options["bottom"].value + "px"
                : "24px";
        filters.value.perPage = layouts.noOfReviews;
        fetchReviews();
    },
    { deep: true },
);

const platformReviews = reactive<Record<string, ReviewPlatformData>>({});

const loading = ref(true);
const emptyMessage = ref({
    title: "No review available",
});

const filters = ref({
    search_rating: null,
    search_type: null,
    search_review: null,
    show_disable_review: false,
    sort_by: null,
    sort_order: null,
    page: 1,
    perPage: props.layout_settings[3].value,
});

const fetchReviews = async () => {
    try {
        loading.value = true;
        const platforms = layouts.reviewsPlatform;
        platforms.forEach((platform) => {
            platformReviews[platform] = {
                data: [],
                meta: {
                    total: 0,
                    average_rating: 0,
                },
            };
        });

        await Promise.all(
            platforms.map(async (platform) => {
                filters.value.search_type = platform;
                const response = await fetchPlatformReviews(filters.value);
                if (response.status && response.data) {
                    platformReviews[platform] = {
                        data: response.data.data || [],
                        meta: response.data.meta || {
                            total: 0,
                            average_rating: 0,
                        },
                    };
                }
            }),
        );
    } catch (error) {
        console.error("Error fetching reviews:", error);
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    fetchReviews();
});

const currentSlideIndex = ref(1);
const slides = ref([]);

const previous = () => {
    if (currentSlideIndex.value > 1) {
        currentSlideIndex.value = currentSlideIndex.value - 1;
    } else {
        currentSlideIndex.value = slides.value.length;
    }
};

const next = () => {
    if (currentSlideIndex.value < slides.value.length) {
        currentSlideIndex.value = currentSlideIndex.value + 1;
    } else {
        currentSlideIndex.value = 1;
    }
};

function changeTab(index: number) {
    const platforms = Object.keys(platformReviews);
    const platformName = platforms[index];
    if (platformName && platformReviews[platformName]) {
        slides.value = platformReviews[platformName].data;
    } else {
        slides.value = [];
    }
}
</script>

<template>
    <component :is="'style'">
        #userBlockLayout-{{ index }}{ 
            --sectionBackgroundColor:{{styles.sectionBackgroundColor}};
            --reviewsPerRow:{{styles.reviewsPerRow}};
            --paddingTop:{{styles.paddingTop}};
            --paddingRight:{{styles.paddingRight}};
            --paddingBottom:{{styles.paddingBottom}};
            --paddingLeft:{{styles.paddingLeft}};
            --marginTop:{{styles.marginTop}};
            --marginBottom:{{styles.marginBottom}};
        }
    </component>
    <div
        class="m-[var(--section-spacing)] md:mt-[var(--marginTop)] md:mb-[var(--marginBottom)] relative customer-reviews-section"
    >
        <div
            class="bg-[var(--sectionBackgroundColor)] mx-5 rounded-[32px] py-6 md:pt-[var(--paddingTop)] md:pb-[var(--paddingBottom)] md:pr-[var(--paddingRight)] md:pl-[var(--paddingLeft)] relative"
        >
            <div class="container-1320 mx-auto">
                <h2
                    class="text-center text-tc_5xl section-title max-w-[870px] mx-auto"
                    v-if="
                        props.layout_settings &&
                        props.layout_settings[0] &&
                        props.layout_settings[0].value
                    "
                >
                    {{ props.layout_settings[0].value }}
                </h2>
                <p
                    class="mt-2 sm:mt-4 text-center lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto"
                    v-if="
                        props.layout_settings &&
                        props.layout_settings[1] &&
                        props.layout_settings[1].value
                    "
                >
                    {{ props.layout_settings[1].value }}
                </p>
            </div>
            <div
                class="container-1320 mx-auto mt-8 sm:mt-14"
                v-if="layouts.reviewsPlatform.length !== 0"
            >
                <TabGroup @change="changeTab">
                    <div
                        class="overflow-hidden"
                        v-if="layouts.reviewsPlatform.length > 1"
                    >
                        <TabList
                            class="flex gap-3 space-x-1 rounded-[60px] bg-[#FAFAFB] border border-[rgb(var(--base-color-30))] p-1 max-w-[874px] mx-auto snap-x snap-mandatory flex-nowrap overflow-auto small-scroll small-v-scroll"
                        >
                            <Tab
                                v-for="platformReview in Object.keys(
                                    platformReviews,
                                )"
                                as="template"
                                :key="platformReview"
                                v-slot="{ selected }"
                            >
                                <button
                                    :class="[
                                        'w-full rounded-[60px] py-2 px-4 text-sm flex items-center justify-center gap-2 snap-center',
                                        'focus:bg-white',
                                        selected
                                            ? 'bg-white shadow-2 text-base-100'
                                            : 'text-base-100 text-opacity-50 hover:bg-white hover:shadow-2 hover:text-base-100',
                                    ]"
                                >
                                    <component
                                        :is="
                                            platformReview === 'Google'
                                                ? GoogleColorSvg
                                                : platformReview ===
                                                    'Tripadvisor'
                                                  ? TripadvisorColorSvg
                                                  : TrustpilotColorSvg
                                        "
                                    />
                                    <span class="font-semibold leading-5">{{
                                        platformReview
                                    }}</span>
                                    <span
                                        class="rounded-2xl bg-[#FAFAFA] px-2 border font-medium border-[rgb(var(--base-color-30))] text-xs"
                                    >
                                        {{
                                            platformReviews[platformReview].meta
                                                .average_rating
                                        }}
                                    </span>
                                </button>
                            </Tab>
                        </TabList>
                    </div>
                    <TabPanels class="mt-10">
                        <TabPanel
                            v-for="(platformReview, idx) in Object.entries(
                                platformReviews,
                            )"
                            :key="idx"
                            :class="['relative w-full overflow-hidden']"
                        >
                            <!-- Previous button -->
                            <button
                                v-if="slides.length > 1"
                                type="button"
                                class="sm:hidden h-[calc(100%-32px)] absolute outline-none btn-prev -left-0 top-0 z-[1] flex w-8 text-[rgb(var(--primary-color-100))] !bg-transparent items-center justify-center border-0 bg-none p-0 text-center"
                                aria-label="previous slide"
                                @click="previous"
                            >
                                <span
                                    class="flex items-center justify-center -rotate-90 [&>svg]:w-5 [&>svg]:h-5"
                                >
                                    <ChevronDownSvg />
                                </span>
                                <span class="sr-only"> Previous </span>
                            </button>
                            <!-- Next button -->
                            <button
                                v-if="slides.length > 1"
                                type="button"
                                class="sm:hidden h-[calc(100%-32px)] absolute outline-none btn-next -right-0 top-0 z-[1] flex w-8 text-[rgb(var(--primary-color-100))] !bg-transparent items-center justify-center border-0 bg-none p-0 text-center"
                                aria-label="next slide"
                                @click="next"
                            >
                                <span
                                    class="flex items-center rounded-full rotate-90 [&>svg]:w-5 [&>svg]:h-5"
                                >
                                    <ChevronDownSvg />
                                </span>
                                <span class="sr-only"> Next </span>
                            </button>
                            <!-- Reviews slides -->
                            <div
                                class="relative w-full sm:columns-2 gap-[22px] lg:columns-[var(--reviewsPerRow)]"
                            >
                                <template
                                    v-for="(review, index) in platformReview[1]
                                        .data"
                                    :key="review.id"
                                >
                                    <div
                                        :class="[
                                            currentSlideIndex === index + 1
                                                ? 'block'
                                                : 'max-[640px]:hidden',
                                        ]"
                                    >
                                        <div
                                            class="p-8 sm:p-6 bg-white border border-[rgb(var(--base-color-30))] rounded-3xl space-y-5 break-inside-avoid-column mb-[22px]"
                                        >
                                            <div
                                                class="flex gap-3 items-center"
                                            >
                                                <img
                                                    v-if="review.user_avatar"
                                                    :src="review.user_avatar"
                                                    alt="avatar"
                                                    class="rounded-full w-12 h-12 aspect-square"
                                                    loading="lazy"
                                                    width="48"
                                                    height="48"
                                                />
                                                <div
                                                    class="flex flex-col gap-0.5"
                                                >
                                                    <span
                                                        class="text-base text-base-100 font-semibold leading-7"
                                                        v-if="review.username"
                                                        >{{
                                                            review.username
                                                        }}</span
                                                    >
                                                    <div
                                                        class="relative"
                                                        v-if="review.rating"
                                                    >
                                                        <component
                                                            :is="
                                                                platformReview[0] ===
                                                                'Google'
                                                                    ? GoogleRating
                                                                    : platformReview[0] ===
                                                                        'Tripadvisor'
                                                                      ? TripadvisorRating
                                                                      : TrustpilotRating
                                                            "
                                                            :rating="
                                                                parseFloat(
                                                                    review.rating,
                                                                )
                                                            "
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="space-y-2"
                                                v-if="
                                                    review.title ||
                                                    review.description
                                                "
                                            >
                                                <h3
                                                    class="text-base font-semibold leading-7"
                                                    v-if="review.title"
                                                >
                                                    {{ review.title }}
                                                </h3>
                                                <p
                                                    class="font-normal"
                                                    v-if="review.description"
                                                >
                                                    {{ review.description }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            <!-- Indicators -->
                            <div
                                v-if="slides.length > 1"
                                class="sm:hidden flex justify-center items-center flex-wrap"
                            >
                                <template
                                    v-for="(slide, index) in slides"
                                    :key="index"
                                >
                                    <button
                                        class="mx-[3px] box-content rounded-full h-3 w-3 flex-initial cursor-pointer transition-colors shadow-2"
                                        @click="currentSlideIndex = index + 1"
                                        :class="[
                                            currentSlideIndex === index + 1
                                                ? 'bg-[rgba(var(--primary-color-100),1)]'
                                                : 'bg-[rgba(var(--primary-color-100),0.4)]',
                                        ]"
                                        :aria-label="'slide ' + (index + 1)"
                                    ></button>
                                </template>
                            </div>
                        </TabPanel>
                    </TabPanels>
                </TabGroup>
            </div>
            <div class="mt-8 sm:mt-14 text-center max-w-[326px] w-full mx-auto">
                <a
                    v-if="
                        props.layout_settings &&
                        props.layout_settings[4] &&
                        props.layout_settings[4].value
                    "
                    class="inline-block text-tc_sm group relative w-full overflow-hidden rounded font-medium transition-all py-3.5 px-6 section-btn"
                    :class="
                        props.style_settings &&
                        props.style_settings[0] &&
                        props.style_settings[0].value &&
                        props.style_settings[0].value == 'filled'
                            ? 'border-2 hover:text-[rgb(var(--primary-color-100))] bg-[rgb(var(--primary-color-100))] hover:bg-transparent text-white border-[rgb(var(--primary-color-100))]'
                            : 'border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))] hover:text-white hover:border-[rgb(var(--primary-color-100))]'
                    "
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
                            : 'javascript:void(0);'
                    "
                    >{{ props.layout_settings[5].value }}</a
                >
            </div>
        </div>
    </div>
</template>
