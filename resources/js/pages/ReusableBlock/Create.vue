<script lang="ts" setup>
import Header from "./Header.vue";
import layout from "@/layouts/Layout.vue";
import { computed, onMounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { debounce } from "lodash";
import { createToaster } from "@/toast";
import { useAuthStore } from "@/store/useAuthStore";
import ValidationError from "@/components/ValidationError.vue";
import ArticleLoader from "@/components/ArticleLoader.vue";
import Api from "@/services/Api.ts";
import PageEditor from "@/components/PageEditor.vue";
import { AxiosError, AxiosResponse } from "axios";
import { useEventBus } from "@/eventBus";
import PreviewLink from "@/components/PreviewLink.vue";
import Editor from "@/components/Editor.vue";
import { getAllTools } from "@/editorjs/editorTools.ts";

const { onEvent, offEvent } = useEventBus();

const slug = ref(null);
const route = useRoute();
const btnText = ref("Publish");
const createMode = ref(true);
const loaded = ref(false);
const submitting = ref(false);
const parentSlug = ref(null);
const router = useRouter();
const toast = createToaster();
const authStore = useAuthStore();
const selectedImage = ref(null);
const showTempPreviewMessage = ref(false);
const tempPreviewMessage = ref("");
const selectedEditorTools = getAllTools(["nestedList"]);

interface FormDataInterface {
    id: number;
    title: string;
    slug: string;
    content: object|string;
    sync_content: boolean;
    published: boolean;
}

interface ValidationErrorsInterface {
    title?: Array<string>;
    slug?: Array<string>;
    content?: Array<string>;
}

const formData = ref<FormDataInterface>({
    id: null,
    title: "",
    slug: "",
    content: {},
    sync_content: true,
    published: false,
});

const validationErrors = ref<ValidationErrorsInterface>(
    <ValidationErrorsInterface>{},
);

onMounted(() => {
    slug.value = route.params.slug;
    if (typeof slug.value != "undefined") {
        fetchReusableBlock(slug.value);
        btnText.value = "Update";
        createMode.value = false;
    } else {
        loaded.value = true;
    }
});

// generate slug from title and skip other characters than alphabets, numbers and hyphen
const generateSlug = (title: string): string => {
    return title
        .trim()
        .toLowerCase()
        .replace(/\s+/g, "-")
        .replace(/[^a-z0-9-]/g, "")
        .replace(/-{2,}/g, "-");
};

watch(
    () => formData.value.title,
    debounce((newTitle) => {
        if (typeof slug.value == "undefined") {
            formData.value.slug = generateSlug(newTitle);
        }
    }, 600),
);

watch(
    () => formData.value.slug,
    debounce((newTitle) => {
        formData.value.slug = generateSlug(newTitle);
    }, 600),
);

const fetchReusableBlock = (slug: string): void => {
    loaded.value = false;
    Api()
        .get(`/reusable-blocks/${slug}`)
        .then((response: AxiosResponse) => {
            formData.value = response.data.data;
            loaded.value = true;
        })
        .catch((error: AxiosError) => {
            /**
             * @ts-expect-error
             */
            toast.error("Unable to fetch data");
        });
};

const createReusableBlock = (): void => {
    submitting.value = true;
    // JSON.stringify the description object if it is not a string
    if (typeof formData.value.content !== "string") {
        formData.value.content = JSON.stringify(formData.value.content);
    }

    Api()
        .post("/reusable-blocks", { ...formData.value })
        .then((response: AxiosResponse) => {
            showTempPreviewMessage.value = true;
            tempPreviewMessage.value = "Reusable Block created successfully";
            setTimeout(() => {
                showTempPreviewMessage.value = false;
            }, 10000);

            router.push({
                name: "update-reusable-block",
                params: { slug: formData.value.slug },
            });
            createMode.value = false;
            slug.value = formData.value.slug;
            fetchReusableBlock(slug.value);
            btnText.value = "Update";
        })
        .catch((error: AxiosError) => {
            if (error.response?.status === 422) {
                // @ts-expect-error
                validationErrors.value = error.response.data.errors;
            }
        })
        .finally(() => {
            submitting.value = false;
        });
};

const updateReusableBlock = (): void => {
    if (formData.value.published) {
        submitting.value = true;
    }
    if (typeof formData.value.content !== "string") {
        formData.value.content = JSON.stringify(formData.value.content);
    }
    Api()
        .put(`/reusable-blocks/${slug.value}`, formData.value)
        .then((response: AxiosResponse) => {
            router.push({
                name: "update-reusable-block",
                params: { slug: formData.value.slug },
            });
            slug.value = formData.value.slug;
            showTempPreviewMessage.value = true;
            tempPreviewMessage.value = "Reusable Block updated successfully";
            setTimeout(() => {
                showTempPreviewMessage.value = false;
            }, 10000);
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            validationErrors.value = error.response.data.errors;
        })
        .finally(() => {
            submitting.value = false;
        });
};

const saveNote = (note) => {
    formData.value.content = note;
};

const submitForm = (publishedVal) => {
    formData.value.published = publishedVal;
    validationErrors.value = [];
    if (typeof route.params.slug != "undefined") {
        updateReusableBlock();
    } else {
        createReusableBlock();
    }
};


</script>
<template>
    <layout>
        <div class="max-w-[1127px] mx-auto px-8" v-if="!loaded">
            <ArticleLoader />
        </div>

        <div v-else class="bg-white min-h-full">
            <Header
                :selectedImage="selectedImage"
                :formData="formData"
                :validationErrors="validationErrors"
                :btnText="btnText"
                :createMode="createMode"
                @submit="submitForm"
                :loading="submitting"
            />
            <main>
                <section class="">
                    <div class="max-w-[1127px] px-8 bg-white mx-auto">
                        <div class="mt-14">
                            <textarea
                                class="text-48 openInput resize-none pageTitle font-semibold placeholder:text-base-50 text-base-100 [field-sizing:content] w-full"
                                v-model="formData.title"
                                cols="50"
                                placeholder="Add title"
                            >
                            </textarea>
                            <ValidationError :errors="validationErrors.title" />

                            <div class="py-14 text-lg">
<!--                                <PageEditor-->
<!--                                    v-if="loaded"-->
<!--                                    :note="formData.content"-->
<!--                                    @save-note="saveNote"-->
<!--                                />-->
                                <Editor
                                    v-if="loaded"
                                    :note="formData.content"
                                    :tools="selectedEditorTools"
                                    :galleryImageTool="true"
                                    :reusableBlock="true"
                                    @save-note="saveNote"
                                />
                                <ValidationError :errors="validationErrors.content" />

                            </div>
                        </div>
                    </div>

                    <div
                        class="fixed bottom-6 right-8 text-white text-sm bg-[#000000d9] rounded-lg py-3 px-6 z-[99999]"
                        v-if="showTempPreviewMessage"
                    >
                        <p class="inline-flex items-center">
                            {{ tempPreviewMessage }}
                        </p>
                    </div>
                </section>
            </main>
        </div>
    </layout>
</template>
<style lang="scss" scoped>
.pageTitle:empty:before {
    content: "Add title";
    color: #7d89af;
}
</style>
