<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import FieldSettings from "@/pages/Checkout/component/FieldSettings.vue";
import { useFormBuilderStore } from "@/store/formBuilder";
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
    <Layout>
        <Header />
        <main class="pl-[271px]">
            <section class="max-w-[1139px] p-8 bg-white mx-auto">
                <div class="grid grid-cols-12 gap-6">
                    <!-- Input List Column -->
                    <div class="col-span-3 bg-gray-50 p-4 rounded-lg">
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

                    <!-- Form Builder Column -->
                    <div class="col-span-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold">Form Builder</h3>
                            <button
                                @click="store.addRow()"
                                class="px-3 py-1 rounded bg-blue-500 text-white hover:bg-blue-600"
                            >
                                Add Row
                            </button>
                        </div>

                        <div class="space-y-4">
                            <div
                                v-for="row in store.formRows"
                                :key="row.id"
                                class="bg-gray-50 p-4 rounded-lg"
                            >
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm text-gray-500">Row</span>
                                    <div class="flex gap-2">
                                        <button
                                            @click="store.addColumn(row.id)"
                                            class="px-2 py-1 text-xs rounded bg-gray-200 hover:bg-gray-300"
                                        >
                                            Add Column
                                        </button>
                                    </div>
                                </div>

                                <div class="grid gap-4" :class="`grid-cols-${row.columns.length}`">
                                    <div
                                        v-for="column in row.columns"
                                        :key="column.id"
                                        class="min-h-[100px] bg-white p-4 rounded border"
                                        @dragover="handleDragOver"
                                        @drop="handleDrop($event, row.id, column.id)"
                                    >
                                        <div class="flex justify-between items-center mb-2">
                                            <span class="text-sm text-gray-500">Column</span>
                                            <button
                                                v-if="row.columns.length > 1"
                                                @click="store.removeColumn(row.id, column.id)"
                                                class="text-red-500 hover:text-red-600"
                                            >
                                                Remove
                                            </button>
                                        </div>

                                        <div class="space-y-4">
                                            <div
                                                v-for="field in column.fields"
                                                :key="field.id"
                                                class="p-4 bg-gray-50 rounded border cursor-pointer hover:shadow-md transition-shadow"
                                                @click="handleFieldClick(field)"
                                            >
                                                <div class="mb-2">
                                                    <label class="block text-sm font-medium text-gray-700">
                                                        {{ field.label || 'Untitled Field' }}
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
                                                        v-else-if="field.type === 'textarea'"
                                                        :placeholder="field.placeholder"
                                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                                    ></textarea>
                                                </div>
                                                <p v-if="field.description" class="text-sm text-gray-500">
                                                    {{ field.description }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button
                                v-if="store.formRows.length === 0"
                                @click="store.addRow()"
                                class="w-full py-4 px-4 border border-dashed border-gray-300 rounded-lg text-gray-500 hover:border-gray-400 hover:text-gray-600"
                            >
                                + Add Row
                            </button>
                        </div>
                    </div>

                    <!-- Field Settings Column -->
                    <div class="col-span-3" v-if="showSettings && store.selectedField">
                        <FieldSettings
                            :field="store.selectedField"
                            @update:field="store.updateFieldSettings(store.selectedField.id, $event)"
                        />
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
