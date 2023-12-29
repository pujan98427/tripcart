<script setup lang="ts">
import Button from '@/components/Button.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import Header from '@/components/Header.vue';
import Input from '@/components/Input.vue';
import ValidationError from '@/components/ValidationError.vue';
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import { createToaster } from '@/toast';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { onMounted, ref } from 'vue';
const toast = createToaster();
interface difficultyLevelDataInterface {
    title?: string;
    slug?: string;
    icon?: string;
    description?: string;
}

interface validationErrorInterface {
    title: Array<string>;
    slug: Array<string>;
    icon: Array<string>;
    description: Array<string>;
}

const difficultyLevelDatas = ref<Array<difficultyLevelDataInterface>>([]);

interface DifficultyError {
    name?: Array<string>;
    icon?: Array<string>;
    description?: Array<string>;
}
const difficultyError = ref<Array<DifficultyError>>([]);
/**
 * Infos error method
 */
function errorMessage(index: number, field: string): Array<string | null> {
    if (difficultyError.value[`difficulty_levels.${index}.${field}`]) {
        return difficultyError.value[`difficulty_levels.${index}.${field}`];
    }
    return [];
}

onMounted(() => {
    fetchDifficulyLevels();
});

const fetchDifficulyLevels = (): void => {
    axios
        .get('/api/v1/difficulty-levels')
        .then((response) => {
            difficultyLevelDatas.value = response.data.data;
        })
        .catch((error) => {
            console.log(error.data);
        });
};

const deleteDifficultyLevel = (index, slug = null): void => {
    difficultyLevelDatas.value.splice(index, 1);
    if (slug) {
        axios
            .delete(`/api/v1/difficulty-levels/${slug}`)
            .then((response: AxiosResponse) => {
                toast.success('Difficulty Level deleted successfully');
            })
            .catch((error: AxiosError) => {
                difficultyError.value = error.response.data.errors;
                toast.error('Error while deleting Difficulty Level');
            });
    }
};
const storeDifficultyLevel = (formData): void => {
    difficultyError.value = [];
    axios
        .post(`/api/v1/difficulty-levels`, {
            difficulty_levels: difficultyLevelDatas.value,
        })
        .then((response: AxiosResponse) => {
            toast.success('Difficulty Level saved successfully');
        })
        .catch((error: AxiosError) => {
            difficultyError.value = error.response.data.errors;
            toast.error('Error while storing Difficulty Level');
        });
};
const addDifficultyLevel = (): void => {
    difficultyLevelDatas.value.push({
        title: '',
        slug: '',
        icon: '',
        description: '',
    });
};
</script>
<template>
    <Layout>
        <main class="flex h-full relative">
            <AsideMenu />
            <div class="flex-1 h-full">
                <Header class="border-l border-[#f4f4f4] justify-end" />
                <section class="p-8 max-w-[1200px] mx-auto">
                    <div class="text-left bg-white p-6 rounded-lg">
                        <h1 class="inline-flex items-center gap-2">
                            Difficulty Level
                        </h1>
                        <div
                            class="text-left mt-8 border border-gray-200 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                            v-if="difficultyLevelDatas.length"
                        >
                            <table
                                class="w-full rounded-lg border-collapse table-fixed"
                            >
                                <thead class="w-full">
                                    <tr class="rounded-t-2xl bg-gray-25">
                                        <th
                                            class="px-6 py-3 rounded-t-2xl border-b text-left border-gray-200 text-base-70 font-normal text-xs"
                                        >
                                            Level
                                        </th>
                                        <th
                                            class="px-6 py-3 rounded-t-2xl border-b text-left border-gray-200 text-base-70 font-normal text-xs"
                                        >
                                            Icon
                                        </th>
                                        <th
                                            class="px-6 py-3 rounded-t-2xl border-b text-left border-gray-200 text-base-70 font-normal text-xs"
                                        >
                                            Description
                                        </th>

                                        <th
                                            class="px-6 py-3 border-b rounded-t-2xl border-gray-200 text-base-70 font-normal text-xs text-center"
                                        >
                                            Action
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <template
                                        v-for="(
                                            difficultyLevel, index
                                        ) in difficultyLevelDatas"
                                        :key="index"
                                    >
                                        <tr
                                            class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                        >
                                            <td
                                                class="px-6 py-4 relative font-medium text-sm text-base-500 text-left align-middle"
                                            >
                                                <Input
                                                    type="text"
                                                    class="rounded-tl-[0] flex-1 rounded-bl-[0]"
                                                    placeholder="Enter info text"
                                                    v-model="
                                                        difficultyLevel.title
                                                    "
                                                />
                                                <ValidationError
                                                    :errors="
                                                        errorMessage(
                                                            index,
                                                            'title',
                                                        )
                                                    "
                                                />
                                            </td>

                                            <td class="px-6 py-4 text-sm">
                                                <select
                                                    v-model="
                                                        difficultyLevel.icon
                                                    "
                                                >
                                                    <option value="easy-icon">
                                                        Easy
                                                    </option>
                                                    <option value="medium-icon">
                                                        Medium
                                                    </option>
                                                    <option value="hard-icon">
                                                        Hard
                                                    </option>
                                                    <option
                                                        value="challenging-icon"
                                                    >
                                                        Challenging
                                                    </option>
                                                </select>
                                                <ValidationError
                                                    :errors="
                                                        errorMessage(
                                                            index,
                                                            'icon',
                                                        )
                                                    "
                                                />
                                            </td>
                                            <td class="px-6 py-4 text-sm">
                                                <textarea
                                                    v-model="
                                                        difficultyLevel.description
                                                    "
                                                ></textarea>
                                                <ValidationError
                                                    :errors="
                                                        errorMessage(
                                                            index,
                                                            'description',
                                                        )
                                                    "
                                                />
                                            </td>

                                            <td
                                                class="px-6 py-4 text-center whitespace-nowrap"
                                            >
                                                <span class="space-x-6">
                                                    <span
                                                        class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                                        @click="
                                                            deleteDifficultyLevel(
                                                                index,
                                                                difficultyLevel.slug,
                                                            )
                                                        "
                                                    >
                                                        <DeleteSvg />
                                                        <span
                                                            class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-50 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-50"
                                                            ></span>
                                                            Delete
                                                        </span>
                                                    </span>
                                                </span>
                                            </td>
                                        </tr>
                                    </template>
                                    <ButtonOutline
                                        classes="py-[11px] gap-2 inline-flex  px-6 m-6  text-sm"
                                        @click="addDifficultyLevel"
                                    >
                                        <span class="inline-flex">
                                            <AddSvg />
                                        </span>
                                        Add Difficulty Level
                                    </ButtonOutline>
                                </tbody>
                            </table>
                        </div>
                        <Button
                            classes="py-[7px] px-6 mt-8"
                            @click="storeDifficultyLevel"
                        >
                            Save
                        </Button>
                    </div>
                </section>
            </div>
        </main>
    </Layout>
</template>
