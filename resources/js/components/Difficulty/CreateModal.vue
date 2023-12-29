<script setup lang="ts">
import axios, { AxiosError, AxiosResponse } from 'axios';
import { ref } from 'vue';
import { createToaster } from '@/toast';
import Button from '@/components/Button.vue';
import Input from '@/components/Input.vue';
import ValidationError from '@/components/ValidationError.vue';
const toast = createToaster();

interface DifficultyInterface {
    title: string;
    description: string;
    icon: string;
}
interface DifficultyError {
    title: Array<string>;
    description: Array<string>;
    icon: Array<string>;
}
const difficultyError = ref<Array<DifficultyError>>([]);
const formData = ref<DifficultyInterface>({
    title: '',
    description: '',
    icon: '',
});
const emit = defineEmits<{
    (event: 'save-modal', value: object): object;
    (event: 'closeModal');
}>();
const saveDifficulty = () => {
    axios
        .post(`/api/v1/difficulty-levels/store`, { ...formData.value })
        .then((response: AxiosResponse) => {
            emit('save-modal', response.data.data.difficulty);
            emit('closeModal');
            toast.success('Difficulty Level saved successfully');
        })
        .catch((error: AxiosError) => {
            difficultyError.value = error.response.data.errors;
            toast.error('Error while storing Difficulty Level');
        });
};
</script>
<template>
    <form @submit.prevent="saveDifficulty">
        <div class="mt-4 border-t border-base-20"></div>
        <div class="space-y-4 mt-8">
            <!-- field -->
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[165px] inline-flex items-center gap-1.5">
                    <label
                        for="title"
                        class="text-sm font-semibold text-base-500"
                    >
                        Title</label
                    >
                </div>
                <div class="flex-1">
                    <Input
                        v-model="formData.title"
                        type="text"
                        placeholder="Enter Difficulty Title"
                        class="w-full"
                    />
                    <ValidationError :errors="difficultyError.title" />
                </div>
            </div>
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[165px] inline-flex items-center gap-1.5">
                    <label
                        for="icon"
                        class="text-sm font-semibold text-base-500"
                    >
                        Icon</label
                    >
                </div>
                <div class="flex-1">
                    <select v-model="formData.icon">
                        <option value="easy-icon">Easy</option>
                        <option value="medium-icon">Medium</option>
                        <option value="hard-icon">Hard</option>
                        <option value="challenging-icon">Challenging</option>
                    </select>
                    <ValidationError :errors="difficultyError.title" />
                </div>
            </div>
            <!-- field -->

            <div class="">
                <div class="basis-[165px] inline-flex items-center gap-1.5">
                    <label
                        for="description"
                        class="text-sm font-semibold text-base-500"
                    >
                        Description
                    </label>
                </div>
                <div class="border-t border-base-20 mt-4 pt-6 min-h-[220]">
                    <textarea
                        v-model="formData.description"
                        class="w-full border border-base-20 rounded-tl-[0] flex-1 rounded-bl-[0]"
                    ></textarea>
                    <ValidationError :errors="difficultyError.description" />
                </div>
            </div>

            <Button classes="py-[7px] px-6 inline-flex mt-8" type="submit">
                Add</Button
            >
        </div>
    </form>
</template>
