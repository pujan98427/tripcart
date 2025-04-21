import { defineStore } from "pinia";
import { ref } from "vue";

export const useFormBuilderStore = defineStore("formBuilder", () => {
    const formElements = ref([
        { type: "text", label: "Text Input", icon: "text" },
        { type: "email", label: "Email Input", icon: "email" },
        { type: "select", label: "Select", icon: "select" },
        { type: "checkbox", label: "Checkbox", icon: "checkbox" },
        { type: "radio", label: "Radio", icon: "radio" },
        { type: "textarea", label: "Textarea", icon: "textarea" },
    ]);

    const formRows = ref([]);
    const selectedField = ref(null);

    function addRow() {
        const newRow = {
            id: Date.now(),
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

    function cloneRow(rowId) {
        const row = formRows.value.find(r => r.id === rowId);
        if (row) {
            formRows.value.push(row);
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
                };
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

    return {
        formElements,
        formRows,
        selectedField,
        addRow,
        deleteRow,
        cloneRow,
        addColumn,
        removeColumn,
        addField,
        updateFieldSettings,
        setSelectedField,
        clearForm,
    };
}); 