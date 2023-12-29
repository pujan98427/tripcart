<script setup lang="ts">
import HelpToolSvg from '@/svgs/HelpToolSvg.vue';
import Input from '@/components/Input.vue';
import Button from '@/components/Button.vue';
import { storeToRefs } from 'pinia';
import { useTripStore } from '@/store/useTripStore';
import ValidationError from '@/components/ValidationError.vue';
import { createToaster } from '@/toast';
import { onMounted, ref } from 'vue';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { useRouter } from 'vue-router';
import Editor from '@/components/Editor.vue';

const toast = createToaster();
const router = useRouter();

const tripStore = useTripStore();
const { includesExcludes } = storeToRefs(tripStore);
const tripSlug = tripStore.getGeneralTripSlug;

interface validationErrorInterface {
    includes_title: Array<string>;
    includes_list: Array<string>;
    excludes_title: Array<string>;
    excludes_list: Array<string>;
}

const validationError = ref<validationErrorInterface>({
    includes_title: [],
    includes_list: [],
    excludes_title: [],
    excludes_list: [],
});

const emits = defineEmits<{
    (event: 'saved', menu: string);
}>();

const createIncludeExcludes = (): void => {
    if (!tripStore.isTripSaved) {
        toast.warning('Please save the trip first');
        return;
    }

    axios
        .post(
            `/api/v1/trip/${tripSlug}/includes-excludes`,
            includesExcludes.value,
        )
        .then((response: AxiosResponse) => {
            emits('saved', 'PriceSetting');
            toast.success('Includes-Excludes saved successfully');
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            validationError.value = error.response.data.errors;
        });
};

const getIncludesExcludes = (): void => {
    axios
        .get(`/api/v1/trip/${tripSlug}/get-trip-include-exclude`)
        .then((response: AxiosResponse) => {
            const res = response.data.data.includes_excludes;
            if (res !== null) {
                includesExcludes.value = response.data.data.includes_excludes;
            }
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            console.log(error);
        });
};

onMounted(() => {
    getIncludesExcludes();
});
</script>
<template>
    <div class="">
        <div class="bg-white rounded-tl-2xl mt-2 p-8">
            <form @submit.prevent="createIncludeExcludes">
                <div class=" ">
                    <h2 class="text-xl text-base-90 mb-4">
                        Includes & Excludes
                    </h2>
                    <div class="border-b border-base-20 mb-4"></div>
                </div>
                <div class="space-y-6">
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[165px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-500"
                            >
                                Includes Title</label
                            >
                        </div>
                        <div class="flex-1">
                            <Input
                                type="text"
                                placeholder="Write you text..."
                                class="w-full"
                                v-model="includesExcludes.includes_title"
                            />
                            <ValidationError
                                :errors="validationError.includes_title"
                            />
                        </div>
                    </div>

                    <div
                        class="flex flex-col items-start tablet-md:flex-row gap-4"
                    >
                        <div
                            class="basis-[165px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-500"
                            >
                                List of Includes</label
                            >
                        </div>
                        <div class="flex-1">
                            <div
                                class="border border-base-30 rounded-lg p-6 min-h-[230px]"
                            >
                                <Editor
                                    :node="includesExcludes.includes_list"
                                    @saveNote="
                                        (data) =>
                                            (includesExcludes.includes_list =
                                                data)
                                    "
                                />
                            </div>
                            <!-- <Input type="text" placeholder="Write you text..." class="w-full min-h-[250px]" v-model="includesExcludes.includes_list"/> -->
                            <ValidationError
                                :errors="validationError.includes_list"
                            />
                        </div>
                    </div>
                    <div class="border-b border-base-20"></div>

                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[165px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-500"
                            >
                                Excludes Title</label
                            >
                        </div>
                        <div class="flex-1">
                            <Input
                                type="text"
                                placeholder="Write you text..."
                                class="w-full"
                                v-model="includesExcludes.excludes_title"
                            />
                            <ValidationError
                                :errors="validationError.excludes_title"
                            />
                        </div>
                    </div>

                    <div
                        class="flex flex-col items-start tablet-md:flex-row gap-4"
                    >
                        <div
                            class="basis-[165px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-500"
                            >
                                List of Excludes</label
                            >
                        </div>
                        <div class="flex-1">
                            <div
                                class="border border-base-30 rounded-lg p-6 min-h-[230px]"
                            >
                                <Editor
                                    :note="includesExcludes.excludes_list"
                                    @saveNote="
                                        (data) =>
                                            (includesExcludes.excludes_list =
                                                data)
                                    "
                                />
                            </div>
                            <!-- <Input type="text" placeholder="Write you text..." class="w-full min-h-[250px]" v-model="includesExcludes.excludes_list"/> -->
                            <ValidationError
                                :errors="validationError.excludes_list"
                            />
                        </div>
                    </div>
                </div>
                <div class="border-b border-base-20 my-6"></div>
                <Button classes="py-[7px] px-6 mt-8" type="submit">
                    Save & Continue
                </Button>
            </form>
        </div>
    </div>
</template>
