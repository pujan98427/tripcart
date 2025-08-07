<script setup lang="ts">
import ButtonOutline from "@/components/ButtonOutline.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import TripModal from "./TripModal.vue";
import { onMounted, onUnmounted, ref } from "vue";
import TableLoader from "@/components/TableLoader.vue";
import SelectedReviewList from "./SelectedReviewList.vue";
const showAddReviewModal = ref(false);
import { storeToRefs } from "pinia";
import { useTripStore } from "@/store/useTripStore";
import { createToaster } from "@/toast";
import { useEventBus } from "@/eventBus";
import { getTripReviews, storeTripReviews, deleteTripReview } from "@/services/trip";
import moment from "moment";
import { withDataLoading, safeTripSave } from "@/utils/tripDataLoader";
import TripLoader from "@/components/TripLoader.vue";

const { emitEvent, onEvent, offEvent } = useEventBus();

const tripStore = useTripStore();
const toast = createToaster();
const loading = ref(true);
const { generalTrip, tripCheckerStack, reviews } = storeToRefs(tripStore);
const tripSlug = tripStore.getGeneralTripSlug;
const selectedReviews = ref([]);

onMounted(async () => {
    await fetchReviews();
    onEvent('tripChangeEventHandler', async (data) => {
        if(data.component== 'TripReviewSetting'){
            await safeTripSave(storeReviews, tripStore, "TripReviewSetting", data);
        }
      });
});

onUnmounted(async () => {
    offEvent("tripChangeEventHandler");
    if (!tripCheckerStack.value.is_back) {
        await safeTripSave(storeReviews, tripStore, "TripReviewSetting", {is_toster:false});
    }
});

async function fetchReviews(){
    try {
        await withDataLoading(async () => {
            const response = await getTripReviews(tripSlug);
            reviews.value = response.data.data;
            selectedReviews.value = response.data.data.selected_reviews;
            loading.value = false;
        }, tripStore);
    } catch (error) {
        toast.error("Error fetching reviews");
    }
}

async function storeReviews(payload:any){
    try {
        const objectKeys = Object.keys(payload);
        let is_updated = false;
        const form = new FormData();
        form.append("show_review", reviews.value.show_review ? "true" : "false");
        form.append("selected_reviews", reviews.value.selected_reviews);
        form.append("published_on", generalTrip.value.published_on?moment(generalTrip.value.published_on).format('YYYY-MM-DD'):'');
        form.append("is_published", tripCheckerStack.value.is_published ? "true" : "false");
        const response = await storeTripReviews(tripSlug, form);
        const showToast = objectKeys.includes('is_toster')?payload.is_toster:true;
        is_updated = objectKeys.includes('is_updated')?payload.is_updated:is_updated;
        if(showToast){
            toast.success("Saved");
            emitEvent('tripSavedEventHandler');
        }
    } catch (error) {
        console.log(error);
        toast.error("Error storing reviews");
    }
}

function catchStoreReview(reviewSelected:any){
    reviews.value.selected_reviews = reviewSelected;
    storeReviews({is_toster:false});
    loading.value = true;
    fetchReviews();
}

async function catchDeleteReview(id:string){
    try {
        const response = await deleteTripReview(tripSlug,id);
        if(response.status == 200){
            toast.success("Review deleted");
            tripStore.$resetLoading();
            loading.value = true;
            fetchReviews();
        }
    } catch (error) {
        toast.error("Error deleting review");
    }
}
</script>
<template>
    <!-- Trip Loader Component -->
    <TripLoader
        :data-loading="tripCheckerStack.data_loading"
        :draft-loading="tripCheckerStack.draft_loading"
        :save-loading="tripCheckerStack.save_loading"
        :show-overlay="true"
        :show-inline="true"
    />
    
    <div>
        <div
            class="flex items-start tablet-md:items-center justify-between gap-3 flex-col tablet-md:flex-row border-b border-base-30 pb-6 mb-6"
        >
            <div class="space-y-1">
                <h3 class="text-3xl font-semibold text-base-100 leading-9">
                    Reviews
                </h3>
                <p class="text-sm text-base-70 leading-7">
                    Configure review information on the trip detail page,
                    allowing customers to view reviews from various platforms.
                </p>
            </div>
            <div class="flex-shrink-0">
                <ButtonOutline
                    classes="py-[11px] gap-2 inline-flex px-6 whitespace-nowrap text-sm"
                    button-type="button"
                    @click="showAddReviewModal = true"
                >
                    <span class="inline-flex">
                        <AddSvg />
                    </span>
                    Add reviews
                </ButtonOutline>
            </div>
        </div>
        <div v-if="loading" class="flex justify-center items-center h-full">
            <TableLoader />
        </div>
        <div class="space-y-5" v-else>
            <div class="flex flex-col sm:flex-row  gap-4">
                <div class="sm:basis-[280px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                    >
                        Display Reviews
                    </label>
                </div>
                <div class="flex-1">
                    <SwitchToggle v-model="reviews.show_review" />
                </div>
            </div>
            <SelectedReviewList v-if="reviews.show_review" :reviews="reviews.reviews" @deleteReview="catchDeleteReview" />
        </div>
        <TripModal
            :show="showAddReviewModal"
            :selected-review="selectedReviews"
            @close="showAddReviewModal = false"
            @saveReview="catchStoreReview"
        />
    </div>
</template>
