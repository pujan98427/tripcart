<script setup lang="ts">
import { ref, watch } from "vue";
import CheckBox from "@/components/CheckBox.vue";
import Input from "@/components/Input.vue";
import RadioToggle from "@/components/RadioToggle.vue";
import FieldSettings from "@/pages/Checkout/component/FieldSettings.vue";
import { useFormBuilderStore } from "@/store/formBuilder";
import CirclePlusFilledSvg from "@/svgs/CirclePlusFilledSvg.vue";
import CopySvg from "@/svgs/CopySvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import Button from "@/components/Button.vue";
import draggable from "vuedraggable";
import DragSvg from "@/svgs/DragSvg.vue";

const store = useFormBuilderStore();
const highlightedColumn = ref({ rowId: null, columnId: null });
const selectedColumn = ref({ rowId: null, columnId: null });

const props = defineProps({
    travellerCategory: {
        type: Object,
        required: true,
    },
});

const FieldElementsAttributes = [
    { label: "Fields", value: "fields", key: "fields" },
    { label: "Options", value: "options", key: "options" },
];

const currentIntegration = ref(FieldElementsAttributes[0]);

watch(
    () => store.selectedField,
    (newField) => {
        currentIntegration.value = FieldElementsAttributes.find(
            (item) => item.key === (newField ? "options" : "fields"),
        );
    },
    { immediate: true },
);

watch(
    () => store.formRows,
    (newRows) => {
        if (selectedColumn.value.rowId && selectedColumn.value.columnId) {
            const row = newRows.find(
                (r) => r.id === selectedColumn.value.rowId,
            );
            if (row) {
                const column = row.columns.find(
                    (col) => col.id === selectedColumn.value.columnId,
                );
                if (
                    column &&
                    column.fields.length === 0 &&
                    currentIntegration.value.key === "options"
                ) {
                    resetSelection();
                }
            }
        }
    },
    { deep: true },
);

const eventKey = ref(0);

const handleFieldClick = (event, field, rowId, columnId) => {
    event.stopPropagation();
    if (field.type === "paragraph") {
        resetSelection();
        return;
    }
    store.setSelectedField(field);
    currentIntegration.value = FieldElementsAttributes[1];
    selectedColumn.value = { rowId, columnId };
    eventKey.value++;
};

const handleDragStart = (event, element) => {
    event.dataTransfer.setData("text/plain", JSON.stringify(element));
};

const handleDrop = (event, rowId, columnId) => {
    event.preventDefault();
    const element = JSON.parse(event.dataTransfer.getData("text/plain"));
    store.addField(rowId, columnId, element.type);

    if (element.type === "paragraph") {
        resetSelection();
        return;
    }

    const row = store.formRows.find((r) => r.id === rowId);
    if (row) {
        const column = row.columns.find((col) => col.id === columnId);
        if (column && column.fields.length > 0) {
            const newField = column.fields[column.fields.length - 1];
            store.setSelectedField(newField);
            currentIntegration.value = FieldElementsAttributes[1];
            selectedColumn.value = { rowId, columnId };
        }
    }
    highlightedColumn.value = { rowId: null, columnId: null };
};

const handleDragOver = (event, rowId, columnId) => {
    event.preventDefault();
    highlightedColumn.value = { rowId, columnId };
};

const handleDragLeave = (event, rowId, columnId) => {
    event.preventDefault();
    if (
        highlightedColumn.value.rowId === rowId &&
        highlightedColumn.value.columnId === columnId
    ) {
        highlightedColumn.value = { rowId: null, columnId: null };
    }
};

const handleColumnClick = (rowId, columnId) => {
    const row = store.formRows.find((row) => row.id === rowId);
    if (!row) return;

    const column = row.columns.find((column) => column.id === columnId);
    if (!column) return;

    currentIntegration.value = FieldElementsAttributes[0];
    store.setSelectedField(null);
    selectedColumn.value = { rowId, columnId };
    eventKey.value++;
};

const resetSelection = () => {
    currentIntegration.value = FieldElementsAttributes[0];
    store.setSelectedField(null);
    selectedColumn.value = { rowId: null, columnId: null };
};
const arrangeItemServices = () => {
    console.log("Items reordered");
};
</script>

<template>
    <div class="grid grid-cols-12 gap-6">
        <div
            class="transition-all duration-300"
            :class="store.formRows.length > 0 ? 'col-span-7 ' : 'col-span-12'"
        >
            <div class="space-y-4">
                <draggable
                    tag="div"
                    v-model="store.formRows"
                   class="space-y-4"
                    group="userBlockLayouts"
                    item-key="id"
                    @update="arrangeItemServices"
                    @end="drag = false"
                    @start="drag = true"
                   
                >
                    <template #item="{ element: row, index: rowIndex }">
                        <transition-group
                            :key="`row-${rowIndex}`"
                            tag="div"
                            class="bg-gray-50 relative border border-dashed border-base-100/20 p-4 rounded-lg"
                            name="slide-up"
                            appear
                        >
                            <span
                                class="text-base-50 handle hover:text-primary-100 absolute left-0 top-2/4 -translate-x-2/4 -translate-y-2/4 bg-white cursor-pointer"
                             handle=".handle"
                                >
                                <DragSvg />
                            </span>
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
                                    class="min-h-[100px] bg-white p-4 group rounded relative border border-dashed border-base-30 hover:border-primary-100 transition-all duration-200"
                                    :class="{
                                        'border-primary-100 !border-solid ':
                                            highlightedColumn.rowId ===
                                                row.id &&
                                            highlightedColumn.columnId ===
                                                column.id,
                                        'border-primary-100 !border-solid':
                                            selectedColumn.rowId === row.id &&
                                            selectedColumn.columnId ===
                                                column.id,
                                    }"
                                    @dragover="
                                        handleDragOver(
                                            $event,
                                            row.id,
                                            column.id,
                                        )
                                    "
                                    @dragleave="
                                        handleDragLeave(
                                            $event,
                                            row.id,
                                            column.id,
                                        )
                                    "
                                    @drop="
                                        handleDrop($event, row.id, column.id)
                                    "
                                    @click.prevent="
                                        handleColumnClick(row.id, column.id)
                                    "
                                >
                                    <span
                                        class="inline-block group absolute top-0 right-0 p-1 invisible bg-base-20 rounded-tr transition-all duration-300 group-hover:visible text-alert-red hover:text-alert-red/90 cursor-pointer"
                                        @click="
                                            store.removeColumn(
                                                row.id,
                                                column.id,
                                            )
                                        "
                                    >
                                        <DeleteSvg class="w-5 h-5" />
                                    </span>

                                    <div class="space-y-4">
                                        <div
                                            v-for="field in column.fields"
                                            :key="field.id"
                                            @click.prevent="
                                                handleFieldClick(
                                                    $event,
                                                    field,
                                                    row.id,
                                                    column.id,
                                                )
                                            "
                                        >
                                            <div class="mb-2">
                                                <label
                                                    v-if="
                                                        !['paragraph'].includes(
                                                            field.type,
                                                        )
                                                    "
                                                    class="block text-sm font-medium text-base-100"
                                                >
                                                    {{
                                                        field.label ||
                                                        "Untitled Field"
                                                    }}
                                                    <span
                                                        class="text-alert-red ml-0.5"
                                                        v-if="field.required"
                                                    >
                                                        *
                                                    </span>
                                                </label>
                                                <Input
                                                    v-if="
                                                        [
                                                            'text',
                                                            'telephone',
                                                            'email',
                                                            'date',
                                                        ].includes(field.type)
                                                    "
                                                    :type="field.type"
                                                    :placeholder="
                                                        field.placeholder
                                                    "
                                                    class="mt-1 block w-full"
                                                    :disabled="field.disable"
                                                    :class="{
                                                        'opacity-50 !bg-base-20':
                                                            field.disable,
                                                    }"
                                                />
                                                <Input
                                                    v-else-if="
                                                        field.type === 'number'
                                                    "
                                                    type="number"
                                                    :placeholder="
                                                        field.placeholder
                                                    "
                                                    class="mt-1 block w-full"
                                                    :disabled="field.disable"
                                                    :class="{
                                                        'opacity-50 !bg-base-20':
                                                            field.disable,
                                                    }"
                                                />
                                                <select
                                                    v-else-if="
                                                        ['select'].includes(
                                                            field.type,
                                                        )
                                                    "
                                                    class="sass-ui mt-1.5 text-sm border border-base-30 pl-4 py-[7px] pr-8 w-full rounded-lg"
                                                    :name="field.label"
                                                    :class="{
                                                        'opacity-50 !bg-base-20':
                                                            field.disable,
                                                    }"
                                                    :disabled="field.disable"
                                                >
                                                    <option
                                                        value=""
                                                        disabled
                                                        selected
                                                    >
                                                        {{
                                                            field.placeholder ||
                                                            "Select an option"
                                                        }}
                                                    </option>
                                                    <option
                                                        v-for="option in field.options"
                                                        :key="option.value"
                                                        :value="option.value"
                                                    >
                                                        {{ option.label }}
                                                    </option>
                                                </select>
                                                <select
                                                    v-else-if="
                                                        ['country'].includes(
                                                            field.type,
                                                        )
                                                    "
                                                    class="sass-ui mt-1.5 text-sm border border-base-30 pl-4 py-[7px] pr-8 w-full rounded-lg"
                                                    :class="{
                                                        'opacity-50 !bg-base-20':
                                                            field.disable,
                                                    }"
                                                    :disabled="field.disable"
                                                    :name="field.label"
                                                >
                                                    <option
                                                        value=""
                                                        disabled
                                                        selected
                                                    >
                                                        {{
                                                            field.placeholder ||
                                                            "Select a country"
                                                        }}
                                                    </option>
                                                    <option
                                                        v-for="(
                                                            country,
                                                            countryIndex
                                                        ) in store.countries"
                                                        :key="countryIndex"
                                                        :value="country.id"
                                                    >
                                                        {{ country.name }}
                                                    </option>
                                                </select>
                                                <ul
                                                    class="space-y-2 mt-1.5"
                                                    v-else-if="
                                                        field.type ===
                                                        'checkbox'
                                                    "
                                                >
                                                    <li
                                                        v-for="option in field.options"
                                                        :key="option.value"
                                                    >
                                                        <CheckBox
                                                            :label="
                                                                option.label
                                                            "
                                                            :value="
                                                                option.value
                                                            "
                                                            :class="{
                                                                'opacity-50 ':
                                                                    field.disable,
                                                            }"
                                                            :disabled="
                                                                field.disable
                                                            "
                                                        />
                                                    </li>
                                                </ul>
                                                <ul
                                                    class="space-y-2 mt-1.5"
                                                    v-else-if="
                                                        field.type === 'radio'
                                                    "
                                                >
                                                    <li
                                                        v-for="option in field.options"
                                                        :key="option.value"
                                                    >
                                                        <RadioToggle
                                                            :label="
                                                                option.label
                                                            "
                                                            :value="
                                                                option.value
                                                            "
                                                            :name="field.label"
                                                            :class="{
                                                                'opacity-50 ':
                                                                    field.disable,
                                                            }"
                                                            :disabled="
                                                                field.disable
                                                            "
                                                        />
                                                    </li>
                                                </ul>
                                                <textarea
                                                    v-else-if="
                                                        field.type ===
                                                        'paragraph'
                                                    "
                                                    v-model="field.label"
                                                    placeholder="Enter Description"
                                                    class="block mt-1.5 w-full text-sm font-medium openInput text-base-100 resize-none [content-sizing:content]"
                                                    :disabled="field.disable"
                                                    :class="{
                                                        'opacity-50 !bg-base-20':
                                                            field.disable,
                                                    }"
                                                ></textarea>
                                                <textarea
                                                    v-else-if="
                                                        field.type ===
                                                        'textarea'
                                                    "
                                                    :placeholder="
                                                        field.placeholder
                                                    "
                                                    class="mt-1.5 block py-2.5 w-full px-4 rounded shadow-1 border border-base-30 [content-sizing:content]"
                                                    :disabled="field.disable"
                                                    :class="{
                                                        'opacity-50 !bg-base-20':
                                                            field.disable,
                                                    }"
                                                ></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </transition-group>
                    </template>
                </draggable>
                <div
                    class="bg-base-10 rounded-lg p-4 border border-dashed border-base-100/20"
                >
                    <button
                        @click="store.addRow()"
                        class="w-full py-4 px-4 border border-dashed border-primary-100 rounded-lg text-primary-100 hover:bg-primary-100 hover:text-white"
                    >
                        + Add Row
                    </button>
                </div>
                <div class="!mt-8">
                    <Button
                        v-if="store.formRows.length > 0"
                        @click="store.saveForm(travellerCategory.slug)"
                        >Save</Button
                    >
                </div>
            </div>
        </div>
        <div
            class="col-span-5 bg-base-10 space-y-4 p-4 rounded-lg"
            v-if="store.formRows.length > 0"
        >
            <nav aria-label="Tabs" class="-mb-px flex self-end">
                <button
                    v-for="(item, index) in FieldElementsAttributes"
                    :key="`tab-${index}`"
                    @click.prevent="currentIntegration = item"
                    :class="[
                        currentIntegration.key === item.key
                            ? 'bg-primary-100 text-white'
                            : 'hover:bg-primary-100 bg-white text-base-80 hover:text-white',
                        'items-center flex-1 text-center shadow-1 first:rounded-l-md last:rounded-r-md px-3 py-3.5 text-sm font-medium transition-all duration-300 ease-in-out',
                    ]"
                >
                    {{ item.label }}
                </button>
            </nav>
            <div
                class="grid grid-cols-2 gap-2"
                v-if="currentIntegration.key === 'fields'"
            >
                <div
                    v-for="element in store.formElements"
                    :key="element.type"
                    class="p-3 form-element bg-white inline-flex items-center rounded border cursor-move group transition-all duration-300 ease-in-out hover:bg-primary-100 hover:border-primary-100 hover:text-white"
                    draggable="true"
                    @dragstart="handleDragStart($event, element)"
                >
                    <div
                        class="inline-flex text-sm font-medium items-center gap-2"
                    >
                        <span
                            class="text-base-50 transition-all duration-300 group-hover:text-white"
                        >
                            <component :is="element.icon" />
                        </span>
                        <span>{{ element.label }}</span>
                    </div>
                </div>
            </div>
            <div
                v-if="
                    store.selectedField && currentIntegration.key === 'options'
                "
            >
                <FieldSettings
                    :key="eventKey"
                    :field="store.selectedField"
                    @update:field="
                        store.updateFieldSettings(
                            store.selectedField.id,
                            $event,
                        )
                    "
                />
            </div>
        </div>
    </div>
</template>
<style scoped>
.form-element[draggable="true"]:hover {
    background-color: #2a85ff;
}
</style>
