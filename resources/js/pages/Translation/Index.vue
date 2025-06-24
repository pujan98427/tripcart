<script setup lang="ts">
import { onMounted, ref, watch } from "vue";
import Input from "@/components/Input.vue";
import { UpdateProfileValidation } from "@/services/account/types.ts";
import { useAccountStore } from "@/store/account.store.ts";
import TableLoader from "@/components/TableLoader.vue";
import { useAuthStore } from "@/store/useAuthStore";
import { createToaster } from "@/toast";
import { useDebounceFn } from "@vueuse/core";
import vSelect from "vue-select";
import { useRouter } from "vue-router";
import "vue-select/dist/vue-select.css";
import Pagination from "@/components/Pagination.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import SearchField from "@/components/SearchField.vue";
import {
    storeCurrentLanguage,
    getTranslationText,
    storeTranslation,
} from "@/services/account";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Subdued from "@/components/Subdued.vue";

const store = useAccountStore();
const toast = createToaster();
const loading = ref(true);
const pageloading = ref(true);

const companyProfile = ref<Agency>(<Agency>{});
const untranslated = ref([]);
const translated = ref([]);
const translated_page = ref(1);
const untranslated_page = ref(1);
const untranslated_count = ref(0);
const translated_count = ref(0);

const filter = ref({
    search: "",
    perPage: 20,
});

onMounted(async () => {
    retrieveTranslationText(translated_page.value, untranslated_page.value);
    await store.dispatchGetLanguages();
    await store.dispatchGetAgencyProfile();
    companyProfile.value = store.companyProfile;
    pageloading.value = false;
});
const navigation = ref([
    { label: "Untranslated", value: untranslated_count, key: "Untranslated" },
    { label: "Translated", value: translated_count, key: "Translated" },
]);
const currentIntegration = ref(
    navigation.value.find((item) => item.key === "Untranslated"),
);
async function retrieveTranslationText(translated_page, untranslated_page) {
    loading.value = true;
    const response = await getTranslationText(
        translated_page,
        untranslated_page,
        filter.value,
    );
    untranslated.value = response.data.data.untranslatedPaginated;
    translated.value = response.data.data.translatedPaginated;
    untranslated_count.value = untranslated.value.meta.total;
    translated_count.value = translated.value.meta.total;
    loading.value = false;
}

watch(
    () => companyProfile.value.language_id,
    (value) => {
        storeLanguage(value);
    },
);

async function storeLanguage(value) {
    const response = await storeCurrentLanguage({ language_id: value });
    toast.success(response.data.message);
    retrieveTranslationText(
        translated_page.value,
        untranslated_page.value,
        filter.value,
    );
}
function paginationTranslatedData(pagination_param, page_no) {
    switch (pagination_param) {
        case "prev":
            translated_page.value = translated_page.value - 1;
            break;
        case "page":
            translated_page.value = page_no;
            break;
        case "next":
            translated_page.value = translated_page.value + 1;
            break;
        default:
            break;
    }
}
function paginationUntranslatedData(pagination_param, page_no) {
    switch (pagination_param) {
        case "prev":
            untranslated_page.value = untranslated_page.value - 1;
            break;
        case "page":
            untranslated_page.value = page_no;
            break;
        case "next":
            untranslated_page.value = untranslated_page.value + 1;
            break;
        default:
            break;
    }
}

watch(
    untranslated_page,
    () => {
        retrieveTranslationText(translated_page.value, untranslated_page.value);
    },
    {
        deep: true,
    },
);
watch(
    translated_page,
    () => {
        retrieveTranslationText(translated_page.value, untranslated_page.value);
    },
    {
        deep: true,
    },
);
watch(
    filter,
    () => {
        translated_page.value = 1;
        untranslated_page.value = 1;
        retrieveTranslationText(
            translated_page.value,
            untranslated_page.value,
            filter.value,
        );
    },
    {
        deep: true,
    },
);

const updateTranslation = useDebounceFn(async (keyword) => {
    if (!companyProfile.value.language_id) {
        toast.error("Please select language first");
        return;
    }
    const formData = {
        keyword: keyword.keyword,
        translated_value: keyword.translation,
    };
    const response = await storeTranslation(formData);
    toast.success(response.data.message);
}, 500);
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main
            class="pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section class="max-w-[1139px] p-8 pr-16 laptop-md:pr-[80px] bg-white mx-auto">
                <div class="-mt-6" v-if="pageloading">
                    <TableLoader />
                </div>
                <div class="translation" v-else>
                    <h1 class="text-3xl text-base-90">Translation</h1>
                    
                    <Subdued>
                        You can translate the text into your local language
                        here.
                    </Subdued>
                    <div
                        class="border-t border-base-20 my-6 mx-[calc(50%_-_50vw)] w-screen"
                    ></div>
                    <form class="">
                        <div
                            class="flex items-center flex-col md:flex-row gap-4"
                        >
                            <div class="basis-[248px]">
                                <label
                                    for="trip"
                                    class="text-sm font-semibold text-base-100"
                                    >Site Language
                                </label>
                            </div>
                            <div class="flex-1 5">
                                <v-select
                                    class="w-full max-w-[250px] text-sm"
                                    :options="store.languages"
                                    label="name"
                                    :clearable="false"
                                    placeholder="Select language"
                                    v-model="companyProfile.language_id"
                                    :reduce="(language) => language.id"
                                >
                                    <template v-slot:option="option">
                                        <span>{{ option.name }}</span>
                                    </template>
                                    <template v-slot:selected-option="option">
                                        <span>{{ option.name }}</span>
                                    </template>
                                </v-select>
                            </div>
                        </div>

                        <div class="border-t border-base-20 mt-6 mb-2.5"></div>
                        <div
                            class="border-b border-base-20 mb-8 flex items-center justify-between"
                        >
                            <nav
                                aria-label="Tabs"
                                class="-mb-px flex self-end gap-1"
                            >
                                <button
                                    v-for="(item, index) in navigation"
                                    :key="`tab-${index}`"
                                    @click.prevent="currentIntegration = item"
                                    :class="[
                                        currentIntegration.key == item.key
                                            ? 'bg-primary-100 text-white'
                                            : '  hover:bg-primary-100 text-base-80 hover:text-white ',
                                        'inline-flex items-center  rounded-t-md  px-3 py-3.5 text-sm font-medium transition-all duration-300 ease-in-out',
                                    ]"
                                >
                                    {{ item.label }}({{ item.value }})
                                </button>
                            </nav>
                            <SearchField
                                class="max-w-[265px] mb-2.5"
                                v-model="filter.search"
                            />
                        </div>
                        <div class="-mt-6" v-if="loading">
                            <TableLoader />
                        </div>
                        <template v-else>
                            <!-- untranslated -->
                            <div
                                v-if="currentIntegration.key == 'Untranslated'"
                            >
                                <div class="border border-base-30 rounded-lg">
                                    <EmptyCase
                                            v-if="untranslated.data.length < 1"
                                            title="No translations found"
                                        >
                                    </EmptyCase>
                                    <div
                                        v-else
                                        class="px-6 py-2 bg-base-10 rounded-t-lg border-b border-base-30"
                                    >
                                        <span
                                            class="text-sm font-medium text-base-70"
                                            >Text</span
                                        >
                                    </div>
                                    <div
                                        class="[&>*:not(:last-child)]:border-b [&>*:not(:last-child)]:border-base-30"
                                    >
                                        <div
                                            class="flex items-center py-3 px-4"
                                            v-for="(
                                                keyword, index
                                            ) in untranslated.data"
                                        >
                                            <label
                                                class="text-sm font-semibold text-base-100 basis-[536px]"
                                                >{{ keyword.keyword }}</label
                                            >
                                            <Input
                                                type="text"
                                                class="flex-1"
                                                v-model="keyword.translation"
                                                @blur="
                                                    updateTranslation(keyword)
                                                "
                                                placeholder="Your text here..."
                                            />
                                        </div>
                                    </div>
                                </div>
                                <Pagination
                                    v-if="
                                        untranslated.meta &&
                                        untranslated.meta.total > filter.perPage
                                    "
                                    :meta="untranslated.meta"
                                    :class="'pb-0 mt-4 px-0'"
                                    :links="untranslated.links"
                                    @buttonClicked="paginationUntranslatedData"
                                ></Pagination>
                            </div>
                            <!-- untranslated -->
                            <div v-if="currentIntegration.key == 'Translated'">
                                <div class="border border-base-30 rounded-lg">
                                    <EmptyCase
                                            v-if="translated.data.length < 1"
                                            title="No translations found"
                                        >
                                    </EmptyCase>
                                    <div
                                        v-else
                                        class="px-6 py-2 bg-base-10 rounded-t-lg border-b border-base-30"
                                    >
                                        <span
                                            class="text-sm font-medium text-base-70"
                                            >Text</span
                                        >
                                    </div>
                                    <div
                                        class="[&>*:not(:last-child)]:border-b [&>*:not(:last-child)]:border-base-30"
                                    >
                                        <div
                                            class="flex items-center py-3 px-4"
                                            v-for="(
                                                keyword, index
                                            ) in translated.data"
                                        >
                                            <label
                                                class="text-sm font-semibold text-base-100 basis-[536px]"
                                                >{{ keyword.keyword }}</label
                                            >
                                            <Input
                                                type="text"
                                                class="flex-1"
                                                @blur="
                                                    updateTranslation(keyword)
                                                "
                                                v-model="keyword.translation"
                                                placeholder="Your text here..."
                                            />
                                        </div>
                                    </div>
                                </div>
                                <Pagination
                                    v-if="
                                        translated.meta &&
                                        translated.meta.total > filter.perPage
                                    "
                                    :meta="translated.meta"
                                    class="pb-0 mt-4 !px-0"
                                    :links="translated.links"
                                    @buttonClicked="paginationTranslatedData"
                                ></Pagination>
                            </div>
                        </template>
                    </form>
                </div>
            </section>
        </main>
    </Layout>
</template>

<style>
#app:has(.translation) {
    height: 100%;
}
</style>
