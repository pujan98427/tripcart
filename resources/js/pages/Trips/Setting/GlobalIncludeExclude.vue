<script setup lang="ts">
import { onMounted, ref } from "vue";

import Subdued from "@/components/Subdued.vue";
import { createToaster } from "@/toast";
import Button from "@/components/Button.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import draggable from "vuedraggable";
import DragSvg from "@/svgs/DragSvg.vue";
import Input from "@/components/Input.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { saveGlobalInclude, saveGlobalExclude, getGlobalInclude, getGlobalExclude, deleteGlobalInclude, deleteGlobalExclude } from "@/services/global-include-exclude";
import DeleteModal from "@/components/DeleteModal.vue";
import AddSvg from "@/svgs/AddSvg.vue";
const toast = createToaster();
const loading = ref({
    include: false,
    exclude: false,
});
const drag = ref(false);

interface Props {
    title?: string;
    type?: string;
    buttonText?: string;
}
const props = withDefaults(defineProps<Props>(), {
    title: 'Global Cost Include/Exclude',
    type: 'include',
    buttonText: 'Add Cost Inclusion',
});

interface IncludeExcludeItem {
    id?: number | null;
    title: string;
    order: number;
}
const items = ref<IncludeExcludeItem[]>([{ id: null, title: "", order: 0 }]);

const updateItemTitle = (event: Event, item: IncludeExcludeItem) => {
    const target = event.target as HTMLElement;
    if (target && target.innerText !== undefined) {
        item.title = target.innerText;
    }
};
const addNewItem = () => {
    items.value.push({
        id: null,
        title: "",
        order: items.value.length+1,
    });
};
const show_delete_modal = ref(false);
const deletableItem = ref<any | null>(null);
const deletableItemIndex = ref<number>(0);
const deleteItem = async (item: any, index: number): Promise<void> => {
    show_delete_modal.value = !show_delete_modal.value;
    deletableItem.value = item;
    deletableItemIndex.value = index;    
};
const confirmDelete = async (): Promise<void> => {
    show_delete_modal.value = false;
    if (deletableItem.value?.id) {
        const response = props.type === 'include' 
            ? await deleteGlobalInclude(deletableItem.value.id) 
            : await deleteGlobalExclude(deletableItem.value.id);
        if(response.data.status){            
            toast.success(response.data.message || "Item deleted successfully");
        }else{
            toast.error(response.data.message || "Failed to delete item");
        }
    }
    items.value.splice(deletableItemIndex.value, 1);
    deletableItem.value = null;
};

const arrangeItems = async () => {
    await saveIncludeExcludeItems();
};

onMounted(async () => {
    await fetchIncludeExclude();
});

const fetchIncludeExclude = async () => {
    switch (props.type) {
        case 'include':
            await fetchInclude();
            break;
        case 'exclude':
            await fetchExclude();
            break;
        default:
            console.warn(`Unknown type: ${props.type}`);
    }
}

const fetchInclude = async () => {
    try {
        loading.value.include = true;
        const response = await getGlobalInclude();
        if(response.data.data.length > 0){
            items.value = response.data.data;
        }
    } catch (error) {
        console.error("Error fetching global include items:", error);
    } finally {
        loading.value.include = false;
    }
};

const fetchExclude = async () => {
    try {
        loading.value.exclude = true;
        const response = await getGlobalExclude();
        if(response.data.data.length > 0){
            items.value = response.data.data;
        }
    } catch (error) {
        console.error("Error fetching global exclude items:", error);
    } finally {
        loading.value.exclude = false;
    }
};

const saveIncludeExcludeItems = async () => {
    try {
        const isInclude = props.type === 'include';
        const isExclude = props.type === 'exclude';

        if (isInclude || isExclude) {
            loading.value[props.type] = true;
            const saveFunction = isInclude ? saveGlobalInclude : saveGlobalExclude;
            const response = await saveFunction({ items: items.value });
            
            if (response.data.status) {
                // Update items with the response data instead of refetching
                items.value = response.data.data;
            } else {
                throw new Error(response.data.message || `Failed to save ${props.type} items`);
            }
        } else {
            console.warn(`Unknown type: ${props.type}`);
        }
    } catch (error) {
        console.error("Save error:", error);
        throw error; // Propagate error to parent
    } finally {
        loading.value.include = false;
        loading.value.exclude = false;
    }
};
defineExpose({
    saveIncludeExcludeItems
});
</script>

<template>
 <div class="relative border border-base-20 rounded-2xl p-1" >
            <div class="py-4 rounded-2xl bg-base-20 px-6">
                <h4 class="text-xl">{{ props.title }}</h4>
                <Subdued class="!mt-1" v-if="props.type === 'include'">
                    You can add items here to quickly assign them as inclusions for each tour in the "Predefined Includes" tab. Any changes made here will automatically update across all tours.
                </Subdued>
                <Subdued class="!mt-1" v-else>
                    You can add items here to easily set them as exclusions for each tour in the "Predefined Excludes" tab. Any changes made here will automatically update across all tours.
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
                                    >Title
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
                                    class="px-6 py-4 font-medium text-base-100 text-left align-middle  "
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
                                    <div
                                        class="rounded shadow-1 customFocus focus:border-primary-100 outline-none border border-base-30 w-full text-base-100 placeholder-base-50 text-sm py-2.5 px-4  "
                                        contenteditable="true"
                                       @blur="updateItemTitle($event, element)"
                                        placeholder="Enter item title"
                                    >
                                        {{ element.title }}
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
            <div class="">
                <Button
                    :outline="true"
                    classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                    @click="addNewItem"
                >
                    <span class="inline-flex">
                        <AddSvg />
                    </span>
                    {{ props.buttonText }}
                   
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
