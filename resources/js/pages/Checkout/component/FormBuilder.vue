<script setup lang="ts">
import { ref, watch, nextTick } from "vue";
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
import EditSvg from "@/svgs/EditSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import ToolTip from "@/components/ToolTip.vue";

const store = useFormBuilderStore();
const highlightedColumn = ref({ rowId: null, columnId: null });
const selectedColumn = ref({ rowId: null, columnId: null });
const inputRefs = ref({});
const drag = ref(false);

defineProps({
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

    store.setSelectedField(field);
    currentIntegration.value = FieldElementsAttributes[1];
    selectedColumn.value = { rowId, columnId };
    eventKey.value++;
};

const handleDragStart = (event, element) => {
    const dragData = {
        type: element.type,
        element: JSON.parse(JSON.stringify(element)),
    };
    event.dataTransfer.setData("application/json", JSON.stringify(dragData));
};

const handleDrop = (event, rowId, columnId) => {
    event.preventDefault();
    try {
        const dragData = event.dataTransfer?.getData("application/json");
        if (!dragData) {
            console.warn("No drag data found");
            return;
        }

        const parsedData = JSON.parse(dragData);
        if (!parsedData || !parsedData.type) {
            console.warn("Invalid drag data format");
            return;
        }

        store.addField(rowId, columnId, parsedData.type);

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
    } catch (error) {
        console.error("Error handling drop:", error);
    }
    highlightedColumn.value = { rowId: null, columnId: null };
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
const tabHandler = (item) => {
    currentIntegration.value = item;
    if (item.key === "options") {
        currentIntegration.value = FieldElementsAttributes[0];
    }
};

const handleDragOver = (event, rowId, columnId) => {
    event.preventDefault();
    event.stopPropagation();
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

const handleFieldDelete = (fieldId) => {
    // Find and remove the field from the form
    for (const row of store.formRows) {
        for (const column of row.columns) {
            const fieldIndex = column.fields.findIndex((f) => f.id === fieldId);
            if (fieldIndex !== -1) {
                column.fields.splice(fieldIndex, 1);
                // Reset selection and switch back to fields tab
                resetSelection();
                currentIntegration.value = FieldElementsAttributes[0];
                return;
            }
        }
    }
};

const handleFieldMove = () => {
    // Always allow dropping in any column
    return true;
};

const handleDragEnd = () => {
    drag.value = false;
};

const groupLabelToggle = (row) => {
    row.isEditingGroupLabel = !row.isEditingGroupLabel;
    if (row.isEditingGroupLabel) {
        // Use nextTick to ensure the input is rendered before focusing
        nextTick(() => {
            const input = inputRefs.value[`input-${row.id}`];
            if (input) {
                input.focus();
            }
        });
    }
};

const handleGroupLabelBackspace = (event, row) => {
    if (event.key === "Backspace") {
        if (row.groupLabel === "" || event.target.value === "") {
            row.isEditingGroupLabel = false;
            row.groupLabel = "";
        }
    }
};

const toggleAdditionalTravelerField = () => {
    console.log(store.settings);
};
</script>

<template>
    <div
        v-if="travellerCategory.slug === 'settings'"
        class=" px-4"
    >
    

            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[400px] inline-flex items-center gap-1.5">
                    <label
                        class="flex items-center gap-[4px] text-sm font-semibold text-base-100"
                        for="enable_disable_field"
                    >
                        Disable Additional Traveler
                        <span
                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                        >
                            <HelpToolSvg />
                            <ToolTip
                                class="!z-[99999]"
                                :centerMode="true"
                                :bottomMode="true"
                            >
                            Disable additional traveler field.
                            </ToolTip>
                        </span>
                    </label>
                </div>
                <div class="max-w-[200px] flex items-center">
                    <SwitchToggle
                        v-model="store.settings.is_additional_traveler_enabled"
                        @update:model-value="toggleAdditionalTravelerField"
                    />
                </div>
            </div>      
    </div>
    <div
        class="grid grid-cols-12 gap-6"
        v-if="travellerCategory.slug !== 'settings'"
    >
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
                    <template #item="{ element: row }">
                        <transition-group
                            tag="div"
                            class=""
                            name="slide-up"
                            appear
                        >
                            <div
                                class="bg-gray-50 relative border border-dashed border-base-100/20 p-4 rounded-lg"
                            >
                                <span
                                    class="text-base-50 handle hover:text-primary-100 absolute left-0 top-2/4 -translate-x-2/4 -translate-y-2/4 bg-white cursor-pointer"
                                    handle=".handle"
                                >
                                    <DragSvg />
                                </span>
                                <div
                                    class="flex justify-between items-center mb-2"
                                >
                                    <div
                                        class="flex items-center items-center gap-2"
                                    >
                                        <template
                                            v-if="!row.isEditingGroupLabel"
                                        >
                                            <span class="text-sm text-gray-500"
                                                >Row</span
                                            >
                                            <button
                                                @click="groupLabelToggle(row)"
                                                class="text-primary-100 inline-flex relative group hover:text-primary-100/90 cursor-pointer"
                                            >
                                                <EditSvg
                                                    class="w-[17px] h-[17px]"
                                                />
                                                <span
                                                    class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                >
                                                    <span
                                                        class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                    ></span>
                                                    Add Group Label
                                                </span>
                                            </button>
                                        </template>
                                        <template v-else>
                                            <input
                                                :ref="
                                                    (el) => {
                                                        if (el)
                                                            inputRefs[
                                                                `input-${row.id}`
                                                            ] = el;
                                                    }
                                                "
                                                v-model="row.groupLabel"
                                                placeholder="Enter group label"
                                                type="text"
                                                class="w-full block bg-transparent border-none openInput outline-none text-sm font-medium text-base-100"
                                                @keydown.backspace="
                                                    handleGroupLabelBackspace(
                                                        $event,
                                                        row,
                                                    )
                                                "
                                            />
                                        </template>
                                    </div>
                                    <div class="flex gap-2">
                                        <span
                                            @click="
                                                row.columns.length < 3
                                                    ? store.addColumn(row.id)
                                                    : null
                                            "
                                            class="inline-block relative z-10 group text-primary-100 hover:text-primary-100/90 cursor-pointer"
                                        >
                                            <span
                                                :class="
                                                    row.columns.length >= 3
                                                        ? 'opacity-50 cursor-default '
                                                        : ''
                                                "
                                            >
                                                <CirclePlusFilledSvg />
                                            </span>
                                            <span
                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                :class="
                                                    row.columns.length >= 3
                                                        ? 'bg-alert-red text-white'
                                                        : 'bg-base-90 text-base-100'
                                                "
                                            >
                                                <span
                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent"
                                                    :class="
                                                        row.columns.length >= 3
                                                            ? 'border-b-alert-red'
                                                            : 'border-b-base-90'
                                                    "
                                                ></span>
                                                {{
                                                    row.columns.length >= 3
                                                        ? "Maximum columns reached"
                                                        : "Add Column"
                                                }}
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
                                            v-if="!store.isImmutableRow(row)"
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
                                        :key="`column-${column.id}`"
                                        class="min-h-[100px] bg-white p-4 group rounded relative border border-dashed border-base-30 hover:border-primary-100 transition-all duration-200"
                                        :class="[
                                            {
                                                'border-primary-100 !border-solid':
                                                    (highlightedColumn.rowId ===
                                                        row.id &&
                                                        highlightedColumn.columnId ===
                                                            column.id) ||
                                                    (selectedColumn.rowId ===
                                                        row.id &&
                                                        selectedColumn.columnId ===
                                                            column.id),
                                            },
                                            column.fields.length > 0
                                                ? column.fields[0].class
                                                : '',
                                        ]"
                                        @dragover.prevent="
                                            handleDragOver(
                                                $event,
                                                row.id,
                                                column.id,
                                            )
                                        "
                                        @dragleave.prevent="
                                            handleDragLeave(
                                                $event,
                                                row.id,
                                                column.id,
                                            )
                                        "
                                        @drop.prevent="
                                            handleDrop(
                                                $event,
                                                row.id,
                                                column.id,
                                            )
                                        "
                                        @click.prevent="
                                            handleColumnClick(row.id, column.id)
                                        "
                                    >
                                        <span
                                            v-if="
                                                !store.isImmutableColumn(column)
                                            "
                                            :key="`delete-${column.id}`"
                                            class="inline-block group absolute top-0 right-0 p-1 z-10 invisible bg-base-20 rounded-tr transition-all rounded-bl duration-300 group-hover:visible text-alert-red hover:text-alert-red/90 cursor-pointer"
                                            @click="
                                                store.removeColumn(
                                                    row.id,
                                                    column.id,
                                                )
                                            "
                                        >
                                            <DeleteSvg
                                                class="w-[18px] h-[18px]"
                                            />
                                        </span>

                                        <div
                                            class="space-y-4 cursor-move field-draggable"
                                            :data-row-id="row.id"
                                            :data-column-id="column.id"
                                        >
                                            <draggable
                                                v-model="column.fields"
                                                group="fields"
                                                item-key="id"
                                                class="space-y-4"
                                                @end="drag = false"
                                                @start="drag = true"
                                                :move="handleFieldMove"
                                            >
                                                <template
                                                    #item="{ element: field }"
                                                >
                                                    <div
                                                        class="field-draggable"
                                                        :data-field-id="
                                                            field.id
                                                        "
                                                        :data-field="
                                                            JSON.stringify(
                                                                field,
                                                            )
                                                        "
                                                        @click.prevent="
                                                            handleFieldClick(
                                                                $event,
                                                                field,
                                                                row.id,
                                                                column.id,
                                                            )
                                                        "
                                                    >
                                                        <label
                                                            v-if="
                                                                ![
                                                                    'paragraph',
                                                                ].includes(
                                                                    field.type,
                                                                )
                                                            "
                                                            :key="`label-${field.id}`"
                                                            class="flex items-center gap-2 text-sm font-medium"
                                                            :class="
                                                                field.label
                                                                    ? 'text-base-100'
                                                                    : 'text-base-50'
                                                            "
                                                        >
                                                            <span
                                                                v-if="
                                                                    ![
                                                                        'paragraph',
                                                                    ].includes(
                                                                        field.type,
                                                                    )
                                                                "
                                                                :key="`handle-${field.id}`"
                                                                class="text-base-50 field-handle hover:text-primary-100 cursor-move"
                                                            >
                                                                <DragSvg
                                                                    class="w-4 h-4"
                                                                />
                                                            </span>
                                                            {{
                                                                field.label ||
                                                                "Untitled Field"
                                                            }}
                                                            <span
                                                                v-if="
                                                                    field.required
                                                                "
                                                                :key="`required-${field.id}`"
                                                                class="text-alert-red ml-0.5"
                                                            >
                                                                *
                                                            </span>
                                                        </label>
                                                        <Input
                                                            v-if="
                                                                [
                                                                    'text',
                                                                    'tel',
                                                                    'number',
                                                                    'email',
                                                                    'date',
                                                                ].includes(
                                                                    field.type,
                                                                )
                                                            "
                                                            :name="
                                                                field.name ??
                                                                'no-name'
                                                            "
                                                            :type="field.type"
                                                            :placeholder="
                                                                field.placeholder
                                                            "
                                                            class="mt-1 block w-full"
                                                            :class="{
                                                                'opacity-50 !bg-base-20':
                                                                    field.disable,
                                                            }"
                                                        />

                                                        <select
                                                            v-else-if="
                                                                [
                                                                    'select',
                                                                ].includes(
                                                                    field.type,
                                                                )
                                                            "
                                                            class="sass-ui mt-1.5 text-sm border border-base-30 pl-4 py-[7px] pr-8 w-full rounded-lg"
                                                            :name="
                                                                field.name ??
                                                                'no-name'
                                                            "
                                                            :class="{
                                                                'opacity-50 !bg-base-20':
                                                                    field.disable,
                                                            }"
                                                            @mousedown.capture="
                                                                handleFieldClick(
                                                                    $event,
                                                                    field,
                                                                    row.id,
                                                                    column.id,
                                                                )
                                                            "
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
                                                                :key="
                                                                    option.value
                                                                "
                                                                :value="
                                                                    option.value
                                                                "
                                                            >
                                                                {{
                                                                    option.label
                                                                }}
                                                            </option>
                                                        </select>
                                                        <select
                                                            v-else-if="
                                                                [
                                                                    'country',
                                                                ].includes(
                                                                    field.type,
                                                                )
                                                            "
                                                            class="sass-ui mt-1.5 text-sm border border-base-30 pl-4 py-[7px] pr-8 w-full rounded-lg"
                                                            :class="{
                                                                'opacity-50 !bg-base-20':
                                                                    field.disable,
                                                            }"
                                                            :name="
                                                                field.name ??
                                                                'no-name'
                                                            "
                                                            @mousedown.capture="
                                                                handleFieldClick(
                                                                    $event,
                                                                    field,
                                                                    row.id,
                                                                    column.id,
                                                                )
                                                            "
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
                                                                :key="
                                                                    countryIndex
                                                                "
                                                                :value="
                                                                    country.id
                                                                "
                                                            >
                                                                {{
                                                                    country.name
                                                                }}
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
                                                                :key="
                                                                    option.value
                                                                "
                                                            >
                                                                <CheckBox
                                                                    :name="
                                                                        field.name ??
                                                                        'no-name'
                                                                    "
                                                                    :label="
                                                                        option.label
                                                                    "
                                                                    cssClass="font-normal  text-base-80"
                                                                    :value="
                                                                        option.value
                                                                    "
                                                                    :class="{
                                                                        'opacity-50 ':
                                                                            field.disable,
                                                                    }"
                                                                />
                                                            </li>
                                                        </ul>
                                                        <ul
                                                            class="space-y-2 mt-1.5"
                                                            v-else-if="
                                                                field.type ===
                                                                'radio'
                                                            "
                                                        >
                                                            <li
                                                                v-for="option in field.options"
                                                                :key="
                                                                    option.value
                                                                "
                                                            >
                                                                <RadioToggle
                                                                    :label="
                                                                        option.label
                                                                    "
                                                                    cssClass="!font-normal  !text-base-80"
                                                                    :value="
                                                                        option.value
                                                                    "
                                                                    :name="
                                                                        field.name ??
                                                                        'no-name'
                                                                    "
                                                                    :class="{
                                                                        'opacity-50 ':
                                                                            field.disable,
                                                                    }"
                                                                />
                                                            </li>
                                                        </ul>
                                                        <label
                                                            v-else-if="
                                                                field.type ===
                                                                'paragraph'
                                                            "
                                                            :name="
                                                                field.name ??
                                                                'no-name'
                                                            "
                                                            class="block w-full text-xxs font-normal text-base-50"
                                                            :style="{
                                                                color:
                                                                    field.textColor ||
                                                                    '#7D89AF',
                                                                fontSize:
                                                                    (field.fontSize ||
                                                                        12) +
                                                                    'px',
                                                            }"
                                                            :class="{
                                                                'opacity-50 !bg-base-20':
                                                                    field.disable,
                                                            }"
                                                        >
                                                            {{
                                                                field.description ||
                                                                "Untitled Field"
                                                            }}
                                                        </label>
                                                        <textarea
                                                            v-else-if="
                                                                field.type ===
                                                                'textarea'
                                                            "
                                                            :name="
                                                                field.name ??
                                                                'no-name'
                                                            "
                                                            :placeholder="
                                                                field.placeholder
                                                            "
                                                            class="mt-1.5 block py-2.5 w-full px-4 rounded shadow-1 border border-base-30 [content-sizing:content]"
                                                            :class="{
                                                                'opacity-50 !bg-base-20':
                                                                    field.disable,
                                                            }"
                                                        ></textarea>
                                                    </div>
                                                </template>
                                                <!-- Drop placeholder for empty columns -->
                                                <template #footer>
                                                    <div
                                                        v-if="
                                                            column.fields
                                                                .length === 0
                                                        "
                                                        class="min-h-[100px] border-2 border-dashed border-base-30 rounded-lg flex items-center justify-center bg-white group hover:border-primary-100 transition-all duration-200 cursor-pointer"
                                                        @click.prevent="
                                                            handleColumnClick(
                                                                row.id,
                                                                column.id,
                                                            )
                                                        "
                                                    >
                                                        <span
                                                            class="text-base-50 group-hover:text-primary-100 text-sm"
                                                            >Drop here</span
                                                        >
                                                    </div>
                                                </template>
                                            </draggable>
                                            <!-- Drop placeholder for dragging over existing fields -->
                                            <!-- <div
                                            v-if="highlightedColumn.rowId === row.id && highlightedColumn.columnId === column.id && column.fields.length > 0"
                                            class="min-h-[50px] border-2 border-dashed border-primary-100 rounded-lg flex items-center justify-center bg-primary-100/5"
                                        >
                                            <span class="text-primary-100 text-sm">Drop here</span>
                                        </div> -->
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
            class="col-span-5 bg-base-10 p-4 rounded-lg"
            v-if="store.formRows.length > 0"
        >
            <div class="sticky top-20 space-y-4">
                <nav aria-label="Tabs" class="-mb-px flex self-end">
                    <button
                        v-for="(item, index) in FieldElementsAttributes"
                        :key="`tab-${index}`"
                        @click.prevent="tabHandler(item)"
                        :class="[
                            currentIntegration.key === item.key
                                ? 'bg-primary-100 text-white'
                                : currentIntegration.key === 'options'
                                  ? 'hover:bg-primary-100 bg-white text-base-80 hover:text-white'
                                  : '',
                            'items-center flex-1 text-center shadow-1 first:rounded-l-md last:rounded-r-md px-3 py-3.5 text-sm font-medium transition-all duration-300 ease-in-out',
                            item.key === 'options' ? ' cursor-default' : '',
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
                        @dragend="handleDragEnd"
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
                        store.selectedField &&
                        currentIntegration.key === 'options'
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
                        @delete:field="handleFieldDelete"
                    />
                </div>
            </div>
        </div>
    </div>
    <!-- Settings Section -->
</template>
<style scoped>
.form-element[draggable="true"]:hover {
    background-color: #2a85ff;
}
.cursor-move {
    cursor: move;
}
.field-draggable {
    cursor: move;
    user-select: none;
    -webkit-user-drag: element;
    position: relative;
    transition: all 0.2s ease;
}
.field-draggable:active {
    opacity: 0.5;
}
.field-handle {
    opacity: 0.5;
    transition: opacity 0.2s;
}
.field-handle:hover {
    opacity: 1;
}
.fallback {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    pointer-events: none;
}
</style>
