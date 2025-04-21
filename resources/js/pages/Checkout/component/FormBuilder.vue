<script setup lang="ts">
import FieldSettings from "@/pages/Checkout/component/FieldSettings.vue";
import { useFormBuilderStore } from "@/store/formBuilder";
import CirclePlusFilledSvg from "@/svgs/CirclePlusFilledSvg.vue";
import CopySvg from "@/svgs/CopySvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { ref } from "vue";

const store = useFormBuilderStore();
const showSettings = ref(false);

const handleFieldClick = (field) => {
    store.setSelectedField(field);
    showSettings.value = true;
};

const handleDragStart = (event, element) => {
    event.dataTransfer.setData("text/plain", JSON.stringify(element));
};

const handleDrop = (event, rowId, columnId) => {
    event.preventDefault();
    const element = JSON.parse(event.dataTransfer.getData("text/plain"));
    store.addField(rowId, columnId, element.type);
};

const handleDragOver = (event) => {
    event.preventDefault();
};
</script>

<template>
    <div class="grid grid-cols-12 gap-6">
        <!-- Form Builder Column -->
        <div class="col-span-7">
            <div class="space-y-4">
                <div
                    v-for="row in store.formRows"
                    :key="row.id"
                    class="bg-gray-50 border border-dashed border-base-100/20 p-4 rounded-lg"
                >
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm text-gray-500">Row</span>
                        <div class="flex gap-2">
                            <span
                                @click="store.addColumn(row.id)"
                                class="inline-block relative group text-primary-100 hover:text-primary-100/90 cursor-pointer"
                            >
                                
                                <CirclePlusFilledSvg />
                                <span
                                    class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                >
                                    <span
                                        class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                    ></span>
                                    Add Column
                                </span>
                            </span>
                            <span
                                class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                @click="store.cloneRow(row.id)"
                            >
                                <CopySvg />
                                <span
                                    class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                >
                                    <span
                                        class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                    ></span>
                                    Duplicate
                                </span>
                            </span>
                            <span
                                class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                @click="store.deleteRow(row.id)"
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
                        </div>
                    </div>

                    <div
                        class="grid gap-4"
                        :class="`grid-cols-${row.columns.length}`"
                    >
                        <div
                            v-for="column in row.columns"
                            :key="column.id"
                            class="min-h-[100px] bg-white p-4 rounded border"
                            @dragover="handleDragOver"
                            @drop="handleDrop($event, row.id, column.id)"
                        >
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm text-gray-500"
                                    >Column</span
                                >
                                
                                <span
                                class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                @click="
                                        store.removeColumn(row.id, column.id)
                                    "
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
                            </div>

                            <div class="space-y-4">
                                <div
                                    v-for="field in column.fields"
                                    :key="field.id"
                                    class="p-4 bg-gray-50 rounded border cursor-pointer hover:shadow-md transition-shadow"
                                    @click="handleFieldClick(field)"
                                >
                                    <div class="mb-2">
                                        <label
                                            class="block text-sm font-medium text-gray-700"
                                        >
                                            {{
                                                field.label || "Untitled Field"
                                            }}
                                        </label>
                                        <input
                                            v-if="field.type === 'text'"
                                            type="text"
                                            :placeholder="field.placeholder"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        />
                                        <input
                                            v-else-if="field.type === 'email'"
                                            type="email"
                                            :placeholder="field.placeholder"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        />
                                        <select
                                            v-else-if="field.type === 'select'"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        >
                                            <option>Select an option</option>
                                        </select>
                                        <textarea
                                            v-else-if="
                                                field.type === 'textarea'
                                            "
                                            :placeholder="field.placeholder"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        ></textarea>
                                    </div>
                                    <p
                                        v-if="field.description"
                                        class="text-sm text-gray-500"
                                    >
                                        {{ field.description }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-base-10 rounded-lg p-4 border border-dashed border-base-100/20"
                >
                    <button
                        @click="store.addRow()"
                        class="w-full py-4 px-4 border border-dashed border-gray-300 rounded-lg text-gray-500 hover:border-gray-400 hover:text-gray-600"
                    >
                        + Add Row
                    </button>
                </div>
            </div>
        </div>
        <!-- Input List Column -->
        <div class="col-span-5 bg-gray-50 p-4 rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Form Elements</h3>
            <div class="space-y-2">
                <div
                    v-for="element in store.formElements"
                    :key="element.type"
                    class="p-3 bg-white rounded border cursor-move hover:shadow-md transition-shadow"
                    draggable="true"
                    @dragstart="handleDragStart($event, element)"
                >
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500">{{ element.icon }}</span>
                        <span>{{ element.label }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Field Settings Column -->
        <div class="col-span-3" v-if="showSettings && store.selectedField">
            <FieldSettings
                :field="store.selectedField"
                @update:field="
                    store.updateFieldSettings(store.selectedField.id, $event)
                "
            />
        </div>
    </div>
</template>

