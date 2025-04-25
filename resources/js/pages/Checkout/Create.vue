<script setup lang="ts">
import Header from "@/components/Header.vue";
import Subdued from "@/components/Subdued.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Layout from "@/layouts/Layout.vue";

import { ref } from "vue";
import FormBuilder from "./component/FormBuilder.vue";

const travellerCategories = [
    { label: "Lead Traveller", current: "lead_traveller" },
    { label: "Additional Traveller", current: "additional_traveller" },
];

const travellerCategory = ref(travellerCategories[0]);

const toggleHandler = (selectedCategory) => {
    if (selectedCategory && selectedCategory.current) {
        travellerCategory.value = selectedCategory;
    }
};
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main class="pl-[271px]">
            <section class="max-w-[1139px] p-8 bg-white mx-auto">
                <h2 class="text-3xl text-base-90">Build Your Checkout Form</h2>
                <Subdued>
                    Manage tour guides, update profiles, track availability—all in one place.
                </Subdued>
                <div class="mt-6">
                    <div class="border-b border-base-30 mb-6">
                        <nav aria-label="Tabs" class="-mb-px flex space-x-5">
                            <button
                                v-for="(item, index) in travellerCategories"
                                :key="`traveler-${index}`"
                                :class="[
                                    travellerCategory.current === item.current
                                        ? 'border-primary-100 text-primary-100'
                                        : 'border-base-30 hover:border-primary-100 hover:text-primary-100 text-base-50',
                                    'inline-flex items-center border-b text-sm px-3 pb-3 font-medium',
                                ]"
                                @click.prevent="toggleHandler(item)"
                            >
                                {{ item.label }}
                            </button>
                        </nav>
                    </div>
                    <div>
                        <div v-if="travellerCategory" class="relative">
                            <FormBuilder :traveller-category="travellerCategory" />
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
