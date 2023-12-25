<script setup lang="ts">
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import Input from '@/components/Input.vue';
import Button from "@/components/Button.vue";
import {storeToRefs} from 'pinia';
import {useTripStore} from '@/store/useTripStore';
import ValidationError from "@/components/ValidationError.vue";
import {createToaster} from "@/toast";
import axios, {AxiosError, AxiosResponse} from "axios";
import {ref} from "vue";

const toast = createToaster();

const tripStore = useTripStore();
const {map} = storeToRefs(tripStore);
const tripSlug = tripStore.getGeneralTripSlug;

interface validationErrorInterface {
    title: Array<string>;
    iframe: Array<string>;
}

const validationError = ref<validationErrorInterface>({
    title: [],
    iframe: [],
});

const emits = defineEmits<{
    (event: 'saved', menu: string);
}>();

const createMapSetting = () => {
   if (["", null, undefined].includes(tripSlug)) return toast.error("Please save trip first before saving map");
    axios
        .post(`/api/v1/trip/${tripSlug}/map`, map.value)
        .then((response: AxiosResponse) => {
            toast.success("Map saved successfully");
            emits('saved', 'TripFaqSetting');
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            validationError.value = error.response.data.errors;
        });
}

</script>
<template>
    <div class="">
        <form @submit.prevent="createMapSetting">
            <div class="bg-white rounded-tl-2xl rounded-bl-2xl mt-2  p-8">

                <div class=" ">
                    <h2 class="text-xl text-base-90   mb-4">Map

                    </h2>
                    <div class="border-b border-base-20 mb-4"></div>
                </div>
                <div class="space-y-6">
                    <div class="flex flex-col  tablet-md:flex-row gap-4">
                        <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                            <label for="email_address" class="text-sm font-semibold text-base-500"> Section Title</label>
                            <span class="inline-block text-base-50">
                            <HelpToolSvg/>
                        </span>
                        </div>
                        <div class=" flex-1">
                            <Input type="text" class="w-full" v-model="map.title"/>
                            <p class="text-base-50 text-xs mt-1">Enter the section title for the the Map section. The section title will be displayed in the Map Tab.</p>
                            <ValidationError :errors="validationError.title"/>
                        </div>
                    </div>
                    <div class="flex flex-col items-start tablet-md:flex-row gap-4">
                        <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                            <label for="email_address" class="text-sm font-semibold text-base-500"> Map Image</label>
                            <span class="inline-block text-base-50">
                            <HelpToolSvg/>
                        </span>
                        </div>
                        <div class="flex-1">
                            <input class="hidden" type="file" name="gallery-upload" ref="imageElement" id="gallery-upload" multiple accept="image/*"/>
                            <label for="gallery-upload " class="w-full">
                                <div class="rounded-lg p-7 cursor-pointer text-center border border-dark w-full">
                                <span class="inline-block text-center text-primary-100">
                                <UploadSvg/>
                                </span>
                                    <p class="text-sm mt-3">
                                        <span class="font-semibold text-primary-100">Click to upload</span>
                                        or drag and drop
                                    </p>
                                    <p class="text-xs mt-1">PNG, JPG, Max upload size 2MB.</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- field -->
                    <div class="flex flex-col items-start tablet-md:flex-row gap-4">
                        <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                            <label for="email_address" class="text-sm font-semibold text-base-500"> Map From Code</label>
                            <span class="inline-block text-base-50">
                            <HelpToolSvg/>
                        </span>
                        </div>
                        <div class="flex-1">
                        <textarea
                            class="min-h-[100px]  small-scroll text-sm rounded-lg py-3 border text-base-100 border-dark w-full px-3.5 inline-block"
                            v-model="map.iframe"
                        />
                        </div>
                    </div>
                    <ValidationError :errors="validationError.iframe"/>
                </div>
                <div class="border-b border-base-20 mt-6"></div>
                <Button classes="py-[7px] px-6 px-6 mt-8" type="submit">
                    Save & Continue
                </Button>
            </div>
        </form>
    </div>
</template>
