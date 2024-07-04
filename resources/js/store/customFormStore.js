import { ref } from "vue";
import { defineStore } from "pinia";
import { fetchFormDetails, saveCustomForm } from "@/services/form";
export const customFormStore = defineStore("customFormStore", () => {
    const fieldModal = ref(false);
    const fieldIndex = ref('');
    const customForm = ref({
        title: "",
        slug: "",
        is_active: true,
        form_fields: [
            { label: "Your Name", slug: 'name', type: "text", placeholder: "eg: John Doe", hint: 'Enter your name', description: "", is_required: true, is_active: true },
            { label: "Your Email", slug: 'email', type: "email", placeholder: "eg: johndoe@gmail.com", hint: 'Enter your email', description: "", is_required: true, is_active: true },
        ],
        form_settings: { admin_notification_to_address: '', from_name: '', from_address: '', reply_to: '', email_subject: '', email_message: '', confirmation_message: '' },
    });

    const formField = ref({ label: "", slug: '', type: "", placeholder: "", hint: '', description: "", is_required: true, is_active: true });

    const formSettingTabs = ref([
        { label: "Email Notifications", current: "email_notifications" },
        { label: "Confirmations", current: "confirmations" },
    ]);

    const formSettingCurrentTab = ref(formSettingTabs.value[0].current);

    function $addEditField() {
        if(fieldIndex.value !== ''){
            customForm.value.form_fields[fieldIndex.value] = formField.value;
            fieldModal.value = false;
            return;
        }
        customForm.value.form_fields.push(formField.value);
        fieldModal.value = false;
    }

    function $editField(index) {
        fieldIndex.value=index;
        formField.value = {...customForm.value.form_fields[index]};
        fieldModal.value = true;
    }
    
    function $reset() {
        formField.value = { label: "", slug: '', type: "", placeholder: "", hint: '', description: "", is_required: true, is_active: true };
        customForm.value = {
            title: "",
            slug: "",
            is_active: true,
            form_fields: [
                { label: "Your Name", slug: 'name', type: "text", placeholder: "eg: John Doe", description: "", is_required: true, is_active: true },
                { label: "Your Email", slug: 'email', type: "email", placeholder: "eg: johndoe@gmail.com", description: "", is_required: true, is_active: true },
            ],
            form_settings: { admin_notification_to_address: '', from_name: '', from_address: '', reply_to: '', email_subject: '', email_message: '', confirmation_message: '' },
        };
        fieldIndex.value='';
        fieldModal.value = false;
    }

    function toggleFieldModal() {
        fieldIndex.value='';
        formField.value = { label: "", slug: '', type: "", placeholder: "", hint: '', description: "", is_required: true, is_active: true };
        fieldModal.value = !fieldModal.value;
    }

    function toggleFormSettingTabHandler(index) {
        formSettingCurrentTab.value = index;
    }

    async function $fetchFormDetails() {
        const response = await fetchFormDetails();
    }

    async function $saveForm() {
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
        $saveForm
    };
});
