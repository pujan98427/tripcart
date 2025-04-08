<script lang="ts" setup>
import { ref, reactive, onMounted } from "vue";
import { TabGroup, TabList, Tab, TabPanels, TabPanel } from "@headlessui/vue";
import { fetchPlatformReviews } from "@/services/review";
import TrustpilotSvg from "@/svgs/TrustpilotSvg.vue";
import TripadvisorSvg from "@/svgs/TripadvisorSvg.vue";
import GoogleSvg from "@/svgs/GoogleSvg.vue";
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
    buttonType: string;
}

interface Reviews {
    data: any[];
    meta: {
        total: number;
        average_rating: number;
    };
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
});

const platformReviews = reactive({
    Google: {
        data: [],
        meta: {
            total: 0,
            average_rating: 0,
        },
    },
    TripAdvisor: {
        data: [],
        meta: {
            total: 0,
            average_rating: 0,
        },
    },
    Trustpilot: {
        data: [],
        meta: {
            total: 0,
            average_rating: 0,
        },
    },
});

const loading = ref(true);
const emptyMessage = ref({
    title: "No review available",
});

const filters = ref({
    search_rating: null,
    search_type: null,
    search_review: null,
    sort_by: null,
    sort_order: null,
    page: 1,
    perPage: props.layout_settings[3].value,
});

const fetchReviews = async () => {
    try {
        const platforms = ["Google", "TripAdvisor", "Trustpilot"];

        for (const platform of platforms) {
            filters.value.search_type = platform;
            const response = await fetchPlatformReviews(filters.value);

            if (response.status) {
                Object.assign(platformReviews[platform], response.data);
            }
        }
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

function changeTab(index) {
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
        {{ props.style_settings[1] ? props.style_settings[1].value : "" }}
    </component>
    <div class="m-[var(--section-spacing)] relative customer-reviews-section">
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
        <div class="container-1320 mx-auto mt-8 sm:mt-14">
            <TabGroup @change="changeTab">
                <div class="overflow-hidden">
                    <TabList
                        class="flex gap-3 space-x-1 rounded-[60px] bg-base-100 bg-opacity-[0.02] border border-base-30 p-1 max-w-[874px] mx-auto snap-x snap-mandatory flex-nowrap overflow-auto small-scroll small-v-scroll"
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
                                            ? GoogleSvg
                                            : platformReview === 'TripAdvisor'
                                              ? TripadvisorSvg
                                              : TrustpilotSvg
                                    "
                                />
                                <span class="font-semibold leading-5">{{
                                    platformReview
                                }}</span>
                                <span
                                    class="rounded-2xl bg-[#FAFAFA] px-2 border border-base-30"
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
                        :class="[
                            'relative w-full overflow-hidden',
                            'ring-white/60 ring-offset-2 ring-offset-blue-400 focus:outline-none focus:ring-2',
                        ]"
                    >
                        <!-- Previous button -->
                        <button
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
                            type="button"
                            class="sm:hidden h-[calc(100%-32px)] absolute outline-none btn-next -right-0 top-0 z-[1] flex w-8 text-[rgb(var(--primary-color-100))] !bg-transparent items-center justify-center border-0 bg-none p-0 text-center"
                            aria-label="next slide"
                            @click="next()"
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
                            class="relative w-full sm:columns-2 gap-[22px] lg:columns-3"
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
                                        class="p-8 sm:p-6 bg-white border border-base-30 rounded-3xl space-y-5 break-inside-avoid-column mb-[22px]"
                                    >
                                        <div class="flex gap-3 items-center">
                                            <img
                                                v-if="review.user_avatar"
                                                :src="review.user_avatar"
                                                alt="avatar"
                                                class="rounded-full w-12 h-12 aspect-square"
                                                loading="lazy"
                                                width="48"
                                                height="48"
                                            />
                                            <div class="flex flex-col gap-0.5">
                                                <span
                                                    class="text-base text-base-100 font-semibold leading-7"
                                                    v-if="review.username"
                                                    >{{ review.username }}</span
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
                                                                    'TripAdvisor'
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
</template>
