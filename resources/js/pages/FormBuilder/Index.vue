<script setup>
import Layout from "@/layouts/Layout.vue";
import EditorJS from '@editorjs/editorjs';
import TextInput from '@/components/form-builder/TextInputBlock';
import EmailInput from '@/components/form-builder/EmailInputBlock';
import TextArea from '@/components/form-builder/TextAreaBlock';
import ContactNumber from '@/components/form-builder/ContactNumberBlock';
import FormInput from '@/components/form-builder/FormInputBlock';

const editorId = Math.floor(Math.random() * 10000);
const editor = new EditorJS({
    holder: "editorjs" + editorId,
    placeholder: 'Enter Text',
    config: {
        minHeight: 500
    },
    tools: {
        form:FormInput,
        textInput: TextInput,
        emailInput: EmailInput,
        textArea: TextArea,
        ContactNumber: ContactNumber,
    }
});
</script>
<template>
    <Layout>
        <div class="container mx-auto">
            <div class="flex justify-center">
                <div class="w-full px-20">
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <div :id="'editorjs' + editorId" class />
                    </div>
                </div>
            </div>
        </div>
    </Layout>
</template>