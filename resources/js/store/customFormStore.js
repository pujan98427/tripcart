import { ref, watch } from "vue";
import { defineStore } from "pinia";
import { saveCustomForm } from "@/services/form";
export const customFormStore = defineStore("customFormStore", () => {
    const fieldModal = ref(false);
    const fieldIndex = ref("");
    const formFieldTypes = ref([
        {
            type: "Text",
            id: "text",
        },
        {
            type: "Email",
            id: "email",
        },
        {
            type: "Textarea",
            id: "textarea",
        },
        {
            type: "Number",
            id: "number",
        },
        {
            type: "Phone",
            id: "phone",
        },
        {
            type: "Radio",
            id: "radio",
        },
        {
            type: "Checkbox",
            id: "checkbox",
        },
      
        {
            type: "Select",
            id: "select",
        },
    ]);

    const customForm = ref({
        title: "",
        slug: "",
        is_active: true,
        form_fields: [
            {
                label: "Your Name",
                slug: "name",
                type: "text",
                placeholder: "eg: John Doe",
                hint: "Enter your name",
                description: "",
                is_required: true,
                is_active: true,
            },
            {
                label: "Your Email",
                slug: "email",
                type: "email",
                placeholder: "eg: johndoe@gmail.com",
                hint: "Enter your email",
                description: "",
                is_required: true,
                is_active: true,
            },
        ],
        form_settings: {
            admin_notification_to_address: "",
            from_name: "",
            from_address: "",
            reply_to: "",
            email_subject: "",
            email_message: "",
            confirmation_message: "",
        },
    });
  

    const formField = ref({
        label: "",
        slug: "",
        type: "",
        options:[],
        placeholder: "",
        hint: "",
        description: "",
        is_required: true,
        is_active: true,
    });
    const addOption = () => {
        if (!Array.isArray(formField.value.options)) {
            formField.value.options = [];
        }
        formField.value.options.push({ label: "" });
    };
    
    watch(() => formField.value.type?.id, (newValue) => {
       
        if (["select", "checkbox", "radio"].includes(newValue))  {
            formField.value.options = [{ label: "" },{ label: "" }];
        } else {
            formField.value.options = [];
        }
    } );

    const removeOption = (index) => {
        formField.value.options.splice(index, 1);
    };

    const formSettingTabs = ref([
        { label: "Email Notifications", current: "email_notifications" },
        { label: "Confirmations", current: "confirmations" },
    ]);

    const formSettingCurrentTab = ref(formSettingTabs.value[0].current);

    function $addEditField() {
        if (fieldIndex.value !== "") {
            customForm.value.form_fields[fieldIndex.value] = formField.value;
            fieldModal.value = false;
            return;
        }
        customForm.value.form_fields.push(formField.value);
        fieldModal.value = false;
    }

    function $editField(index) {
        fieldIndex.value = index;
        formField.value = { ...customForm.value.form_fields[index] };
        fieldModal.value = true;
    }

    function $reset() {
        formField.value = {
            label: "",
            slug: "",
            type: "",
            placeholder: "",
            hint: "",
            description: "",
            is_required: true,
            is_active: true,
        };
        customForm.value = {
            title: "",
            slug: "",
            is_active: true,
            form_fields: [
                {
                    label: "Your Name",
                    slug: "name",
                    type: "text",
                    placeholder: "eg: John Doe",
                    description: "",
                    is_required: true,
                    is_active: true,
                },
                {
                    label: "Your Email",
                    slug: "email",
                    type: "email",
                    placeholder: "eg: johndoe@gmail.com",
                    description: "",
                    is_required: true,
                    is_active: true,
                },
            ],
            form_settings: {
                admin_notification_to_address: "",
                from_name: "",
                from_address: "",
                reply_to: "",
                email_subject: "",
                email_message: "",
                confirmation_message: "",
            },
        };
        fieldIndex.value = "";
        fieldModal.value = false;
    }

    function toggleFieldModal() {
        fieldIndex.value = "";
        formField.value = {
            label: "",
            slug: "",
            type: "",
            placeholder: "",
            hint: "",
            description: "",
            is_required: true,
            is_active: true,
        };
        fieldModal.value = !fieldModal.value;
    }

    function toggleFormSettingTabHandler(index) {
        formSettingCurrentTab.value = index;
    }

    async function $saveFormSetting() {
        let formData = {...customForm.value};
        if(customForm.value.slug === ''){
            formData.slug = slug(customForm.value.title);
        }
        const response = await saveCustomForm(formData);
    }

    function slug(name) {
        return name.trim().toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '').replace(/-{2,}/g, '-');
    }

    return {
        formFieldTypes,
        fieldModal,
        formField,
        customForm,
        toggleFieldModal,
        $addEditField,
        $editField,
        $reset,
        formSettingTabs,
        formSettingCurrentTab,
        toggleFormSettingTabHandler,
        $saveFormSetting,
        addOption,
        removeOption
    };
});
