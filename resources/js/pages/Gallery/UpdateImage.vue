<script setup lang="ts">
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import ValidationError from "@/components/ValidationError.vue";
import { ref } from "vue";
import { Image, ValidationErrorType } from "@/services/gallery/types.ts";
import { useGalleryStore } from "@/store/gallery.store.ts";
import { createToaster } from "@/toast";

const ValidationErrors = ref<ValidationErrorType>(<ValidationErrorType>{});
const image = defineModel<Image>('image');
const submitting = ref(false);
const store = useGalleryStore();
const toast = createToaster();

const updateImageInformation = (async () => {
    try{
        submitting.value = true;
        await store.dispatchUpdateImageInfo(image.value.id, image.value)
        toast.success("Image Info updated successfully");
    }catch (error){
        ValidationErrors.value = error.response.data.errors;
        toast.error("Unable to update image info.");
    }finally {
        submitting.value = false;
    }
});
</script>

<template>
    <div class="bg-primary-10 max-w-[352px] w-full rounded-lg p-6">
        <h4 class="text-lg text-base-90">Details</h4>
        <div class="my-4 border-base-30 border-b"></div>
        <div class="space-y-3">
            <div class="flex text-sm justify-between gap-3">
                <label class="basis-[102px]">File name:</label>
                <strong class="flex-1 text-right break-word">{{ image.title }}</strong>
            </div>
            <div class="flex text-sm justify-between gap-3">
                <label class="basis-[102px]">File size:</label>
                <strong class="flex-1 text-right">{{ image.size }}</strong>
            </div>
            <div class="flex text-sm justify-between gap-3">
                <label class="basis-[102px]">Uploaded on:</label>
                <strong class="flex-1 text-right">{{ image.created_at }}</strong>
            </div>
            <div class="flex text-sm justify-between gap-3">
                <label class="basis-[102px]">Dimensions:</label>
                <strong class="flex-1 text-right" v-if="image.width && image.height">{{ image.width }} x {{ image.height }}</strong>
            </div>
        </div>
        <div class="my-6 border-base-30 border-b"></div>
        <form @submit.prevent="updateImageInformation">
            <div class="">
                <div class="space-y-4">
                    <div class="">
                        <label for="title" class="text-sm font-medium text-base-100">File Name</label>
                        <Input type="text" placeholder="Enter image name" class="w-full mt-1.5" v-model="image.title" />
                        <ValidationError v-if="ValidationErrors.title" :errors="ValidationErrors.title" />
                    </div>
                    <div class="">
                        <label for="title" class="text-sm font-medium text-base-100">Alternative Text</label>
                        <Input type="text" placeholder="Enter image alt text" class="w-full mt-1.5" v-model="image.alt_text" />
                        <ValidationError v-if="ValidationErrors.alt_text" :errors="ValidationErrors.alt_text" />
                    </div>
                    <div class="">
                        <label for="title" class="text-sm font-medium text-base-100">Caption</label>

                        <textarea
                            class="mt-1.5 w-full text-sm border border-base-30 rounded shadow-1 py-2.5 px-4 resize-none min-h-[68px]"
                            v-model="image.caption"
                            cols="50"
                            placeholder="Add caption here"
                            v-autoResize></textarea>
                        <ValidationError v-if="ValidationErrors.caption" :errors="ValidationErrors.caption" />
                    </div>
                    <div class="text-right">
                        <Button classes="py-[11px] px-6 inline-flex" type="submit"><spinner-svg1 class="mr-1 mt-0.5" v-if="submitting"/>Update</Button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</template>

<style scoped>

</style>
