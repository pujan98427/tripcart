<script setup lang="ts">
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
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
import { ref, onMounted, onUnmounted, computed, watch } from "vue";
import messages from "@/lang/tripFaq.json";
import useLocalization from "@/composables/useLocalization";
import Editor from "@/components/Editor.vue";
import { useRoute, useRouter } from "vue-router";
import { getTripFaqs, syncFaqToGlobal, createGlobalFaq, checkTripExists, deleteFaqItem } from "@/services/trip";
import { useEventBus } from '@/eventBus';
import { getSelectedTools } from "@/editorjs/editorTools.ts";
import { safeTripSave } from "@/utils/tripDataLoader";
import TripLoader from "@/components/TripLoader.vue";
import CheckBox from "@/components/CheckBox.vue";
import GlobeMapSvg from "@/svgs/GlobeMapSvg.vue";
import Modal from "@/components/Modal.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import EmptyCase from "@/components/EmptyCase.vue";

const toast = createToaster();
const useTrip = useTripStore();
const { t } = useLocalization("en", messages);
const location = useRoute();
const router = useRouter();
const { emitEvent, onEvent, offEvent } = useEventBus();
const { generalTrip,tripCheckerStack } = storeToRefs(useTrip);
const globalFaqsModalToggle = ref(false);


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

const { faqs, faqTitle, globalFaqs, selectedGlobalFaqs }: { faqs: Array<FAQ | FaqSubtitle>; faqTitle: string, globalFaqs: Array<FAQ>, selectedGlobalFaqs: Array<FAQ> } =
    storeToRefs(useTrip);

interface FAQError {
    title?: Array<string>;
    description?: Array<string>;
}

const faqError = ref<Array<FAQError>>([]);

const faqIDs = computed(() => faqs.value?.map(faq => faq.id) || []);

function addNewFaq(): void {
    faqs.value.push({
        id: null,
        title: "",
        description: "",
        type: "faq",
    });
}

function addSubtitle(): void {
    faqs.value.push({
        id: null,
        title: "",
        type: "subtitle",
        description: "",
    });
}

const emits = defineEmits<{
    (event: "saved", menu: string);
}>();
const checkIfTripExists = async (slug = "") => {
    try{
        const response = await checkTripExists(slug);
        if (response.status === 200) {
            await router.push({
                name: "trips-edit",
                params: {
                    slug: generalTrip.value.slug,
                },
            });
        }
    }catch (error) {
        console.log(error);
    }
};
const save = async (payload:any) => {
    let canEmit = true;
    let isCatchError = false;
    let showToast = true;
    let is_published = tripCheckerStack.value.is_published;
    let is_updated = false;
    if(typeof payload=='object'){
        const objectKeys = Object.keys(payload);
        showToast = objectKeys.includes('is_toster')?payload.is_toster:true;
        canEmit = objectKeys.includes('is_emitable')?payload.is_emitable:true;
        is_published = objectKeys.includes('is_published')?payload.is_published:is_published;
        is_updated = objectKeys.includes('is_updated')?payload.is_updated:is_updated;
    }

    // filtering the empty fields data of faqs and just saving the faqs and subtitles whose required field values are not empty
    faqs.value = faqs.value.filter((faq) => {
        if (["faq", "global-faq"].includes(faq.type)) {
            return (
                faq.description &&
                faq.description.blocks.length > 0 &&
                faq.title.length > 0
            );
        } else {
            return faq.title.length > 0;
        }
    });

    useTrip
        .saveFaq()
        .then((response) => {
            if (showToast) {
                if(!is_updated){
                    checkIfTripExists(generalTrip.value.slug);
                }
                if (!canEmit) {
                    toast.success("Faqs arranged successfully");
                }
            }
            faqError.value = [];
        })
        .catch((error) => {
            isCatchError=true;
            if (error.response.status === 422) {
                toast.error("Please, validate your data before saving");
                faqError.value = error.response.data.errors;
            } else {
                toast.error("Unable to save FAQ.");
            }
        }).finally(async () => {
            await fetchSavedFaqs();
            if (canEmit && !isCatchError) {
                emitEvent('tripSavedEventHandler');
            }
        });        
}

function arrange(): void {
    save({is_toster:false,is_emitable:false});}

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
    trackChanges(index);
}

const trackChanges = (index: number | string): void => {
    const faq = faqs.value[index];
    if(faq?.id && faq.type === 'global-faq'){
        faqs.value[index].id = null;
        faqs.value[index].type = 'faq';
    }
}

async function fetchSavedFaqs(): void {
    try {
        const response = await getTripFaqs(useTrip.getOldSlug);
        let savedFaqs = response.data.faqs;
        faqTitle.value = response.data.title;
        if (savedFaqs.length) {
            faqs.value = savedFaqs;
        }
        globalFaqs.value = response.data.globalFaqs;
    } catch (error) {
        toast.error("Unable to load the faqs");
    }
}

onMounted(async () => {
    if (location.name === "trips-edit") {
        if (faqs.value[0] && faqs.value[0].title.trim() === "") {
            await fetchSavedFaqs();
        }
    }

    onEvent('tripChangeEventHandler', async (data) => {
        if(data.component== 'TripFaqSetting'){
            await safeTripSave(save, useTrip, "TripFaqSetting", {...data, is_emitable:true});
        }
      });
});
onUnmounted(async () => {
    offEvent('tripChangeEventHandler');
    if (!tripCheckerStack.value.is_back) {
        await safeTripSave(save, useTrip, "TripFaqSetting", {is_toster:false,is_emitable:false});
    }
});

// Delete modal state
const show_delete_modal = ref(false);
const deletableItem = ref(null);
const deletableItemIndex = ref(null);
const is_delete_loading = ref(false);
// Show delete confirmation modal
const deleteFaq = (item: any, index: any): void => {
    show_delete_modal.value = true;
    deletableItem.value = item;
    deletableItemIndex.value = index;
};
// Confirm delete action
const confirmDelete = async () => {
    if (deletableItemIndex.value !== null) {
        try {
            is_delete_loading.value = true;
            if(deletableItem?.value?.id){
                const response = await deleteFaqItem(useTrip.getOldSlug, deletableItem.value.id);
                faqs.value.splice(deletableItemIndex.value, 1); 
                toast.success("FAQ deleted successfully");
            }else{
                faqs.value.splice(deletableItemIndex.value, 1);            
            }
            const index = selectedGlobalFaqs.value.indexOf(deletableItem.value.id);
            if (index !== -1) {
                selectedGlobalFaqs.value.splice(index, 1);
            }
        } catch (error) {
            toast.error("Unable to delete FAQ.");
        } finally {
            is_delete_loading.value = false;
            show_delete_modal.value = false;
            deletableItem.value = null;
            deletableItemIndex.value = null;
        }
    }
};

const toggleGlobalFaq = (faqId: number): void => {
    const index = selectedGlobalFaqs.value.indexOf(faqId);
    index !== -1 ? selectedGlobalFaqs.value.splice(index, 1) : selectedGlobalFaqs.value.push(faqId);
};

function addGlobalFaqs(): void {
    if (!selectedGlobalFaqs.value?.length) return;

    selectedGlobalFaqs.value.forEach((faqId: number) => {
        const globalFaq = globalFaqs.value.find(faq => faq.id === faqId);
        if (!globalFaq || faqIDs.value.includes(faqId)) return;

        // Remove empty FAQ at the top if present
        if (faqs.value?.length) {
            const firstFaq = faqs.value[0];
            if (!firstFaq.title && !firstFaq.description) {
                faqs.value.splice(0, 1);
            }
        }

        faqs.value.push({
            id: faqId,
            title: globalFaq.question,
            description: globalFaq.answer,
            type: "global-faq",
        });
    });

    globalFaqsModalToggle.value = false;
}

const selectedEditorTools = getSelectedTools(["header", "nestedList"]);

watch(
    faqs,
    () => {
        const faqBlocks = faqs.value?.flatMap(el=>{
            return el?.description?.blocks;
        });
        emitEvent("trip-detail-event-handler",{type:"faqs", blocks: faqBlocks });
    },
    { deep: true },
);
function closeModal(): void {
    globalFaqsModalToggle.value = false;
}

const globalFAQNotInFaqs = computed(() => globalFaqs.value?.filter(faq => !faqIDs.value.includes(faq.id)) || []);
const syncGlobalIndexes = ref<Array<number>>([]);
const syncLoading = ref({
    index: null,
    loading: false,
});
const faqToGlobal = async (faq: any, index: number) => {
    if (syncGlobalIndexes.value.includes(index) || (faq?.id && faq.type === 'global-faq')) return false;
    try {
        syncLoading.value.index = index;
        syncLoading.value.loading = true;
        let isSynced = false;
        syncGlobalIndexes.value.push(index);
        let faqId = null;
        if(faq?.id){
            const response = await syncFaqToGlobal(useTrip.getOldSlug, faq.id);
            if(response.status === 200){
                toast.success(response.data.message || "FAQ successfully synchronized with the Global FAQ library");
                isSynced = true;
            }else{
                toast.error(response.data.message || "Unable to sync the faq");
            }
        }else{
            const response = await createGlobalFaq(useTrip.getOldSlug, {faqs:[{...faq, type: "global-faq"}]});
            if(response.status === 200){
                if(response.data?.data?.id){
                    faqId = response.data.data.id;
                }
                toast.success(response.data.message || "FAQ successfully synchronized with the Global FAQ library");
                isSynced = true;
            }else{
                toast.error(response.data.message || "Unable to sync the faq");
            }
        }
        if(isSynced){
            if(faqId){
                faqs.value[index].id = faqId;
            }
            faqs.value[index].type = 'global-faq';
            // await fetchSavedFaqs();
        }
    } catch (error) {
        toast.error(error.response.data.message || "Unable to sync the faq");
        syncGlobalIndexes.value = syncGlobalIndexes.value.filter(index => index !== index);
    }finally{        
        syncLoading.value.loading = false;
    }
}

</script>
<template>
    <!-- Trip Loader Component -->
    <TripLoader
        :data-loading="tripCheckerStack.data_loading"
        :draft-loading="tripCheckerStack.draft_loading"
        :save-loading="tripCheckerStack.save_loading"
        :show-overlay="true"
        :show-inline="true"
    />
    
    <div>
        <div class="space-y-6">
            <!-- field -->
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="tablet-md:basis-[248px] inline-flex items-center gap-1.5">
                    <label
                        for="email_address"
                        class="text-sm font-semibold text-base-100"
                    >
                        {{ t("section_title") }}</label
                    >
                </div>
                <div class="flex-1 flex items-center gap-5">
                    <Input type="text" v-model="faqTitle" class="w-full" />
                    <Button class="whitespace-nowrap inline-flex gap-2" @click="globalFaqsModalToggle = true">
                        <span class="">
                            <AddSvg />
                        </span>
                        Add FAQs in Bulk
                    </Button>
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
                                    class="border border-base-30 flex-1 shadow-1 rounded p-5"
                                >
                                    <Accordion v-if="['faq', 'global-faq'].includes(element.type)">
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
                                        <template v-if="['global-faq'].includes(element.type)" #action>
                                            <router-link     :to="{ name: 'miscellaneous' }"  target="_blank" class="text-secondary-100 transition-all duration-300 ease-in-out">
                                                <GlobeMapSvg />
                                            </router-link>
                                        </template>
                                        <div class="mt-6 space-y-4">
                                            <!-- field -->
                                            <div>
                                                <div
                                                    class="flex flex-col tablet-md:flex-row gap-4"
                                                >
                                                    <div
                                                        class="tablet-md:basis-[248px] inline-flex items-center gap-1.5"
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
                                                            @input="trackChanges(index)"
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
                                            
                                            <div
                                                class="flex flex-col items-start tablet-md:flex-row gap-4"
                                            >
                                                <div
                                                    class="tablet-md:basis-[248px] inline-flex items-center gap-1.5"
                                                >
                                                    <label
                                                        for="email_address"
                                                        class="text-sm font-semibold text-base-100"
                                                    >
                                                        {{ t("answer") }}
                                                    </label>
                                                </div>
                                                <div class="flex-1 ">
                                                    <div class="faq-editor">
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
                                                            :tools="selectedEditorTools"
                                                        />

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
                                            <div class="border-t border-base-30" v-if="['faq'].includes(element.type)"></div>
                                            <div v-if="['faq'].includes(element.type) || (element.type === 'global-faq' && syncGlobalIndexes.includes(index))" :style="{ pointerEvents: element.type === 'global-faq' ? 'none' : 'auto' }">
                                                <CheckBox @click.prevent="faqToGlobal(element, index)" :checked="element.type === 'global-faq'" :secondaryColor="element.type === 'global-faq' ? true : false" :label="element.type === 'global-faq' ? 'Added to Global FAQs Library' : 'Add this to Global FAQs Library.'"  />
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
                                    :disabled="is_delete_loading"
                                    @click="deleteFaq(element,index)"
                                >
                                    <DeleteSvg />
                                </button>
                            </div>
                        </template>
                    </draggable>
                </transition-group>
                <transition
                    enter-active-class="transition ease-out duration-100"
                    enter-from-class="transform opacity-0 scale-95"
                    enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100"
                    leave-to-class="transform opacity-0 scale-95"
                >
                    <DeleteModal
                        v-if="show_delete_modal"
                        @confirmDelete="confirmDelete"
                        @cancelDelete="show_delete_modal = false"
                        :submitting="is_delete_loading"
                    />
                </transition>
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
            classes="py-[11px] gap-2 inline-flex  px-6 mt-4  ml-4 text-sm"
            @click="addSubtitle"
        >
            <span class="inline-flex">
                <AddSvg />
            </span>
            {{ t("add_faqs_section") }}
        </ButtonOutline>
        <!-- <Button classes=" mt-8" @button-clicked="save">
            Save & Continue
        </Button> -->
    </div>
    <Modal
        v-if="globalFaqsModalToggle"
        :max-height="'max-height-auto'"
        max-width="max-w-[920px]"
        title="Global FAQs"
        @closeModal="closeModal"
    >
        <div class="border-t border-base-30 mt-4 mb-6"></div>
        <ul class="space-y-4" v-if="globalFAQNotInFaqs.length !== 0">
            <li v-for="(globalFaq, faqIndex) in globalFAQNotInFaqs" :key="faqIndex">
                <CheckBox :label="globalFaq.question" @click.prevent="toggleGlobalFaq(globalFaq.id)" :checked="selectedGlobalFaqs.includes(globalFaq.id)" />
            </li>
        </ul>
        <EmptyCase v-if="globalFAQNotInFaqs.length === 0" title="No Global FAQs found"  />
        <div class="border-t border-base-30 my-5" v-if="globalFAQNotInFaqs.length !== 0"></div>
        <Button @click="addGlobalFaqs" v-if="globalFAQNotInFaqs.length !== 0" class="whitespace-nowrap inline-flex gap-2" >
            Insert FAQs
        </Button>
    </Modal>
</template>
<style>
.faqEmpty:empty:before {
    content: "Ask your question here...";
    color: #dcdfea;
}
.faq-editor .codex-editor__redactor{
    padding-bottom: 0 !important;
    min-height: 30px !important;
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
