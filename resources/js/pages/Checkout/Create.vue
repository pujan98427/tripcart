<script setup lang="ts">
import Header from "@/components/Header.vue";
import Subdued from "@/components/Subdued.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Layout from "@/layouts/Layout.vue";
import { onMounted, ref, watch } from "vue";
import FormBuilder from "./component/FormBuilder.vue";
import Button from "@/components/Button.vue";
import { useFormBuilderStore } from "@/store/formBuilder";
import YoutubeSvg from "@/svgs/YoutubeSvg.vue";
import FileSvg from "@/svgs/FileSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";

const store = useFormBuilderStore();
const travellerCategories = [
    { title: "Lead Traveler", slug: "lead_traveller" },
    { title: "Additional Traveler", slug: "additional_traveller" },
    { title: "Settings", slug: "settings" },
];

const travellerCategory = ref(travellerCategories[0]);
const isLoading = ref(false);
const toggleHandler = (selectedCategory: any) => {
    travellerCategory.value = selectedCategory;
};

onMounted(async () => {
    isLoading.value = true;
    await store.getForm();
    store.setSelectedCategory(travellerCategory.value);
    isLoading.value = false;
});

watch(travellerCategory, (newCategory) => {
    store.setSelectedCategory(newCategory);
});
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main class="pl-[271px]">
            <section class="max-w-[1139px] p-8 pr-16 laptop-md:pr-[80px] bg-white mx-auto">
                <div class="flex items-center justify-between">
                    <div class="">
                        <h2 class="text-3xl text-base-90">Checkout Form Editor</h2>
                        <Subdued>
                            Manage checkout form, update profiles, track availability—all in one place.
                        </Subdued>

                    </div>
                    <div
                        class="inline-flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-base-30 [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3"
                    >
                        <!-- <a
                            href="https://www.youtube.com/watch?v=Bl-J9G97B6U"
                            rel="noopener noreferrer nofollow"
                            target="_blank"
                            class="font-medium inline-flex items-center gap-3 text-sm hover:opacity-75"
                        >
                            <span class="text-alert-red">
                                <YoutubeSvg />
                            </span>
                            Video Tutorial
                        </a> -->
                        <a
                            href="https://docs.tripcart.com/article/checkout-form-editor/"
                            rel="noopener noreferrer nofollow"
                            target="_blank"
                            class="font-medium inline-flex items-center gap-3 text-sm hover:opacity-75"
                        >
                            <span class="text-base-50">
                                <FileSvg />
                            </span>
                            Documentation
                        </a>
                    </div>

                </div>
                <div class="mt-6">
                    <div class="border-b border-base-30 mb-6">
                        <nav aria-label="Tabs" class="-mb-px flex space-x-5">
                            <button
                                v-for="(item, index) in travellerCategories"
                                :key="`traveler-${index}`"
                                :class="[
                                    travellerCategory.slug == item.slug
                                        ? 'border-primary-100 text-primary-100'
                                        : 'border-base-30 hover:border-primary-100 hover:text-primary-100 text-base-50',
                                    'inline-flex items-center border-b text-sm px-3 pb-3 font-medium',
                                ]"
                                @click.prevent="toggleHandler(item)"
                            >
                                {{ item.title }}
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
