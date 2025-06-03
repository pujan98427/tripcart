<script setup lang="ts">
import { onMounted, ref } from "vue";

import Subdued from "@/components/Subdued.vue";
import { createToaster } from "@/toast";
import Button from "@/components/Button.vue";
import draggable from "vuedraggable";
import DragSvg from "@/svgs/DragSvg.vue";
import Input from "@/components/Input.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";

import DeleteModal from "@/components/DeleteModal.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import Accordion from "@/components/Accordion.vue";
import Editor from "@/components/Editor.vue";
import { getSelectedTools } from "@/editorjs/editorTools.ts";
import { saveGlobalFaq, getGlobalFaqs, deleteGlobalFaq } from "@/services/global-faq";
const toast = createToaster();
const loading = ref(false);
const drag = ref(false);

interface FaqItem {
    id?: number | null;
    question: string;
    answer: string;
    order: number;
}
const items = ref<FaqItem[]>([
    {
        id: null,
        question: "",
        answer: "",
        order: 0,
    },
]);

onMounted(async () => {
    await getFaqs();
});

const getFaqs = async () => {
    const response = await getGlobalFaqs();
    if(response.status === 200 && response.data.data?.length > 0){
        items.value = response.data.data;
    }else{
        items.value = [{
                id: null,
                question: "",
                answer: "",
                order: 0,
            },
        ];
    }
}

// Delete modal state
const show_delete_modal = ref(false);
const deletableItem = ref<FaqItem | null>(null);
const deletableItemIndex = ref<number>(0);

// Show delete confirmation modal
const deleteItem = (item: FaqItem, index: number): void => {
    show_delete_modal.value = true;
    deletableItem.value = item;
    deletableItemIndex.value = index;
};
// Confirm delete action
const confirmDelete = async () => {
    if (deletableItemIndex.value !== null) {
        if(items.value[deletableItemIndex.value].id){
            await deleteGlobalFaq(items.value[deletableItemIndex.value].id);
        }
        items.value.splice(deletableItemIndex.value, 1);
        show_delete_modal.value = false;
        toast.success("FAQ deleted successfully");
    }
};
// Rearrange items after drag
const arrangeItems = () => {
    items.value = items.value.map((item, index) => ({
        ...item,
        order: index,
    }));
};

// Update FAQ answer
const updateAnswer = (index: number, value: any) => {
    if (items.value[index]) {
        items.value[index].answer = value;
    }
};
// Save FAQs
const saveFaqs = async () => {
    try {
        loading.value = true;
        const response = await saveGlobalFaq({faqs: items.value});
        if (response.data.status) {
            // Update items with the response data instead of refetching
            items.value = response.data.data;
        } else {
            throw new Error(response.data.message || "Failed to save FAQs");
        }
    } catch (error) {
        console.error("Failed to save FAQs:", error);
        throw error; // Propagate error to parent
    } finally {
        loading.value = false;
    }
};

const selectedEditorTools = getSelectedTools(["header", "nestedList"]);
// Add FAQ section (placeholder for future implementation)
const addNewFaqSection = () => {
    items.value.push({
        id: null,
        question: '',
        answer: '',
        order: items.value.length,
    });
};

defineExpose({
    saveFaqs
});

</script>

<template>
    <div class="relative border border-base-20 rounded-2xl p-1">
        <div class="py-4 rounded-2xl bg-base-20 px-6">
            <h4 class="text-xl">Global FAQ</h4>
            <Subdued class="!mt-1">
                You can add FAQs here to assign them to each tour easily. Any changes made here will automatically update across all tours.
            </Subdued>
        </div>

        <div class="space-y-5 px-6 pt-4 pb-6">
            <div
                class="text-left border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
            >
                <table class="w-full rounded-lg">
                    <thead class="w-full">
                        <tr class="rounded-t-2xl bg-base-10">
                            <th
                                class="px-6 py-3 border-b border-base-20 text-left text-base-70 font-medium text-[14px]"
                            >
                                <span
                                    class="align-middle inline-flex items-center gap-1 cursor-pointer"
                                    >FAQ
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
                        v-model="items"
                        class="w-full"
                        group="userBlockLayouts"
                        item-key="id"
                        @update="arrangeItems"
                        @end="drag = false"
                        @start="drag = true"
                        handle=".handle"
                    >
                        <template #item="{ element, index }">
                            <transition-group
                                tag="tr"
                                class="odd:bg-base-150 relative rounded-2xl border-b border-base-20 last:border-b-0"
                                name="slide-up"
                                appear
                            >
                                <td
                                    class="px-6 py-4 font-medium text-base-100 text-left align-middle"
                                >
                                    <span
                                        class="text-base-50 handle hover:text-primary-100 absolute left-0 top-2/4 -translate-x-2/4 -translate-y-2/4 bg-white cursor-pointer"
                                    >
                                        <DragSvg />
                                    </span>
                                    <!-- <Input
                                        class="min-w-[200px] [field-sizing:content] "
                                        placeholder="Enter item title"
                                        v-model="element.title"
                                    /> -->

                                    <div class="flex items-start gap-4">
                                        <div
                                            class="border border-base-30 flex-1 shadow-1 rounded p-5"
                                        >
                                            <Accordion>
                                                <template #AccodionTitle>
                                                    <h3
                                                        class="faqEmpty"
                                                    >
                                                        
                                                           {{ element.question}}
                                                        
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
                                                                    Question
                                                                </label>
                                                            </div>
                                                            <div class="flex-1">
                                                                <Input
                                                                    type="text"
                                                                    class="w-full"
                                                                    v-model="
                                                                        element.question
                                                                    "
                                                                   
                                                                    placeholder="Provide a question"
                                                                />
                                                                <!-- <ValidationError
                                                            :errors="
                                                                errorMessage(
                                                                    index,
                                                                    'title',
                                                                )
                                                            "
                                                        /> -->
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
                                                                    Answer
                                                                </label>
                                                            </div>
                                                            <div class="flex-1">
                                                                <div
                                                                    class="faq-editor global-faq-editor"
                                                                >
                                                                    <Editor
                                                                        :note="
                                                                            element.answer
                                                                        "
                                                                        @saveNote="
                                                                            (
                                                                                value,
                                                                            ) =>
                                                                                updateAnswer(
                                                                                    index,
                                                                                    value,
                                                                                )
                                                                        "
                                                                        :tools="selectedEditorTools"
                                                                        placeholder="Provide an answer"
                                                                    />
                                                                </div>
                                                                <!-- <ValidationError
                                                            :errors="
                                                                errorMessage(
                                                                    index,
                                                                    'description',
                                                                )
                                                            "
                                                        /> -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </Accordion>
                                          
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <span
                                        class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                        @click="deleteItem(element, index)"
                                    >
                                        <DeleteSvg />
                                        <span
                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                        >
                                            <span
                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                            ></span>
                                            Delete
                                        </span>
                                    </span>
                                </td>
                            </transition-group>
                        </template>
                    </draggable>
                </table>
            </div>
            <div class="flex items-center gap-2">
                <Button
                    :outline="true"
                    classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                    @click="addNewFaqSection"
                >
                    <span class="inline-flex">
                        <AddSvg />
                    </span>
                    Add FAQ
                </Button>
           
            </div>
        </div>
    </div>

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
        />
    </transition>
</template>
<style>
.global-faq-editor .codex-editor__redactor {
    min-height: 30px;
    padding-bottom: 0px !important;
}

.faqEmpty:empty:before {
    content: "Ask your question here...";
    color: #dcdfea;
}
</style>
