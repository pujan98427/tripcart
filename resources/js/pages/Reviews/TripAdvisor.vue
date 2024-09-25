<script lang="ts" setup>
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Layout from "@/layouts/Layout.vue";
import { onMounted, ref } from "vue";
import { createToaster } from "@/toast";
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import TableLoader from "@/components/TableLoader.vue";
import TrustPilot from "./TrustPilot.vue";
import ValidationError from "@/components/ValidationError.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import Google from "./Google.vue";


const toast = createToaster();
const loading = ref(true);

onMounted(() => {
    loading.value = false;
    
});
const currentIntegration = ref({
    label: "Tripadvisor",
    key: "tripadvisor",
});
const navigation = ref([
    { label: "Tripadvisor", key: "tripadvisor" },
    { label: "Google Reviews", key: "google" },
    { label: "Trust Pilot", key: "trustpilot" },
]);

const fetchReviews = async () => {
    try {
        loading.value = true;
        // const response = await axios.get("/api/reviews");
        // reviews.value = response.data;
        loading.value = false;
    } catch (error) {
        toast.error("Failed to fetch reviews");
        loading.value = false;
    }
};
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[282px]">
                <div
                    class="max-w-[1139px] p-8 pb-[220px] relative bg-white mx-auto"
                >
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-3xl">Reviews</h1>
                    </div>
                    <div class="border-b border-base-20">
                        <nav aria-label="Tabs" class="-mb-px flex space-x-5">
                            <button
                                v-for="(item, index) in navigation"
                                :key="`tab-${index}`"
                                @click.prevent="currentIntegration = item"
                                :class="[
                                    currentIntegration.key == item.key
                                        ? 'border-primary-100 text-primary-100'
                                        : ' border-transparent hover:border-primary-100 hover:text-primary-100 text-base-50',
                                    'inline-flex items-center border-b  px-1 py-3 text-sm font-semibold',
                                ]"
                            >
                                {{ item.label }}
                            </button>
                        </nav>
                    </div>
                    <div class="" v-if="loading">
                        <TableLoader />
                    </div>
                    <div v-if="currentIntegration.key == 'tripadvisor'">
                        <div class="mt-8 space-y-6">
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div class="basis-[248px] gap-1.5">
                                    <label class="text-sm font-semibold text-base-100">
                                        Show Tripadvisor Reviews</label
                                    >
                                </div>
                                <div class="flex-1">
                                    <SwitchToggle />
                                </div>
                            </div>
                            <!-- <template v-if="bookingFee.show_booking_fee">
                                <div class="flex flex-col tablet-md:flex-row gap-4">
                                    <div class="basis-[248px] inline-flex items-center gap-1.5">
                                        <label class="text-sm font-semibold text-base-100">
                                            Booking Fee Label</label
                                        >
                                    </div>
                                    <div class="flex-1">
                                        <Input
                                            v-model="bookingFee.booking_fee_label"
                                            class="w-full"
                                            placeholder="Booking Fee Label"
                                            type="text"
                                        />
                                        <ValidationError :errors="validationErrors.booking_fee_label" />
                                    </div>
                                </div>
                            </template> -->
                            <div class="border-t border-base-20 pt-2"></div>
                            <Button class="pt-2" @click.prevent="">Save</Button>
                        </div>
                    </div>
                    <div v-if="currentIntegration.key == 'google'">
                        <Google/>
                    </div>
                    <div v-if="currentIntegration.key == 'trustpilot'">
                        <TrustPilot/>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
