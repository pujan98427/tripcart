<script setup lang="ts">
import { onMounted, ref } from "vue";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Subdued from "@/components/Subdued.vue";
import { getSocialSharing, updateSocialSharing } from "@/services/social-share";
import type { SocialPlatform } from "@/services/social-share/types";
import { createToaster } from "@/toast";
import Button from "@/components/Button.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import draggable from "vuedraggable";
import DragSvg from "@/svgs/DragSvg.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";

const toast = createToaster();
const loading = ref(false);
const socialPlatforms = ref<SocialPlatform[]>([]);
const drag = ref(false);

onMounted(async () => {
    try {
        loading.value = true;
        const response = await getSocialSharing();
        socialPlatforms.value = response.data;
    } catch (error) {
        toast.error("Failed to load social sharing settings");
        console.error(error);
    } finally {
        loading.value = false;
    }
});

const submitForm = async () => {
    try {
        loading.value = true;
        const response = await updateSocialSharing(socialPlatforms.value);
        socialPlatforms.value = response.data.data;
        toast.success("Social sharing settings updated successfully");
    } catch (error) {
        toast.error("Failed to update social sharing settings");
        console.error(error);
    } finally {
        loading.value = false;
    }
};

const arrangeItemServices = () => {
    console.log('Items reordered');
};
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main class="bg-white min-h-full">
            <section class="pl-[282px] pb-8">
                <div
                    class="max-w-[1139px] px-8 my-4 mx-auto flex items-center text-base-90 font-medium"
                >
                    <router-link
                        :to="{ name: 'features' }"
                        class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                    >
                        <ArrowLeftSvg />
                    </router-link>
                    Back
                </div>
                <div class="border-t border-base-30 mt-4"></div>
                <div class="max-w-[1139px] pt-8 px-8 bg-white mx-auto">
                    <h2 class="text-3xl text-base-90">Social Sharing</h2>
                    <Subdued>
                        This features add social sharing on your tours and
                        articles.
                    </Subdued>
                    <div class="border-t border-base-30 my-6"></div>
                </div>
                <div class="max-w-[1139px] mx-auto px-8">
                    <form class="space-y-6" @submit.prevent="submitForm">
                        <div
                            class="text-left mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                        >
                            <table class="w-full rounded-lg">
                                <thead class="w-full">
                                    <tr class="rounded-t-2xl bg-base-10">
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-left text-base-70 font-medium text-[14px]"
                                        >
                                            <span
                                                class="align-middle inline-flex items-center gap-1 cursor-pointer"
                                                >Title
                                              
                                            </span>
                                        </th>

                                        <th
                                            class="px-6 py-3 border-b border-base-20 w-24 text-base-70 font-medium text-[14px] text-right"
                                        >
                                            Action
                                        </th>
                                    </tr>
                                </thead>
                                <draggable
                                    tag="tbody"
                                    v-model="socialPlatforms"
                                    class="w-full"
                                    group="userBlockLayouts"
                                    item-key="id"
                                    @update="arrangeItemServices"
                                    @end="drag = false"
                                    @start="drag = true"
                                    handle=".handle"
                                >
                                    <template #item="{ element: platform }">
                                        <transition-group
                                            tag="tr"
                                            class="odd:bg-base-150 relative rounded-2xl border-b border-base-20 last:border-b-0"
                                            name="slide-up"
                                            appear
                                        >
                                            <td
                                                class="px-6 py-4 font-medium text-sm text-base-100 text-left align-middle xl:w-[50%] whitespace-nowrap"
                                            >
                                                <span
                                                    class="text-base-50 handle hover:text-primary-100 absolute left-0 top-2/4 -translate-x-2/4 -translate-y-2/4 bg-white cursor-pointer"
                                                >
                                                    <DragSvg />
                                                </span>
                                                <p>{{ platform.name }}</p>
                                            </td>

                                            <td
                                                class="px-6 py-4 whitespace-nowrap text-right"
                                            >
                                                <SwitchToggle 
                                                    v-model="platform.enabled"
                                                    @update:modelValue="(value) => platform.enabled = value"
                                                />
                                            </td>
                                        </transition-group>
                                    </template>
                                </draggable>
                            </table>
                        </div>

                        <!-- Submit Button -->
                        <div>
                            <Button type="submit" :disabled="loading">
                                {{ loading ? "Saving..." : "Save" }}
                            </Button>
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </Layout>
</template>
