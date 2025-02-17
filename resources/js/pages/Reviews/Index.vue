<script setup lang="ts">
import { ref } from "vue";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Subdued from "@/components/Subdued.vue";
import ReviewSetting from "./ReviewSetting.vue";
import Show from "./Show.vue";
const currentActiveReview = ref({
    label: "All Reviews",
    key: "all-reviews",
});

const navigation = ref([
    { label: "All Reviews", key: "all-reviews" },
    { label: "Settings", key: "settings" },
]);
</script>
<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main
            class="pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section class="max-w-[1139px] p-8 bg-white mx-auto">
                <h2 class="text-3xl text-base-90">Reviews</h2>
                <Subdued>
                    Configure review information on the trip detail page,
                    allowing customers to view reviews from various platforms.
                </Subdued>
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
                    <Show />
                </div>
                <div class="" v-if="currentActiveReview.key == 'settings'">
                    <ReviewSetting />
                </div>
            </section>
        </main>
    </Layout>
</template>
