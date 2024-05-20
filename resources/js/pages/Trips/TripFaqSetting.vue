<script setup lang="ts">
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import HorizontalDotSvg from "@/svgs/HorizontalDotSvg.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import Accordion from "@/components/Accordion.vue";
import DragSvg from "@/svgs/DragSvg.vue";
import ValidationError from "@/components/ValidationError.vue";
import { storeToRefs } from "pinia";
import draggable from "vuedraggable";
import { useTripStore } from "@/store/useTripStore.js";
import { createToaster } from "@/toast";
import axios, { AxiosResponse } from "axios";
import { ref, onMounted } from "vue";
import messages from "@/lang/tripFaq.json";
import useLocalization from "@/composables/useLocalization";
import Editor from "@/components/Editor.vue";
import { useRoute, useRouter } from "vue-router";
import TheSectionHeader from "@/pages/Trips/components/TheSectionHeader.vue";

const toast = createToaster();
const useTrip = useTripStore();
const { t } = useLocalization("en", messages);
const location = useRoute();
const router = useRouter();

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

const { faqs, faqTitle }: { faqs: Array<FAQ | FaqSubtitle>; faqTitle: string } =
    storeToRefs(useTrip);

interface FAQError {
    title?: Array<string>;
    description?: Array<string>;
}

const faqError = ref<Array<FAQError>>([]);

function addNewFaq(): void {
    faqs.value.push({
        title: "",
        description: "",
        type: "faq",
    });
}

function addSubtitle(): void {
    faqs.value.push({
        title: "",
        type: "subtitle",
        description: "",
    });
}

const emits = defineEmits<{
    (event: "saved", menu: string);
}>();

const saveChangedData = () => {
    save(true, false);
};

function save(canEmit = true, showToast = true): void {
    if (!useTrip.isTripSaved) {
        toast.warning("Please save the tour first");
        return;
    }

    // filtering the empty fields data of faqs and just saving the faqs and subtitles whose required field values are not empty
    faqs.value = faqs.value.filter((faq) => {
        if (faq.type === "faq") {
            return faq.description && faq.description.blocks.length > 0 && faq.title.length > 0;
        } else {
            return faq.title.length > 0;
        }
    });

    useTrip
        .saveFaq()
        .then((response) => {
            if (showToast) {
                if (canEmit) {
                    emits("saved", "TripOthersSetting");
                    toast.success(response.data.message);
                } else {
                    toast.success("Faqs arranged successfully");
                }
            }
            faqError.value = [];
        })
        .catch((error) => {
            if (error.response.status === 422) {
                toast.error("Please, validate your data before saving");
                faqError.value = error.response.data.errors;
            } else {
                toast.error("Unable to save FAQ.");
            }
        });
}

function arrange(): void {
    save(false);
}

const dragConfig = {
    animation: 200,
    group: "description",
    disabled: false,
    ghostClass: "ghost",
    handle: ".faq-drag",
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

function saveDescription(index: number | string, data: object): void {
    faqs.value[index].description = data;
}

function fetchSavedFaqs(): void {
    axios
        .get(`/api/v1/trip/${useTrip.getOldSlug}/faqs`)
        .then((response: AxiosResponse) => {
            let savedFaqs = response.data.faqs;
            faqTitle.value = response.data.title;
            if (savedFaqs.length) {
                faqs.value = savedFaqs;
            }
        })
        .catch((error) => {
            toast.error("Unable to load the faqs");
        });
}

onMounted(() => {
    if (location.name === "trips-edit") {
        if (faqs.value[0] && faqs.value[0].title.trim() === "") {
            fetchSavedFaqs();
        }
    }
});

function deleteFaq(index: number | string): void {
    faqs.value = faqs.value.filter((faq, __index) => __index !== index);
}
</script>
<template>
    <div>
        <the-section-header @saveChangedData="saveChangedData">{{
            t("title")
        }}</the-section-header>
        <div class="border-b border-base-20 my-6"></div>
        <div class="space-y-6">
            <!-- field -->
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[248px] inline-flex items-center gap-1.5">
                    <label
                        for="email_address"
                        class="text-sm font-semibold text-base-100"
                    >
                        {{ t("section_title") }}</label
                    >
                </div>
                <div class="flex-1">
                    <Input type="text" v-model="faqTitle" class="w-full" />
                </div>
            </div>
            <!-- field -->
            <template v-if="faqs.length">
                <transition-group name="slide-up" appear>
                    <draggable
                        item-key="faq-list"
                        v-bind="dragConfig"
                        class="space-y-4"
                        v-model="faqs"
                        @end="arrange"
                    >
                        <template #item="{ element, index }">
                            <div class="flex items-start gap-4">
                                <div
                                    class="border border-base-30 flex-1 shadow-1 rounded-xl p-5"
                                >
                                    <Accordion v-if="element.type === 'faq'">
                                        <template #AccodionTitle>
                                            <h3 class="flex items-center gap-3">
                                                <span
                                                    class="text-base-50 faq-drag"
                                                >
                                                    <DragSvg /> </span
                                                ><span class="faqEmpty">
                                                    {{ element.title }}
                                                </span>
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
                                                                t("question")
                                                            }}</label
                                                        >
                                                    </div>
                                                    <div class="flex-1">
                                                        <Input
                                                            type="text"
                                                            class="w-full"
                                                            v-model="
                                                                element.title
                                                            "
                                                            placeholder="Provide a question"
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
                                                            {{ t("answer") }}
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
                                    <transition name="slide-up" appear v-else>
                                        <div class="flex items-center gap-3">
                                            <span
                                                class="text-base-50 cursor-pointer faq-drag"
                                            >
                                                <DragSvg />
                                            </span>
                                            <Input
                                                class="min-h-[28px] min-w-[150px]"
                                                placeholder="Enter Subtitle"
                                                v-model="element.title"
                                            />
                                        </div>
                                    </transition>
                                </div>
                                <button
                                    class="text-alert-red hover:text-alert-red/80 mt-6"
                                    @click="deleteFaq(index)"
                                >
                                    <DeleteSvg />
                                </button>
                            </div>
                        </template>
                    </draggable>
                </transition-group>
            </template>
        </div>
        <ButtonOutline
            classes="py-[11px] gap-2 inline-flex  px-6 mt-4 text-sm"
            @click="addNewFaq"
        >
            <span class="inline-flex">
                <AddSvg />
            </span>
            {{ t("add_faq") }}
        </ButtonOutline>
        <ButtonOutline
            classes="py-[11px] gap-2 inline-flex  px-6 mt-4 ml-4 text-sm"
            @click="addSubtitle"
        >
            <span class="inline-flex">
                <AddSvg />
            </span>
            {{ t("add_faqs_section") }}
        </ButtonOutline>
        <div class="border-b border-base-20 mt-6"></div>
        <Button classes="py-[7px] px-6 mt-8" @button-clicked="save">
            Save & Continue
        </Button>
    </div>
</template>
<style>
.faqEmpty:empty:before {
    content: "Ask your question here...";
    color: #dcdfea;
}
</style>
<style scoped>
.slide-up-enter {
    transform: translateX(10px);
    opacity: 0;
}
.slide-up-enter-active,
.slide-up-leave-active {
    transition: all 0.2s ease;
}
.slide-up-leave-to {
    transform: translateX(-10px);
    opacity: 0;
}
.slide-up-move {
    transition: transform 0.5s ease-out;
}
</style>
