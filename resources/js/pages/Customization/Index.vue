<script setup lang="ts">
import { ref, watch, onBeforeMount, computed } from "vue";
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import { getCustomizationData, saveGalleryLayout } from "@/services/trip";
import Layout from "@/layouts/Layout.vue";
import { createToaster } from "@/toast";
import Subdued from "@/components/Subdued.vue";
import ArticleLoader from "@/components/ArticleLoader.vue";

const loader = ref(true);
const toast = createToaster();
const tripBannerSelected = ref("trip-gallery-default");

const bannerCustomizationLists = [
    {
        id: "trip_banner_default",
        title: "Tour Banner Default",
        value: "trip-gallery-default",
        name: "trip_banner",
        image: "/images/customization/banner_default.svg",
    },
    {
        id: "trip_banner_one",
        title: "Tour Banner Two",
        value: "trip-gallery-one",
        name: "trip_banner",
        image: "/images/customization/banner_1.svg",
    },
    {
        id: "trip_banner_two",
        title: "Tour Banner Three",
        value: "trip-gallery-two",
        name: "trip_banner",
        image: "/images/customization/banner_2.svg",
    },
    {
        id: "trip_banner_three",
        title: "Tour Banner Four",
        value: "trip-gallery-three",
        name: "trip_banner",
        image: "/images/customization/banner_3.svg",
    },
    {
        id: "trip_banner_four",
        title: "Tour Banner Five",
        value: "trip-gallery-four",
        name: "trip_banner",
        image: "/images/customization/banner_4.svg",
    },
    {
        id: "trip_banner_five",
        title: "Tour Banner Six",
        value: "trip-gallery-five",
        name: "trip_banner",
        image: "/images/customization/banner_5.svg",
    },
    {
        id: "trip_banner_six",
        title: "Tour Banner Seven",
        value: "trip-gallery-six",
        name: "trip_banner",
        image: "/images/customization/banner_6.svg",
    },
];

computed(() => {
    return bannerCustomizationLists.find(
        (option) => option.value === tripBannerSelected.value,
    );
});

async function getBannerData() {
    try {
        const response = await getCustomizationData();
        if (response) {
            loader.value = true;
            tripBannerSelected.value = response.data.data.tripGalleryLayout;
        }
    } catch (error) {
        console.log(error);
    }
    finally {
        loader.value = false;
    }
}
async function saveBannerSelection() {
    try {
        await saveGalleryLayout({
            tripGalleryLayout: tripBannerSelected.value,
        });
        toast.success("Saved successfully! Changes may take some time to appear.");
    } catch (error) {
        console.error("Error saving banner selection:", error);
    }
}

// Watch for changes in the selected banner and save to the API
watch(tripBannerSelected, async (newValue, oldValue) => {
    if (newValue !== oldValue) {
        await saveBannerSelection();
    }
});

onBeforeMount(async () => {
    await getBannerData();
});
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="py-8">
                    <div class="max-w-[1200px] pl-8 pr-16 laptop-md:pr-[92px] mx-auto">
                        <h1 class="text-3xl text-base-90">Customization</h1>
                        <Subdued>
                            Select from one of 7 banner layouts for your tour pages. The layout you choose will apply to all tour pages.
                        </Subdued>
                    </div>
                    <div class="border-t border-base-30 my-6"></div>

                    <div class="max-w-[1200px] mx-auto pl-8 pr-16 laptop-md:pr-[92px]">
                        <h2 class="text-xl text-base-90 mb-3">Tour Banner</h2>
                        <ArticleLoader v-if="loader" />
                        <div class="grid grid-cols-4 gap-5">
                            <template
                                v-for="(
                                    bannerCustomizationList, index
                                ) in bannerCustomizationLists"
                                :key="index"
                            >
                                <fieldset
                                    class="rounded-lg flex items-center gap-5"
                                >
                                    <span class="">
                                        <input
                                            :id="bannerCustomizationList.id"
                                            :name="bannerCustomizationList.name"
                                            class="hidden peer"
                                            type="radio"
                                            v-model="tripBannerSelected"
                                            :value="
                                                bannerCustomizationList.value
                                            "
                                        />
                                        <label
                                            :for="bannerCustomizationList.id"
                                            class="gap-2 border relative group border-primary-20 inline-block rounded-lg cursor-pointer text-sm font-medium peer-checked:font-semibold peer-checked:border-primary-100 peer-checked:shadow-17 hover:shadow-17 peer-hover:border-primary-100 hover:bg-white transition-all duration-300 w-full text-center ease-in-out peer-checked:[box-shadow:0px_0px_0px_4px_#dceafc,0px_1px_2px_0px_rgba(42,_133,_255,_0.05);] peer-hover:[box-shadow:0px_0px_0px_4px_#dceafc,0px_1px_2px_0px_rgba(42,_133,_255,_0.05);]"
                                        >
                                            <img
                                                class="rounded-lg"
                                                :src="
                                                    bannerCustomizationList.image
                                                "
                                                :alt="
                                                    bannerCustomizationList.id
                                                "
                                            />
                                            <div
                                                class="absolute  origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:auto group-hover:scale-100 group-hover:translate-y-0   property left-0 bottom-0 z-10 w-full rounded-2xl drop-shadow-1 ring-1 ring-base-20 ring-opacity-5 focus:outline-none custom-transition"
                                                :class="tripBannerSelected === bannerCustomizationList.value ? 'visible opacity-100 scale-100 translate-y-0' : 'scale-[0.97] translate-y-1 invisible opacity-0'"
                                            >
                                                <div
                                                    class="flex items-center justify-between rounded-b-lg py-2 px-4 relative backdrop-blur bg-white/80"
                                                >
                                                    <div
                                                        class="text-center text-sm font-semibold"
                                                    >
                                                        {{
                                                            bannerCustomizationList.title
                                                        }}
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    </span>
                                </fieldset>
                            </template>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
