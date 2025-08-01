<script lang="ts" setup>
import { ref, reactive, onMounted, watch, computed } from "vue";
import { TabGroup, TabList, Tab, TabPanels, TabPanel } from "@headlessui/vue";
import { fetchPlatformReviews } from "@/services/review";
import TrustpilotColorSvg from "@/svgs/TrustpilotColorSvg.vue";
import TripadvisorColorSvg from "@/svgs/TripadvisorColorSvg.vue";
import GoogleColorSvg from "@/svgs/GoogleColorSvg.vue";
import TripadvisorRating from "@/pages/Reviews/components/TripadvisorRating.vue";
import TrustpilotRating from "@/pages/Reviews/components/TrustpilotRating.vue";
import GoogleRating from "@/pages/Reviews/components/GoogleRating.vue";
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";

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
    textColor: string;
    paddingTop: string;
    paddingRight: string;
    paddingLeft: string;
    paddingBottom: string;
    marginTop: string;
    marginBottom: string;
    animation: string;
    animationSpeed: string;
    animationDelay: string;
    cardAnimation: string;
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

// Helper function to safely get values from props
const getPropValue = (
    type: "layout" | "style",
    index: number,
    option?: string,
) => {
    const settings =
        type === "layout" ? props.layout_settings : props.style_settings;
    if (!settings || !settings[index]) return null;

    if (option && settings[index].options) {
        return settings[index].options[option]?.value;
    }
    return settings[index].value;
};

const styles = reactive<Style>({
    reviewsPerRow: getPropValue("layout", 4) || 3,
    buttonType: getPropValue("style", 0) || "filled",
    sectionBackgroundColor: getPropValue("style", 1) || "#ffffff",
    textColor: getPropValue("style", 2) || "#111322",
    paddingTop: (getPropValue("style", 3, "top") || 24) + "px",
    paddingRight: (getPropValue("style", 3, "right") || 24) + "px",
    paddingLeft: (getPropValue("style", 3, "left") || 24) + "px",
    paddingBottom: (getPropValue("style", 3, "bottom") || 24) + "px",
    marginTop: (getPropValue("style", 4, "top") || 24) + "px",
    marginBottom: (getPropValue("style", 4, "bottom") || 24) + "px",
    animation: getPropValue("style", 5) || "none",
    animationSpeed: getPropValue("style", 6) || "slow",
    animationDelay: getPropValue("style", 7) || 0,
    cardAnimation: getPropValue("style", 8) || "none",
});

const layouts = reactive<Layout>({
    noOfReviews: getPropValue("layout", 3) || 6,
    reviewsPlatform: getPropValue("layout", 2) || [],
});

watch(
    props,
    () => {
        for (const key in platformReviews) {
            delete platformReviews[key];
        }
        layouts.noOfReviews = getPropValue("layout", 3) || 6;
        layouts.reviewsPlatform = getPropValue("layout", 2) || [];
        styles.reviewsPerRow = getPropValue("layout", 4) || 3;
        styles.sectionBackgroundColor = getPropValue("style", 1) || "#ffffff";
        styles.textColor = getPropValue("style", 2) || "#111322";
        styles.buttonType = getPropValue("style", 0) || "filled";
        styles.paddingTop = (getPropValue("style", 3, "top") || 24) + "px";
        styles.paddingRight = (getPropValue("style", 3, "right") || 24) + "px";
        styles.paddingLeft = (getPropValue("style", 3, "left") || 24) + "px";
        styles.paddingBottom =
            (getPropValue("style", 3, "bottom") || 24) + "px";
        styles.marginTop = (getPropValue("style", 4, "top") || 24) + "px";
        styles.marginBottom = (getPropValue("style", 4, "bottom") || 24) + "px";
        styles.animation = getPropValue("style", 5) || "none";
        styles.animationSpeed = getPropValue("style", 6) || "slow";
        styles.animationDelay = getPropValue("style", 7) || 0;
        styles.cardAnimation = getPropValue("style", 8) || "none";
        filters.value.perPage = layouts.noOfReviews;
        fetchReviews();
    },
    { deep: true },
);

const buttonType = computed(() =>
    getPropValue("style", 0) === "filled"
        ? "border-2 hover:text-[rgb(var(--primary-color-100))] bg-[rgb(var(--primary-color-100))] hover:bg-transparent text-white border-[rgb(var(--primary-color-100))]"
        : "border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))] hover:text-white hover:border-[rgb(var(--primary-color-100))]",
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
    sort_by: 'review_time',
    sort_order: 'desc',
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
        #userBlockLayout-{{ index }}{ --sectionBackgroundColor:{{
            styles.sectionBackgroundColor
        }}; --reviewsPerRow:{{ styles.reviewsPerRow }}; --paddingTop:{{
            styles.paddingTop
        }}; --paddingRight:{{ styles.paddingRight }}; --paddingBottom:{{
            styles.paddingBottom
        }}; --paddingLeft:{{ styles.paddingLeft }}; --marginTop:{{
            styles.marginTop
        }}; --marginBottom:{{ styles.marginBottom }}; --textColor:{{
            styles.textColor
        }}; }
        {{ getPropValue("style", 9) }}
    </component>
    <div
        class="m-[var(--section-spacing)] md:mt-[var(--marginTop)] md:mb-[var(--marginBottom)] relative customer-reviews-section customer-reviews-default"
    >
        <div
            class="bg-[var(--sectionBackgroundColor)] py-6 md:pt-[var(--paddingTop)] md:pb-[var(--paddingBottom)] md:pr-[var(--paddingRight)] md:pl-[var(--paddingLeft)] relative"
        >
            <div class="container-1320 mx-auto">
                <h2
                    class="text-center text-tc_5xl section-title max-w-[870px] mx-auto"
                    :class="[
                        styles.animation !== 'none'
                            ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}`
                            : '',
                    ]"
                    :style="[
                        { color: styles.textColor },
                        styles.animation !== 'none'
                            ? {
                                  '--animation-delay': `${parseFloat(styles.animationDelay) * 0}ms`,
                              }
                            : {},
                    ]"
                    v-if="getPropValue('layout', 0)"
                >
                    {{ getPropValue("layout", 0) }}
                </h2>
                <p
                    class="mt-2 sm:mt-4 text-center lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto"
                    :class="[
                        styles.animation !== 'none'
                            ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}`
                            : '',
                    ]"
                    :style="[
                        { color: styles.textColor },
                        styles.animation !== 'none'
                            ? {
                                  '--animation-delay': `${parseFloat(styles.animationDelay) * 1}ms`,
                              }
                            : {},
                    ]"
                    v-if="getPropValue('layout', 1)"
                >
                    {{ getPropValue("layout", 1) }}
                </p>
            </div>
            <div
                class="container-1320 mx-auto mt-8 sm:mt-14"
                v-if="layouts.reviewsPlatform.length !== 0"
            >
                <TabGroup @change="changeTab">
                    <div
                        class="overflow-hidden"
                        :class="[
                            styles.animation !== 'none'
                                ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}`
                                : '',
                        ]"
                        :style="[
                            styles.animation !== 'none'
                                ? {
                                      '--animation-delay': `${parseFloat(styles.animationDelay) * 2}ms`,
                                  }
                                : {},
                        ]"
                        v-if="layouts.reviewsPlatform.length > 1"
                    >
                        <TabList
                            class="review-tabs flex gap-3 space-x-1 rounded-[60px] bg-[#FAFAFB] border border-[rgb(var(--base-color-30))] p-1 max-w-[874px] mx-auto snap-x snap-mandatory flex-nowrap overflow-auto small-scroll small-v-scroll"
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
                            :class="['relative w-full overflow-hidden', 'tabpanel-' + platformReview[0]]"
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
                                            styles.cardAnimation !== 'none'
                                                ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}`
                                                : '',
                                        ]"
                                        :style="[
                                            styles.cardAnimation !== 'none'
                                                ? {
                                                      '--animation-delay': `${parseFloat(styles.animationDelay) * (index + 3)}ms`,
                                                  }
                                                : {},
                                        ]"
                                    >
                                        <div
                                            class="review-item p-8 sm:p-6 bg-white border border-[rgb(var(--base-color-30))] rounded-3xl space-y-5 break-inside-avoid-column mb-[22px]"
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
            <div
                class="mt-8 sm:mt-14 text-center max-w-[326px] w-full mx-auto"
                v-if="getPropValue('layout', 6) && getPropValue('layout', 5)"
            >
                <a
                    class="inline-block text-tc_sm group relative w-full overflow-hidden rounded font-medium transition-all py-3.5 px-6 section-btn"
                    :class="[buttonType, styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '']"
                    :style="styles.animation !== 'none' ? {
                    '--animation-delay': `${parseFloat(styles.animationDelay)}ms`
                    } : {}"
                    >{{ getPropValue("layout", 5) }}</a
                >
            </div>
        </div>
    </div>
</template>
