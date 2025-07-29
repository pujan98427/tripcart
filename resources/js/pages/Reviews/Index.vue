<script setup lang="ts">
import { ref } from "vue";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Subdued from "@/components/Subdued.vue";
import ReviewSetting from "./ReviewSetting.vue";
import Show from "./Show.vue";
import Button from "@/components/Button.vue";
import FileSvg from "@/svgs/FileSvg.vue";
import AlertBox from "@/components/AlertBox.vue";

const currentActiveReview = ref({
    label: "All Reviews",
    key: "all-reviews",
});

const showRef = ref();
const syncLoading = ref(false);
const navigation = ref([
    { label: "All Reviews", key: "all-reviews" },
    { label: "Settings", key: "settings" },
]);
const syncReviews = async () => {
    try {
        syncLoading.value = true;
        await showRef.value?.syncReviews();
    } finally {
        syncLoading.value = false;
    }
};


</script>
<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main
            class="pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section class="max-w-[1139px] p-8 pr-16 laptop-md:pr-[80px] bg-white mx-auto">
                <div class="flex justify-between items-center">
                    <div class="">
                        <h2 class="text-3xl text-base-90">Reviews</h2>
                        <Subdued>
                            Configure and manage reviews from different
                            platforms.
                        </Subdued>
                    </div>
                    <div class="flex items-center gap-4">
                        <a
                            href="https://docs.tripcart.com/article/reviews/"
                            rel="noopener noreferrer nofollow"
                            target="_blank"
                            class="font-medium inline-flex items-center gap-3 text-sm hover:opacity-75"
                        >
                            <span class="text-base-50">
                                <FileSvg />
                            </span>
                            Documentation
                        </a>
                        <Button
                            v-if="currentActiveReview.key == 'all-reviews'"
                            :disabled="syncLoading"
                            @click="syncReviews"
                        class="inline-flex items-center gap-2"
                    >
                    <span >
                        <svg :class="{ 'animate-spin': syncLoading }"
                            class="w-4 h-4"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                            />
                        </svg>

                    </span>
                        Sync Reviews
                        </Button>
                    </div>
                </div>
                <AlertBox class="my-6" v-if="syncLoading">
                    Hang tight! We're importing your first 20 reviews from each platform. The rest will sync automatically in the background every couple of minutes.
                </AlertBox>
                <div class="border-b border-base-20 my-6">
                    <nav aria-label="Tabs" class="-mb-px flex space-x-5">
                        <button
                            v-for="(item, index) in navigation"
                            :key="`tab-${index}`"
                            @click.prevent="currentActiveReview = item"
                            :class="[
                                currentActiveReview.key == item.key
                                    ? 'border-primary-100 text-primary-100'
                                    : ' border-transparent hover:border-primary-100 hover:text-primary-100 text-base-50',
                                'inline-flex items-center border-b  px-1 py-3 text-sm font-semibold',
                            ]"
                        >
                            {{ item.label }}
                        </button>
                    </nav>
                </div>
                <div class="" v-if="currentActiveReview.key == 'all-reviews'">
                    <Show ref="showRef" />
                </div>
                <div class="" v-if="currentActiveReview.key == 'settings'">
                    <ReviewSetting />
                </div>
            </section>
        </main>
    </Layout>
</template>
