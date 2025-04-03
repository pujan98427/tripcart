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
            average_rating: 0
        }
    },
    TripAdvisor: {
        data: [],
        meta: {
            total: 0,
            average_rating: 0
        }
    },
    Trustpilot: {
        data: [],
        meta: {
            total: 0,
            average_rating: 0
        }
    }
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
console.log(platformReviews, "platformReviews");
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
                class="mt-2 md:mt-4 text-center lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto"
                v-if="
                    props.layout_settings &&
                    props.layout_settings[1] &&
                    props.layout_settings[1].value
                "
            >
                {{ props.layout_settings[1].value }}
            </p>
        </div>
        <div class="container-1320 mx-auto">
            <TabGroup>
                <TabList class="flex space-x-1 rounded-[60px] bg-base-100 bg-opacity-[0.02] border border-base-100 border-opacity-10 p-1 max-w-[874px] mx-auto">
                    <Tab
                        v-for="platformReview in Object.keys(platformReviews)"
                        as="template"
                        :key="platformReview"
                        v-slot="{ selected }"
                    >
                        <button
                            :class="[
                                'w-full rounded-[60px] py-2 text-sm flex items-center justify-center gap-2',
                                'focus:outline-none focus:bg-white',
                                selected
                                    ? 'bg-white shadow-1 text-base-100'
                                    : 'text-base-100 text-opacity-50 hover:bg-white hover:shadow-1 hover:text-base-100',
                            ]"
                        >
                            <component :is="platformReview === 'Google' ? GoogleSvg : platformReview === 'TripAdvisor' ? TripadvisorSvg : TrustpilotSvg" />
                            <span class="font-semibold leading-5">{{ platformReview }}</span>
                            <span class="rounded-2xl bg-[#FAFAFA] px-2 border border-base-100 border-opacity-10">
                                {{ platformReviews[platformReview].meta.average_rating }}
                            </span>
                        </button>
                    </Tab>
                </TabList>
                <TabPanels class="mt-2">
                    <TabPanel
                        v-for="(platformReview, idx) in Object.entries(platformReviews)"
                        :key="idx"
                        :class="[
                            'rounded-xl bg-white p-3',
                            'ring-white/60 ring-offset-2 ring-offset-blue-400 focus:outline-none focus:ring-2',
                        ]"
                    >
                        <div
                            v-for="review in platformReview[1].data"
                            :key="review.id"
                            class="relative rounded-md p-3 hover:bg-gray-100"
                        >
                            <div class="flex">
                                <div class="relative ">
                                    <component :is="platformReview[0] === 'Google' ? GoogleRating : platformReview[0] === 'TripAdvisor' ? TripadvisorRating : TrustpilotRating" :rating="parseFloat(review.rating)" />
                                </div>
                            </div>
                            <h3 class="text-sm font-medium leading-5">
                                {{ review.username }}
                            </h3>

                            <p>
                                {{ review.description }}
                            </p>
                        </div>
                    </TabPanel>
                </TabPanels>
            </TabGroup>
        </div>
    </div>
</template>
