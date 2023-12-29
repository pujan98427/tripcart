<script setup lang="ts">
import Header from '@/components/Header.vue';
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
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

const difficultyLevelDatas = ref<Array<difficultyLevelDataInterface>>({
    title: '',
    slug: '',
    icon: '',
    description: '',
});

const validationErrors = ref<validationErrorInterface>({
    title: [],
    slug: [],
    icon: [],
    description: [],
});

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

const updateDifficultyLevel = (slug, formData): void => {
    axios
        .put(`/api/v1/difficulty-levels/${slug}`, formData.value)
        .then((response: AxiosResponse) => {
            toast.success('Difficulty Level updated successfully');
        })
        .catch((error: AxiosError) => {
            validationErrors.value = error.response.data.errors;
            toast.error('Error while updating Difficulty Level');
        });
};
const storeDifficultyLevel = (formData): void => {
    axios
        .post(`/api/v1/difficulty-levels`, formData.value)
        .then((response: AxiosResponse) => {
            toast.success('Difficulty Level stored successfully');
        })
        .catch((error: AxiosError) => {
            validationErrors.value = error.response.data.errors;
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
                    </div>
                </section>
            </div>
        </main>
    </Layout>
</template>
