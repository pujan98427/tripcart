<script setup lang="ts">
import ButtonOutline from "@/components/ButtonOutline.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import TripModal from "./TripModal.vue";
import { ref } from "vue";
import SelectedReviewList from "./SelectedReviewList.vue";
const showAddReviewModal = ref(false);
const showSelectedReviews = ref(false);
</script>
<template>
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

        <div class="space-y-5">
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[280px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                    >
                        Display Reviews
                    </label>
                </div>
                <div class="flex-1">
                    <SwitchToggle v-model="showSelectedReviews" />
                </div>
            </div>
            <SelectedReviewList v-if="showSelectedReviews" />
        </div>
        <TripModal
            :show="showAddReviewModal"
            @close="showAddReviewModal = false"
        />
    </div>
</template>
