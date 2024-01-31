<script setup lang="ts">
import HelpToolSvg from '@/svgs/HelpToolSvg.vue';
import Input from '@/components/Input.vue';
import Button from '@/components/Button.vue';
import HorizontalDotSvg from '@/svgs/HorizontalDotSvg.vue';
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
import axios, { AxiosResponse } from 'axios';
import { ref, onMounted } from 'vue';
import messages from '@/lang/tripFaq.json';
import useLocalization from '@/composables/useLocalization';
import Editor from '@/components/Editor.vue';
import { useRoute } from 'vue-router';

const toast = createToaster();
const useTrip = useTripStore();
const { t } = useLocalization('en', messages);
const location = useRoute();

interface FAQ {
    id?: number;
    title: string;
    description: string;
    type: string;
}

interface FaqSubtitle {
    id?: number;
    title: string;
    type: string;
}

const { faqs }: Array<FAQ | FaqSubtitle> = storeToRefs(useTrip);

interface FAQError {
    title?: Array<string>;
    description?: Array<string>;
}

const faqError = ref<Array<FAQError>>([]);

function addNewFaq(): void {
    faqs.value.push({
        title: '',
        description: '',
        type: 'faq',
    });
}

function addSubtitle(): void {
    faqs.value.push({
        title: '',
        type: 'subtitle',
        description: '',
    });
}

const emits = defineEmits<{
    (event: 'saved', menu: string);
}>();

function save(): void {
    if (!useTrip.isTripSaved) {
        toast.warning('Please save the trip first');
        return;
    }

    useTrip
        .saveFaq()
        .then((response) => {
            toast.success(response.data.message);
            faqError.value = [];
            emits('saved', 'TripOthersSetting');
        })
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

/**
 * Update subtitle
 */
function updateSpecificSubtitle(index: number, text: string) {
    faqs.value[index].title = text;
}

function saveDescription(index: number | string, data: object): void {
    faqs.value[index].description = data;
}

function fetchSaveFaqs(): void {
    axios
        .get(`/api/v1/trip/${useTrip.getOldSlug}/faqs`)
        .then((response: AxiosResponse) => {
            let savedFaqs = response.data;
            if (savedFaqs.length) {
                faqs.value = savedFaqs;
            }
        })
        .catch((error) => {
            toast.error('Unable to load the faqs');
        });
}

onMounted(() => {
    if (location.name === 'trips-edit') {
        if (faqs.value[0].title.trim() === '') {
            fetchSaveFaqs();
        }
    }
});
</script>
<template>
    <div class="">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl text-base-90">{{ t('title') }}</h2>
            <div class="flex items-center justify-end gap-4">
                <Button classes="py-[6px] px-6 ">Publish</Button>
                <ButtonOutline classes="py-[6px] px-6 ">Draft</ButtonOutline>
                <span class="text-base-50 border-l border-base-30 pl-4">
                    <HorizontalDotSvg />
                </span>
            </div>
        </div>
        <div class="border-b border-base-20 mb-6"></div>
        <div class="space-y-6">
            <!-- field -->
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[248px] inline-flex items-center gap-1.5">
                    <label
                        for="email_address"
                        class="text-sm font-semibold text-base-100"
                    >
                        {{ t('section_title') }}</label
                    >
                </div>
                <div class="flex-1">
                    <Input type="text" value="FAQs" class="w-full" />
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
                                <Accordion v-if="element.type === 'faq'">
                                    <template #AccodionTitle>
                                        <h3 class="flex items-center gap-3">
                                            <span class="text-base-50 faq-drag">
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
                                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                                >
                                                    <label
                                                        for="email_address"
                                                        class="text-sm font-semibold text-base-100"
                                                    >
                                                        {{
                                                            t('question')
                                                        }}</label
                                                    >
                                                </div>
                                                <div class="flex-1">
                                                    <Input
                                                        type="text"
                                                        class="w-full"
                                                        v-model="element.title"
                                                    />
                                                    <ValidationError
                                                        :errors="
                                                            errorMessage(
                                                                index,
                                                                'title',
                                                            )
                                                        "
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                        <!-- field -->
                                        <div>
                                            <div
                                                class="flex flex-col items-start tablet-md:flex-row gap-4"
                                            >
                                                <div
                                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                                >
                                                    <label
                                                        for="email_address"
                                                        class="text-sm font-semibold text-base-100"
                                                    >
                                                        {{ t('answer') }}
                                                    </label>
                                                </div>
                                                <div class="flex-1">
                                                    <Editor
                                                        :note="
                                                            element.description
                                                        "
                                                        placeholder="Provide an answer"
                                                        @saveNote="
                                                            (data) =>
                                                                saveDescription(
                                                                    index,
                                                                    data,
                                                                )
                                                        "
                                                    />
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
                                        </div>
                                    </div>
                                </Accordion>
                                <div v-else class="flex items-center gap-3">
                                    <span
                                        class="text-base-50 cursor-pointer faq-drag"
                                    >
                                        <DragSvg />
                                    </span>
                                    <h3
                                        class="min-h-[28px] min-w-[150px]"
                                        contenteditable="true"
                                        @input.lazy="
                                            updateSpecificSubtitle(
                                                index,
                                                $event.target.textContent,
                                            )
                                        "
                                    >
                                        {{ element.title }}
                                    </h3>
                                </div>
                            </div>
                            <button
                                class="text-alert-red hover:text-alert-red/80 mt-6"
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
            {{ t('add_faq') }}
        </ButtonOutline>
        <ButtonOutline
            classes="py-[11px] gap-2 inline-flex  px-6 mt-4 ml-4 text-sm"
            @click="addSubtitle"
        >
            <span class="inline-flex">
                <AddSvg />
            </span>
            {{ t('add_subtitle') }}
        </ButtonOutline>
        <div class="border-b border-base-20 mt-6"></div>
        <Button classes="py-[7px] px-6 mt-8" @button-clicked="save">
            Save & Continue
        </Button>
    </div>
</template>
