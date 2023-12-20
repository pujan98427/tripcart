<script setup lang="ts">
import HelpToolSvg from '@/svgs/HelpToolSvg.vue';
import Input from '@/components/Input.vue';
import Button from '@/components/Button.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import AddSvg from '@/svgs/AddSvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import Accordion from '@/components/Accordion.vue';
import DragSvg from '@/svgs/DragSvg.vue';
import ValidationError from '@/components/ValidationError.vue';
import { storeToRefs } from 'pinia';
import draggable from 'vuedraggable';
import { useTripStore } from '@/store/useTripStore.js';
import { createToaster } from '@/toast';
import axios from 'axios';
import { ref } from 'vue';

const toast = createToaster();
const useTrip = useTripStore();
interface FAQ {
    id?: number;
    title: string;
    description: string;
}

const { faqs }: FAQ = storeToRefs(useTrip);

interface FAQError {
    title?: Array<string>;
    description?: Array<string>;
}

const faqError = ref<Array<FAQError>>([]);

function addNewFaq(): void {
    faqs.value.push({
        title: '',
        description: '',
    });
}

function save(): void {
    useTrip
        .saveFaq()
        .then((response) => toast.success(response.data.message))
        .catch((error) => {
            if (error.response.status === 422) {
                toast.error('Please, validate your data before saving');
                faqError.value = error.response.data.errors;
            } else {
                toast.error('Unable to save FAQ.');
            }
        });
}

function arrange(): void {
    axios.post('', {
        faqs: faqs.value.map((f) => f.id),
    });
}

const dragConfig = {
    animation: 200,
    group: 'description',
    disabled: false,
    ghostClass: 'ghost',
    handle: '.faq-drag',
};

/**
 * FAQS error method
 */
function errorMessage(index: number, field: string): Array<string | null> {
    if (faqError.value[`faqs.${index}.${field}`]) {
        return faqError.value[`faqs.${index}.${field}`];
    }
    return [];
}
</script>
<template>
    <div class="">
        <div class="bg-white rounded-tl-2xl rounded-bl-2xl mt-2 p-8">
            <div class=" ">
                <h2 class="text-xl text-base-90 mb-4">FAQs</h2>
                <div class="border-b border-base-20 mb-6"></div>
            </div>
            <div class="space-y-6">
                <!-- field -->
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[165px] inline-flex items-center gap-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-semibold text-base-500"
                        >
                            Section Title</label
                        >
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex-1">
                        <Input type="text" value="FAQs" class="w-full" />
                        <p class="text-base-50 text-xs mt-1">
                            Enter the section title for the the FAQ section. The
                            section title will be displayed in the FAQ Tab.
                        </p>
                    </div>
                </div>
                <!-- field -->
                <template v-if="faqs.length">
                    <draggable
                        item-key="faq-list"
                        v-bind="dragConfig"
                        class="space-y-4"
                        v-model="faqs"
                    >
                        <template #item="{ element, index }">
                            <div class="flex items-start gap-4">
                                <div
                                    class="border border-base-30 flex-1 shadow-1 rounded-xl p-5"
                                >
                                    <Accordion>
                                        <template #AccodionTitle>
                                            <h3 class="flex items-center gap-3">
                                                <span
                                                    class="text-base-50 faq-drag"
                                                >
                                                    <DragSvg /> </span
                                                >{{ element.title }}
                                            </h3>
                                        </template>
                                        <div class="mt-6 space-y-4">
                                            <!-- field -->
                                            <div>
                                                <div
                                                    class="flex flex-col tablet-md:flex-row gap-4"
                                                >
                                                    <div
                                                        class="basis-[165px] inline-flex items-center gap-1.5"
                                                    >
                                                        <label
                                                            for="email_address"
                                                            class="text-sm font-semibold text-base-500"
                                                        >
                                                            Question</label
                                                        >
                                                        <span
                                                            class="inline-block text-base-50"
                                                        >
                                                            <HelpToolSvg />
                                                        </span>
                                                    </div>
                                                    <div class="flex-1">
                                                        <Input
                                                            type="text"
                                                            class="w-full"
                                                            v-model="
                                                                element.title
                                                            "
                                                        />
                                                    </div>
                                                </div>
                                                <ValidationError
                                                    :errors="
                                                        errorMessage(
                                                            index,
                                                            'title',
                                                        )
                                                    "
                                                />
                                            </div>
                                            <!-- field -->
                                            <div>
                                                <div
                                                    class="flex flex-col items-start tablet-md:flex-row gap-4"
                                                >
                                                    <div
                                                        class="basis-[165px] inline-flex items-center gap-1.5"
                                                    >
                                                        <label
                                                            for="email_address"
                                                            class="text-sm font-semibold text-base-500"
                                                            >Answer</label
                                                        ><span
                                                            class="inline-block text-base-50"
                                                            ><HelpToolSvg
                                                        /></span>
                                                    </div>
                                                    <div class="flex-1">
                                                        <textarea
                                                            class="min-h-[130px] small-scroll text-sm rounded-lg py-3 border text-base-100 border-dark w-full px-3.5 inline-block"
                                                            v-model="
                                                                element.description
                                                            "
                                                        />
                                                    </div>
                                                </div>
                                                <ValidationError
                                                    :errors="
                                                        errorMessage(
                                                            index,
                                                            'description',
                                                        )
                                                    "
                                                />
                                            </div>
                                        </div>
                                    </Accordion>
                                </div>
                                <button
                                    class="text-base-50 hover:text-primary-100 mt-6"
                                >
                                    <DeleteSvg />
                                </button>
                            </div>
                        </template>
                    </draggable>
                </template>
            </div>
            <ButtonOutline
                classes="py-[11px] gap-2 inline-flex  px-6 mt-4 text-sm"
                @click="addNewFaq"
            >
                <span class="inline-flex">
                    <AddSvg />
                </span>
                Add FAQ
            </ButtonOutline>
            <div class="border-b border-base-20 mt-6"></div>
            <Button classes="py-[11px] px-6 mt-8" @button-clicked="save">
                Save & Continue
            </Button>
        </div>
    </div>
</template>
