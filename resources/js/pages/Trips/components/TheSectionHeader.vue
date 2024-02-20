<script setup lang="ts">
import { ref } from "vue";
import Button from '@/components/Button.vue';
import HorizontalDotSvg from '@/svgs/HorizontalDotSvg.vue';
import ButtonOutlinePrimary from '@/components/ButtonOutlinePrimary.vue';
import { useTripStore } from '@/store/useTripStore';
import { createToaster } from '@/toast';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { useRouter } from 'vue-router';
import RankSvg from '@/svgs/RankSvg.vue';
import Modal from '@/components/Modal.vue';
import Input from "@/components/Input.vue";
const toast = createToaster();
const useTrip = useTripStore();
const route = useRouter();
const tripSeo = ref(false);

function savedAsPublished(): void {
    axios
        .post(`/api/v1/trip/${useTrip.getOldSlug}/publish`)
        .then((response: AxiosResponse) => {
            toast.success('Trip published successfully');
            route.push({
                name: 'trips-list',
            });
        })
        .catch((error: AxiosError) => {
            console.log(error);
            toast.error(error.response.data.message);
        });
}

function savedAsDraft(): void {
    axios
        .post(`/api/v1/trip/${useTrip.getOldSlug}/draft`)
        .then((response: AxiosResponse) => {
            toast.success('Trip saved as draft');
            route.push({
                name: 'trips-list',
            });
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
        });
}
function toggleActivityModal() {
    tripSeo.value = !tripSeo.value;
}
function closeModal() {
    document.body.classList.remove("overflow-hidden");
    tripSeo.value = false;
}
const navigation = ref([
    { label: 'General', href: '#', current: true },
    { label: 'Social', href: '#', current: false },
    { label: 'Advanced', href: '#', current: false }
]);
</script>

<template>
    <div class="flex items-center justify-between">
        <h2 class="text-xl text-base-90 mb-4">
            <slot></slot>
        </h2>
        <div class="flex items-center justify-end gap-4">
            <button
                class="bg-[#ED807F] hover:bg-[#FF6F6D] rounded inline-flex items-center gap-2 hover:bg-[] text-white px-6 py-[6px]"
                @click="toggleActivityModal">
                <span>
                    <RankSvg />
                </span> 32 / 100
            </button>
            <ButtonOutlinePrimary classes="py-[6px] px-6" @button-clicked="savedAsDraft" :disabled="!useTrip.isTripSaved">
                Draft
            </ButtonOutlinePrimary>

            <Button classes="py-[6px] px-6" @button-clicked="savedAsPublished" :disabled="!useTrip.isTripSaved">Publish
            </Button>
            <span class="text-base-50 border-l border-base-30 pl-4">
                <HorizontalDotSvg />
            </span>
        </div>
    </div>
    <Modal v-if="tripSeo" title="Preview"  :max-height="'max-height-auto'"
        @close-modal="closeModal">
        <div class="border-b border-base-30 mt-4 mb-6"></div>
        <div class="border-b border-base-30 mb-6">
            <nav aria-label="Tabs" class="-mb-px flex space-x-5">
                <button v-for="(item, index) in navigation" :key="item.label"
                    :aria-current="item.current ? 'page' : undefined"
                    :class="[item.current ? 'border-primary-100 text-primary-100' : ' border-base-30 hover:border-primary-100 hover:text-primary-100 text-base-50', 'inline-flex items-center border-b  px-3 py-3 text-sm font-medium']"
                    @click="toggleHandler(index)">{{
                        item.label }}
                </button>
            </nav>
        </div>
        <p class="text-base-90 text-[0.812rem]">https://travelsaas.e.saas.com/everest-base-camp-trek:-see-the-majestic-mt...</p>
        <h3 class="text-xl text-primary-100 mt-2">Everest Base Camp Trek: See the Majestic Mt. Everest - 7 Days</h3>
        <p class="text-base-90 text-[0.812rem] mt-3">Travel is the movement of people between relatively distant geographical locations, and
            can involve travel by foot, bicycle, automobile, train, boat, bus, airplane, or other means...</p>
        <div class="bg-primary-10 p-6 rounded-lg mt-6 ">
            <div class="flex items-center justify-between">
                <label for="" class="font-medium text-sm">Title</label>
                <div class="flex items-center">
                    <span class="text-base-70 font-medium">86 / 60 (761 / 580px)</span>
                    <span class="inline-block ml-4 relative overflow-hidden">
                        <span class="space-x-0.5 w-[168px]">
                            <span
                                class="inline-block bg-[#CCD4DD] rounded-tl-sm whitespace-nowrap rounded-bl-sm w-8 h-1.5"></span>
                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[#CCD4DD] rounded-tr-sm rounded-br-sm w-8 h-1.5"></span>
                        </span>
                        <span class="space-x-0.5 absolute top-0 left-0 inline-block  whitespace-nowrap overflow-hidden"
                            style="width: 90%;">
                            <span class="inline-block bg-[#E33D2B] rounded-tl-sm rounded-bl-sm w-8 h-1.5"></span>
                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[#E33D2B] rounded-tr-sm rounded-br-sm w-8 h-1.5"></span>
                        </span>
                    </span>
                </div>
            </div>
            <select
                class="sass-ui mt-1.5 text-sm border-2 border-base-30 pl-4 py-2.5 pr-8  rounded-xl hidden lg:block w-full">
                <option value="">{title} {sep} Travel SaaS</option>
            </select>
            <p class="text-base-70 text-[0.812rem] mt-1.5">This is what will appear in the first line when this post shows up in the search results.</p>
        </div>
        <div class="bg-primary-10 p-6 rounded-lg mt-6 ">
            <div class="flex items-center justify-between">
                <label for="" class="font-medium text-sm">Permalink</label>
                <div class="flex items-center">
                    <span class="text-base-70 font-medium">108 / 75</span>
                    <span class="inline-block ml-4 relative overflow-hidden">
                        <span class="space-x-0.5 w-[168px]">
                            <span
                                class="inline-block bg-[#CCD4DD] rounded-tl-sm whitespace-nowrap rounded-bl-sm w-8 h-1.5"></span>
                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[#CCD4DD] rounded-tr-sm rounded-br-sm w-8 h-1.5"></span>
                        </span>
                        <span class="space-x-0.5 absolute top-0 left-0 inline-block  whitespace-nowrap overflow-hidden"
                            style="width: 90%;">
                            <span class="inline-block bg-[#E33D2B] rounded-tl-sm rounded-bl-sm w-8 h-1.5"></span>
                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[#E33D2B] rounded-tr-sm rounded-br-sm w-8 h-1.5"></span>
                        </span>
                    </span>
                </div>
            </div>
            <Input type="text" class="text-base-50 mt-1.5" readonly value="everest-base-camp-trek-see-the-majestic-mt-everest-7-days"/>
            <p class="text-base-70 mt-1.5 text-[0.812rem]">This is the unique URL of this page, displayed below the post title in the search results.</p>
        </div>
        <div class="bg-primary-10 p-6 rounded-lg mt-6 ">
            <div class="flex items-center justify-between">
                <label class="font-medium text-sm" for="">Description</label>
                <div class="flex items-center">
                    <span class="text-base-70 font-medium">133 / 160 (807px / 920px)</span>
                    <span class="inline-block ml-4 relative overflow-hidden">
                        <span class="space-x-0.5 w-[168px]">
                            <span
                                class="inline-block bg-[#CCD4DD] rounded-tl-sm whitespace-nowrap rounded-bl-sm w-8 h-1.5"></span>
                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[#CCD4DD] rounded-tr-sm rounded-br-sm w-8 h-1.5"></span>
                        </span>
                        <span class="space-x-0.5 absolute top-0 left-0 inline-block  whitespace-nowrap overflow-hidden "
                            style="width: 90%;">
                            <span class="inline-block bg-[linear-gradient(to_right,#E33E2B_0%,#F06818_100%)] rounded-tl-sm rounded-bl-sm w-8 h-1.5"></span>
                            <span class="inline-block bg-[linear-gradient(to_right,#F16B17_0%,#F1A104_100%)]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[linear-gradient(to_right,#F1A404_0%,#D9B507_100%)]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[linear-gradient(to_right,#D4B509_0%,#7BB02C_100%)]  w-8 h-1.5"></span>
                            <span class="inline-block bg-[linear-gradient(to_right,#76AE2E_0%,#2DA24C_100%)] rounded-tr-sm rounded-br-sm w-8 h-1.5"></span>
                        </span>
                    </span>
                </div>
            </div>
            <textarea
                placeholder="Title here"
                class="mt-1.5 w-full border border-base-30 text-sm rounded-lg shadow-1 py-2.5 px-4"
                v-autoResize
            ></textarea>
            <p class="text-base-70 mt-1.5 text-[0.812rem]">This is what will appear as the description when this post shows up in the search results.</p>
        </div>
        <Button  class="py-[7px] px-6 mt-6">
            Save
        </Button>

    </Modal>
</template>
<style>
.bg-custom{
    background: linear-gradient(to right, #E33E2B 0%, #F06818 18%, #fff 19%, #fff 19%, #F16B17 20%, #F1A104 38%, #fff 39%, #fff 39%, #F1A404 40%, #D9B507 58%, #fff 59%, #fff 59%, #D4B509 60%, #7BB02C 78%, #fff 79%, #fff 79%, #76AE2E 80%, #2DA24C 100%);
}
</style>
