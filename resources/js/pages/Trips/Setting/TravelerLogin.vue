<script setup lang="ts">
import { ref, watch } from "vue";
import Input from "@/components/Input.vue";
import Subdued from "@/components/Subdued.vue";
import { createToaster } from "@/toast";
import ValidationError from "@/components/ValidationError.vue";
import { saveTravelerLoginSettings } from "@/services/trip";

const props = defineProps({
    travelerLoginData: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(["update:travelerLoginData"]);

const toast = createToaster();

const travelerLogin = ref({
    detail_title: props.travelerLoginData.detail_title,
    detail_description: props.travelerLoginData.detail_description,
});

const travelerLoginErrors = ref({
    title: [],
    description: [],
});

// Watch for changes in the form and emit them to parent
watch(travelerLogin, (newValue) => {
    emit("update:travelerLoginData", newValue);
}, { deep: true });

// Watch for changes in props and update local form
watch(() => props.travelerLoginData, (newValue) => {
    travelerLogin.value.detail_title = newValue.detail_title;
    travelerLogin.value.detail_description = newValue.detail_description;
}, { deep: true });

async function saveTravelerLogin() {
    const data = {
        title: travelerLogin.value.detail_title,
        description: travelerLogin.value.detail_description,
    };
    try {
        const response = await saveTravelerLoginSettings(data);
        toast.success("Saved!");
        travelerLoginErrors.value = {
            title: [],
            description: [],
        };
        return response;
    } catch (error) {

        if (error.response?.data?.errors) {
            travelerLoginErrors.value = error.response.data.errors;
        }
        throw error;
    }
}

// Expose methods and data that parent component might need
defineExpose({
    saveTravelerLogin,
    travelerLogin,
    travelerLoginErrors
});
</script>

<template>
    <div>
        <h4 class="text-xl">Traveler Login Page</h4>
        <Subdued>
            You can configure the details for Traveler Login page here.
        </Subdued>
    </div>
    <div class="flex flex-col items-center tablet-md:flex-row gap-4">
        <div class="basis-[248px]">
            <label
                class="text-sm font-semibold text-base-100 block"
                for="email_address"
            >
                Page Title
            </label>
        </div>
        <div class="flex-1">
            <Input 
                v-model="travelerLogin.detail_title"
                type="text" 
                placeholder="Enter Page Title"
            />
            <ValidationError :errors="travelerLoginErrors.title" />
        </div>
    </div>
    <div class="flex flex-col items-center tablet-md:flex-row gap-4">
        <div class="basis-[248px]">
            <label
                class="text-sm font-semibold text-base-100 block"
                for="email_address"
            >
                Page Description
            </label>
        </div>
        <div class="flex-1">
            <textarea
                v-model="travelerLogin.detail_description"
                class="w-full border border-base-30 text-sm rounded shadow-1 py-2.5 px-4"
                placeholder="Enter Description"
            ></textarea>
            <ValidationError :errors="travelerLoginErrors.description" />
        </div>
    </div>
</template>
<style>

</style>
