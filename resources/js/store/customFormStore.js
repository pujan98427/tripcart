import { computed, ref, watch } from "vue";
import { defineStore } from "pinia";
import { createToaster } from "@/toast";
import {
    fetchFormDetails,
    saveCustomForm,
    updateForm,
    deleteForm,
    deleteFormField,
    fetchFromAddress
} from "@/services/form";
import { useRoute, useRouter } from "vue-router";
import { useAccountStore } from "@/store/account.store.ts";
const accountStore = useAccountStore();
export const customFormStore = defineStore("customFormStore", () => {
    const toast = createToaster();
    const route = useRoute();
    const router = useRouter();
    const fieldModal = ref(false);
    const showDeleteModal = ref(false);
    const formDeleteSlug = ref("");
    const fieldDeleteSlug = ref("");
    const fieldIndex = ref("");
    const fromAddress = ref("notifications@ontripcart.com");
    const fromAddresses = ref([]);

    const formFieldTypes = ref([
        {
            type: "Text",
            id: "text"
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
    const adminEmail = computed(() => accountStore.companyProfile.user?.email);
    const fromName = computed(() => accountStore.companyProfile.title);
    const customForm = ref({
        title: "",
        slug: "",
        is_active: true,
        form_fields: [
            {
                label: "Your Name",
                slug: "name",
                type: {
                    type: "Text",
                    id: "text",
                },
                placeholder: "eg: John Doe",
                hint: "Enter your name",
                description: "",
                is_required: true,
                is_active: true,
            },
            {
                label: "Your Email",
                slug: "email",
                type: {
                    type: "Email",
                    id: "email",
                },
                placeholder: "eg: johndoe@gmail.com",
                hint: "Enter your email",
                description: "",
                is_required: true,
                is_active: true,
            },
        ],
        form_settings: {
            admin_notification_to_address: "",
            admin_notification_subject: "",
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
        type: {},
        options: [],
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

    const setFormDetail = async (slug) => {
        const response = await fetchFormDetails(slug);
        if (response.data.status === "success") {
            customForm.value = response.data.data;
        } else {
            toast.error(response.data.message);
        }
    };

    const getFormAddress = async (agency_id) => {
        const response = await fetchFromAddress(agency_id);
        if (response.data.status === "success") {
            fromAddresses.value = response.data.data;
        } else {
            toast.error(response.data.message);
        }
    };

    watch(() => formField.value.type?.id, (newValue) => {
        if (["select", "checkbox", "radio"].includes(newValue)) {
            if(!formField.value.options?.length){
                formField.value.options = [{ label: "" }, { label: "" }];
            }
        } else {
            formField.value.options = [];
        }
    });
    watch(() => formField.value.label, (newValue) => {
        if(!['name','email'].includes(formField.value.slug)){
            formField.value.slug = slug(newValue);
            if(formField.value.slug === ''){
                formField.value.slug = slug(Math.random().toString(36).substring(2, 15));
            }
        }
    });

    const removeOption = (index) => {
        formField.value.options.splice(index, 1);
    };

    const formSettingTabs = ref([
        { label: "General Settings", current: "general_settings" },
        { label: "Email Notifications", current: "email_notifications" },
        { label: "Confirmation", current: "confirmation" },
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
            type: {},
            placeholder: "",
            hint: "",
            description: "",
            is_required: true,
            is_active: true,
        };
        customForm.value = {
            button_label: "Submit",
            title: "",
            slug: "",
            is_active: true,
            form_fields: [
                {
                    label: "Your Name",
                    slug: "name",
                    type: {
                        type: "Text",
                        id: "text",
                    },
                    placeholder: "eg: John Doe",
                    description: "",
                    is_required: true,
                    is_active: true,
                },
                {
                    label: "Your Email",
                    slug: "email",
                    type: {
                        type: "Email",
                        id: "email",
                    },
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
            type: {},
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

    function initializeFormSetting() {
        // Ensure form_settings is properly initialized as a reactive object
        if (!customForm.value.form_settings) {
            customForm.value.form_settings = {};
        }
        
        customForm.value.form_settings = {
            admin_notification_to_address: adminEmail,
            admin_notification_subject: "New Inquiry Form Submission",
            from_name: fromName,
            from_address: fromAddress.value,
            reply_to: adminEmail,
            email_subject: "General Inquiry Form",
            email_message: "<p style='color: #111322 !important;'>Hello {first_name}, </p>" +
                "<p  style='color: #111322 !important;'>We have received your message, and we will get back to you soon. </p>" +
                "<p style='color: #111322 !important;'>Here is the message you sent: </p>" +
                "{inquiry_content}",
            confirmation_message: "Thank you for submitting the form. We will get back to you soon.",
        };
    }

    async function $saveForm() {
        try {
            let formData = { ...customForm.value };
            if (customForm.value.slug === '') {
                formData.slug = slug(customForm.value.title);
            }
            formData.form_fields = customForm.value.form_fields.map((field) => {
                return { ...field, type: field.type.id };
            });


            if (route.name === "form-edit") {
                const response = await updateForm(formData.slug, formData);
                if (response.data.status === "success") {
                    toast.success(response.data.message);
                } else {
                    toast.error(response.data.message);
                }
            } else {
                const response = await saveCustomForm(formData);
                if (response.data.status === "success") {
                    toast.success(response.data.message);
                    if (route.name === "form-create") {
                        await router.push({
                            name: "form-edit",
                            params: {
                                slug: formData.slug,
                            },
                        });
                    }
                } else {
                    toast.error(response.data.message);
                }
            }
        } catch (error) {
            toast.error(error.response.data.message);
        }
    }

    function slug(name) {
        return name.trim().toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '').replace(/-{2,}/g, '-');
    }
    const toggleDeleteModal = (form_slug,field_slug='') => {
        showDeleteModal.value = !showDeleteModal.value;
        fieldDeleteSlug.value = field_slug;
        formDeleteSlug.value = form_slug;
    };
    const confirmDelete = async() => {
        showDeleteModal.value = false;
        if(fieldDeleteSlug.value){
            const response = await deleteFormField(formDeleteSlug.value, fieldDeleteSlug.value);
            if (response.data.status === "success") {
                toast.success(response.data.message);
                customForm.value.form_fields = customForm.value.form_fields.filter((field) => field.slug !== fieldDeleteSlug.value);
            } else {
                toast.error(response.data.message);
            }
        }else{
            const response = await deleteForm(formDeleteSlug.value);
            if (response.data.status === "success") {
                toast.success(response.data.message);
                await router.push({name: "form"});
            } else {
                toast.error(response.data.message);
            }
        }
    };

    const cancelDelete = () => {
        showDeleteModal.value = false;
    };
    return {
        setFormDetail,
        showDeleteModal,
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
        $saveForm,
        addOption,
        removeOption,
        toggleDeleteModal,
        confirmDelete,
        cancelDelete,
        fromAddresses,
        getFormAddress,
        initializeFormSetting,
    };
});
