<script setup lang="ts">
import { ref } from "vue";
import Button from "@/components/Button.vue";
import ButtonOutlinePrimary from "@/components/ButtonOutlinePrimary.vue";
import Input from "@/components/Input.vue";
import Modal from "@/components/Modal.vue";
import RadioToggle from "@/components/RadioToggle.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import DragSvg from "@/svgs/DragSvg.vue";
import { storeToRefs } from "pinia";
import { customFormStore } from "@/store/customFormStore";
const formStore = customFormStore();
const { fieldModal,formField, customForm } = storeToRefs(formStore);
</script>

<template>
    <div>
        <div class="flex flex-col tablet-md:flex-row gap-4">
            <div class="basis-[200px] inline-flex items-center gap-1.5">
                <label
                    class="text-sm font-semibold text-base-100"
                    for="email_address"
                >
                    Form Name</label
                >
            </div>
            <div class="flex-1">
                <Input class="w-full" placeholder="Tour name" type="string" />
            </div>
        </div>

        <div class="mt-6">
            <div class="border border-base-30 border-b-0 last:border-b first:rounded-t-lg last:rounded-b-lg relative" v-for="(fields,formIndex) in customForm.form_fields" :key="formIndex">
                <span class="absolute top-2/4 bg-white text-base-50 -left-2.5 -translate-y-2/4">
                    <DragSvg />
                </span>

                <div class="flex gap-4">
                    <div class="flex-1 px-6 py-4">
                        <div class="">
                            <label class="text-sm font-semibold text-base-100" for="email_address"> {{fields.label}} </label>
                            <span v-if="fields.is_required" class="ml-1.5 text-[12px] text-base-80 font-medium bg-base-20 inline-block py-0.5 px-2 rounded-2xl">Required</span>
                        </div>
                        <Input class="w-full mt-2" :placeholder="fields.placeholder" :type="fields.type"/>
                        <p class="text-base-60 mt-2 text-xs"> {{ fields.hint }} </p>
                    </div>
                    <div
                        class="basis-[194px] inline-flex gap-2 items-center justify-center bg-base-10 border-l border-base-30"
                    >
                        <SwitchToggle v-model="customForm.form_fields[formIndex].is_active" v-if="!['name','email'].includes(fields.slug)"/>
                        <Button :outline="true" @click="formStore.$editField(formIndex)"> Edit </Button>
                        <button class="text-alert-red hover:text-alert-red/90" v-if="!['name','email'].includes(fields.slug)">
                            <DeleteSvg />
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <button @click="formStore.toggleFieldModal" class="mt-6 underline-offset-4 font-medium hover:underline-offset-[6px] underline text-primary-100 hover:text-primary-100/90">
            Add more fields
        </button>
    </div>
    <Modal v-if="fieldModal" title="Add Field" :maxHeight="'max-h-auto'" @closeModal="formStore.toggleFieldModal">
       <div class="border border-base-30 my-6"></div>
        <div class="space-y-6">
            <fieldset class="">
                <label for="field_name" class="text-sm font-semibold text-base-100">Field Type</label>
                <Input class="w-full mt-1.5" placeholder="Text" type="text" v-model="formField.type"/>
            </fieldset>
            <fieldset class="">
                <label for="field_name" class="text-sm font-semibold text-base-100">Label <span class="text-alert-red">*</span></label>
                <Input class="w-full mt-1.5" placeholder="Label" type="text" v-model="formField.label"/>
            </fieldset>
            <fieldset class="">
                <label for="field_name" class="text-sm font-semibold text-base-100">Placeholder</label>
                <Input class="w-full mt-1.5" placeholder="Placeholder" type="text" v-model="formField.placeholder"/>
            </fieldset>
            <fieldset class="">
                <label for="field_name" class="text-sm font-semibold text-base-100">Description</label>
                <Input class="w-full mt-1.5" placeholder="Content here..." type="text" v-model="formField.description"/>
            </fieldset>
            <fieldset class="">
                <label for="field_name" class="text-sm font-semibold text-base-100">Required</label>
                <div class="flex gap-4 mt-4">
                    <RadioToggle @click="formField.is_required=true" name='required' :checked="formField.is_required"> Yes </RadioToggle>
                    <RadioToggle @click="formField.is_required=false" name='required' :checked="!formField.is_required"> No </RadioToggle>
                </div>
            </fieldset>
        </div>
        <div class="border-b border-base-30 mt-6 mb-8"></div>
        <div class="flex gap-4">
            <ButtonOutlinePrimary classes="py-[11px] inline-flex px-6 text-sm" @click="formStore.toggleFieldModal"> Cancel </ButtonOutlinePrimary>
            <Button type="button" classes="py-[11px] inline-flex px-6 text-sm" @click="formStore.$addEditField"> Save </Button>
        </div>
    </Modal>
</template>
