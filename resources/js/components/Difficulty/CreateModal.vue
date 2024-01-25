<script setup lang="ts">
import Button from '@/components/Button.vue';
import Input from '@/components/Input.vue';
import ValidationError from '@/components/ValidationError.vue';
import ChallengingIconSvg from '@/svgs/ChallengingIconSvg.vue';
import EasyIconSvg from '@/svgs/EasyIconSvg.vue';
import HardIconSvg from '@/svgs/HardIconSvg.vue';
import MediumIconSvg from '@/svgs/MediumIconSvg.vue';
import { createToaster } from '@/toast';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { ref } from 'vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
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
            toast.success('Saved successfully');
        })
        .catch((error: AxiosError) => {
            difficultyError.value = error.response.data.errors;
            toast.error('Error while storing Difficulty Level');
        });
};
const selectDifficultyIcon = ref([
    {
        IconName: 'Easy',
        __icon: EasyIconSvg,
    },
    {
        IconName: 'Medium',
        __icon: MediumIconSvg,
    },
    {
        IconName: 'Hard',
        __icon: HardIconSvg,
    },
    {
        IconName: 'Challenging',
        __icon: ChallengingIconSvg,
    },
]);
const computeIcon = (label): void => {
    switch (label) {
        case 'Easy':
            return EasyIconSvg;
        case 'Medium':
            return MediumIconSvg;
        case 'Hard':
            return HardIconSvg;
        case 'Challenging':
            return ChallengingIconSvg;
        default:
            return EasyIconSvg;
            break;
    }
};
</script>
<template>
    <form @submit.prevent="saveDifficulty">
        <div class="mt-4 border-t border-base-20"></div>
        <div class="space-y-4 mt-8">
            <!-- field -->
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[248px] inline-flex items-center gap-1.5">
                    <label
                        for="title"
                        class="text-sm font-semibold text-base-100"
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
                <div class="basis-[248px] inline-flex items-center gap-1.5">
                    <label
                        for="icon"
                        class="text-sm font-semibold text-base-100"
                    >
                        Icon</label
                    >
                </div>
                <div class="flex-1">
                    <v-select
                        :options="selectDifficultyIcon"
                        class="w-full"
                        v-model="formData.icon"
                        clearable
                        select-on-tab
                    >
                        <template v-slot:no-options>
                            <span></span>
                        </template>
                        <template #selected-option="option">
                            <div class="flex gap-1.5 items-center">
                                <component
                                    :is="computeIcon(option.label)"
                                    class="opacity-60"
                                />
                                <span>{{ option.label?option.label:option.IconName }}</span>
                            </div>
                        </template>
                        <template #option="option">
                            <span class="flex items-center gap-1.5">
                                <component
                                    :is="option.__icon"
                                    class="opacity-60"
                                />
                                <span>{{ option.IconName }}</span>
                            </span>
                        </template>
                    </v-select>
                    <ValidationError :errors="difficultyError.icon" />
                </div>
            </div>
            <!-- field -->
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[248px] inline-flex items-center gap-1.5">
                    <label
                        for="  Description"
                        class="text-sm font-semibold text-base-100"
                    >
                    Description</label
                    >
                </div>
                <div class="flex-1">
                    <textarea
                        v-model="formData.description"
                        class="w-full border border-base-30 text-sm rounded shadow-1 py-2.5 px-4"
                        placeholder="Enter Description"
                    ></textarea>
                    <ValidationError :errors="difficultyError.description" />
                </div>
            </div>
            <!-- field -->



            <Button classes="py-[7px] px-6 inline-flex mt-8" type="submit">
                Add</Button
            >
        </div>
    </form>
</template>
