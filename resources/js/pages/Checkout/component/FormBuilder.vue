<script setup lang="ts">
import Input from "@/components/Input.vue";
import FieldSettings from "@/pages/Checkout/component/FieldSettings.vue";
import { useFormBuilderStore } from "@/store/formBuilder";
import CirclePlusFilledSvg from "@/svgs/CirclePlusFilledSvg.vue";
import CopySvg from "@/svgs/CopySvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { ref } from "vue";

const store = useFormBuilderStore();
const showSettings = ref(false);
const highlightedColumn = ref({ rowId: null, columnId: null });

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
    highlightedColumn.value = { rowId: null, columnId: null }; // Reset highlight
};

const handleDragOver = (event, rowId, columnId) => {
    event.preventDefault();
    highlightedColumn.value = { rowId, columnId }; // Set highlight
};

const handleDragLeave = (event, rowId, columnId) => {
    event.preventDefault();
    if (
        highlightedColumn.value.rowId === rowId &&
        highlightedColumn.value.columnId === columnId
    ) {
        highlightedColumn.value = { rowId: null, columnId: null }; // Reset highlight
    }
};

const FieldElementsAttributes = [
    { label: "Fields", value: "fields", key: "fields" },
    { label: "Options", value: "options", key: "options" },
];
const currentIntegration = ref(
    FieldElementsAttributes.find((item) => item.key === "fields"),
);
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
                            class="min-h-[100px] bg-white p-4 rounded relative border hover:border-primary-100 transition-all duration-200"
                            :class="{
                                'border-primary-100 ':
                                    highlightedColumn.rowId === row.id &&
                                    highlightedColumn.columnId === column.id,
                            }"
                            @dragover="
                                handleDragOver($event, row.id, column.id)
                            "
                            @dragleave="
                                handleDragLeave($event, row.id, column.id)
                            "
                            @drop="handleDrop($event, row.id, column.id)"
                        >
                            <span
                                class="inline-block group absolute top-3.5 right-4 text-alert-red hover:text-alert-red/90 cursor-pointer"
                                @click="store.removeColumn(row.id, column.id)"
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

                            <div class="space-y-4">
                                <div
                                    v-for="field in column.fields"
                                    :key="field.id"
                                    class=""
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
                                        <Input
                                            v-if="field.type === 'text'"
                                            type="text"
                                            :placeholder="field.placeholder"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        />
                                        <Input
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
        <div class="col-span-5 bg-base-10 space-y-4 p-4 rounded-lg">
            <nav aria-label="Tabs" class="-mb-px flex self-end ">
                <button
                    v-for="(item, index) in FieldElementsAttributes"
                    :key="`tab-${index}`"
                    @click.prevent="currentIntegration = item"
                    :class="[
                        currentIntegration.key == item.key
                            ? 'bg-primary-100 text-white'
                            : '  hover:bg-primary-100 bg-white text-base-80 hover:text-white ',
                        'items-center flex-1 text-center shadow-1 first:rounded-l-md last:rounded-r-md px-3 py-3.5 text-sm font-medium transition-all duration-300 ease-in-out',
                    ]"
                >
                    {{ item.label }}
                </button>
            </nav>
            <div class="space-y-2 grid grid-cols-2 gap-2">
                <div
                    v-for="element in store.formElements"
                    :key="element.type"
                    class="p-3 bg-white rounded border cursor-move group hover:bg-primary-100 hover:border-primary-100 hover:text-white "
                    draggable="true"
                    @dragstart="handleDragStart($event, element)"
                >
                    <div class="flex items-center gap-2">
                        <span class="text-gray-500 group-hover:text-white" >
                            <component :is="element.icon" />
                        </span>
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
