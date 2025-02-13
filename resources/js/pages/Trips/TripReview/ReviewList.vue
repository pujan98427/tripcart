<script setup lang="ts">
import Pagination from "@/components/Pagination.vue";
import Button from "@/components/Button.vue";
import ReviewSingle from "./ReviewSingle.vue";

interface Testimonial {
    title: string;
    description: string[];
    image: string;
    name: string;
    date: string;
    platform: "tripadvisor" | "google" | "trustpilot";
    selectedTours: string[];
}

const props = defineProps<{
    testimonials: Testimonial[];
}>();

</script>
<template>
    <div class="mt-8 max-h-[460px] overflow-y-auto small-scroll">
        <div class="space-y-3 gap-6">
            <div
                v-for="(testimonial, index) in testimonials"
                :key="testimonial.name"
                class="sm:inline-block sm:w-full"
            >
                <ReviewSingle :testimonial="testimonial" :selectable="true" :deletable="false" />
            </div>
        </div>
    </div>
    <div class="relative">
        <div class="before:absolute before:top-[-64px] before:left-0 before:right-0 before:h-[64px] before:bg-[linear-gradient(180deg,rgba(255,255,255,0)_14.06%,#FFFFFF_100%)]"></div>
        <Pagination class="!px-0 " :meta="{}" :links="{}" />
    </div>
    <div class="border-t border-base-20 pt-4">
        <Button>Add Reviews</Button>
    </div>
</template>
