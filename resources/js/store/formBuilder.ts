import CheckboxSvg from "@/svgs/CheckboxSvg.vue";
import NumberSvg from "@/svgs/NumberSvg.vue";
import RadioButtonSvg from "@/svgs/RadioButtonSvg.vue";
import TextSvg from "@/svgs/TextSvg.vue";
import TextInputSvg from "@/svgs/TextInputSvg.vue";
import { defineStore } from "pinia";
import { ref, computed, shallowRef } from "vue";
import PhoneSvg from "@/svgs/PhoneSvg.vue";
import EmailSvg from "@/svgs/EmailSvg.vue";
import { createToaster } from "@/toast";
import { getCheckoutFormTravelers, saveCheckoutFormTraveler, saveFormSettings } from "@/services/checkout-builder";
import DropDownSvg from "@/svgs/DropDownSvg.vue";
import FileSvg from "@/svgs/FileSvg.vue";
import Globe2Svg from "@/svgs/Globe2Svg.vue";
import Calendar2Svg from "@/svgs/Calendar2Svg.vue";
export const useFormBuilderStore = defineStore("formBuilder", () => {
    const toast = createToaster();
    const checkoutFormResponse = ref(null);
    const selectedCategory = ref(null);
    const settings = ref({
        is_lead_traveler_enabled: false,
        is_additional_traveler_enabled: false
    });
    const formElements = shallowRef([
        { type: "paragraph", label: "Notes", icon: FileSvg },
        { type: "select", label: "Drop Down", icon: DropDownSvg },
        { type: "textarea", label: "Paragraph Text", icon: TextInputSvg },
        { type: "radio", label: "Multiple Choice", icon: RadioButtonSvg },
        { type: "checkbox", label: "Checkbox", icon: CheckboxSvg },
        { type: "text", label: "Simple Text", icon: TextSvg },
        { type: "email", label: "Email ", icon: EmailSvg },
        { type: "number", label: "Number ", icon: NumberSvg },
        { type: "tel", label: "Telephone ", icon: PhoneSvg },
        { type: "date", label: "Date ", icon: Calendar2Svg },
        { type: "country", label: "List of Countries", icon: Globe2Svg },
    ]);

    const formRows = ref([]);
    const selectedField = ref(null);
    const countries = computed(() => {
        return checkoutFormResponse.value?.countries??[];
    });
    
    const isLeadTravelerEnabled = computed(() => {
        return checkoutFormResponse.value?.lead_travelers?.status ?? false;
    });
    const isAdditionalTravelerEnabled = computed(() => {
        return checkoutFormResponse.value?.additional_travelers?.status ?? false;
    });
    function addRow() {
        const newRow = {
            id: Date.now(),
            groupLabel: "",
            isEditingGroupLabel: false,
            columns: [
                { id: Date.now() + 1, fields: [] },
                { id: Date.now() + 2, fields: [] }
            ]
        };
        formRows.value.push(newRow);
    }

    function deleteRow(rowId) {
        formRows.value = formRows.value.filter(r => r.id !== rowId);
    }

    function isImmutableRow(row) {
        if (row?.isImmutable) {
            return row.isImmutable;
        }    
        return row.columns.some(column => 
            column.fields.some(field => field.isImmutable)
        );
    }

    function isImmutableColumn(column) {
        // Find the row containing this column
        const row = formRows.value.find(r => r.columns.some(col => col.id === column.id));
        // Check if column has immutable fields
        const hasImmutableFields = column.fields.some(field => field.isImmutable);
        // Check if this is the only column in the row and it's empty
        const isOnlyEmptyColumn = row && row.columns.length === 1 && column.fields.length === 0;
        
        return hasImmutableFields || isOnlyEmptyColumn;
    }

    

    function cloneRow(rowId) {
        const rowIndex = formRows.value.findIndex(r => r.id === rowId);
        if (rowIndex !== -1) {
            const row = formRows.value[rowIndex];
            const newRow = {
                id: Date.now(),
                isImmutable: false,
                columns: row.columns.map(column => ({
                    id: Date.now() + Math.random(),
                    fields: column.fields.map(field => ({
                        ...field,
                        id: Date.now() + Math.random(),
                        isImmutable: false,
                        name: field.type + "_" + Date.now() + "_" + Math.floor(Math.random() * 1000)
                    }))
                }))
            };
            // Insert the new row right after the original row
            formRows.value.splice(rowIndex + 1, 0, newRow);
        }
    }

    function addColumn(rowId) {
        const row = formRows.value.find(r => r.id === rowId);
        if (row) {
            row.columns.push({ id: Date.now(), fields: [] });
        }
    }

    function removeColumn(rowId, columnId) {
        const row = formRows.value.find(r => r.id === rowId);
        if (row && row.columns.length > 1) {
            row.columns = row.columns.filter(col => col.id !== columnId);
        }
        else if(row && row.columns.length == 1) {
            // If the last column has fields, remove it and create a new empty column
            if (row.columns[0].fields.length > 0) {
                row.columns = [{
                    id: Date.now(),
                    fields: []
                }];
            }
        }
    }

    function addField(rowId, columnId, type) {
        const row = formRows.value.find(r => r.id === rowId);
        if (row) {
            const column = row.columns.find(col => col.id === columnId);
            if (column) {
                const newField = {
                    id: Date.now(),
                    type,
                    label: "",
                    placeholder: "",
                    description: "",
                    required: false,
                    disable: false,
                    name: type + "_" + Date.now()
                };

                // Add initial options for radio, checkbox, and select fields
                if (['radio', 'checkbox', 'select', 'country'].includes(type)) {
                    newField.options = [
                        { label: 'Option 1', value: 'Option 1' },
                        { label: 'Option 2', value: 'Option 2' }
                    ];
                }

                column.fields.push(newField);
            }
        }
    }

    function updateFieldSettings(fieldId, settings) {
        for (const row of formRows.value) {
            for (const column of row.columns) {
                const field = column.fields.find(f => f.id === fieldId);
                if (field) {
                    Object.assign(field, settings);
                    return;
                }
            }
        }
    }

    function setSelectedField(field) {
        selectedField.value = field;
    }

    function clearForm() {
        formRows.value = [];
        selectedField.value = null;
    }

    async function getForm() {
        const response = await getCheckoutFormTravelers();
        if(response.data.status == "success") {
            checkoutFormResponse.value = response.data.data;
            settings.value.is_lead_traveler_enabled = checkoutFormResponse.value.lead_travelers?.status ?? true;
            settings.value.is_additional_traveler_enabled = checkoutFormResponse.value.additional_travelers?.status ?? true;
        }
    }

    async function saveForm(travellerCategory) {
        try {
            const formData: {
                traveller_category: string;
                form_fields: any[];
            } = {
                traveller_category: travellerCategory,
                form_fields: formRows.value
            };

            const response = await saveCheckoutFormTraveler(formData);
            if(response.data.status == "success") {
                await getForm();
                await setSelectedCategory();
                toast.success(response.data.message || "Form saved successfully");
            }
        } catch (error) {
            toast.error(error.response.data.message || "Failed to save form");
        }
    }
    
    async function updateFormSettings() {
        try {
            const response = await saveFormSettings(settings.value);
            if(response.data.status == "success") {
                toast.success(response.data.message || "Form settings updated successfully.");
            }
        } catch (error) {
            toast.error(error.response.data.message || "Failed to save form settings.");
        }
    }

    async function setSelectedCategory(category = null) {
        selectedCategory.value = category ?? selectedCategory.value;
        switch (selectedCategory.value.slug.trim()) {
            case 'lead_traveller':
                formRows.value = checkoutFormResponse.value.lead_travelers?.form_fields ?? [];
                break;
            case 'additional_traveller':
                formRows.value = checkoutFormResponse.value.additional_travelers?.form_fields ?? [];
                break;
            default:
                formRows.value = [];
                break;
        }
    }

    return {
        getForm,
        saveForm,
        updateFormSettings,
        formElements,
        formRows,
        selectedField,
        settings,
        addRow,
        isImmutableRow,
        isImmutableColumn,
        deleteRow,
        cloneRow,
        addColumn,
        removeColumn,
        addField,
        updateFieldSettings,
        setSelectedField,
        clearForm,
        setSelectedCategory,
        countries,
        isLeadTravelerEnabled,
        isAdditionalTravelerEnabled
    };
}); 