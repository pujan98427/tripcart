import { ref } from "vue";
import { defineStore } from "pinia";

export const customFormStore = defineStore("customFormStore", () => {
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
    }

    return {
        formField,
        customForm,
        $reset,
    };
});
