<script setup lang="ts">
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import Header from "@/components/Header.vue";
import MultiDelete from "@/components/MultiDelete.vue";
import Pagination from "@/components/Pagination.vue";
import SearchField from "@/components/SearchField.vue";
import TableLoader from "@/components/TableLoader.vue";
import EditorjsRender from "@/editorjs/EditorjsRender.vue";
import { useAuthStore } from "@/store/useAuthStore";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import EyeSvg from "@/svgs/EyeSvg.vue";
import PlaceholderSvg from "@/svgs/PlaceholderSvg.vue";
import { createToaster } from "@/toast";
import { computed } from "@vue/reactivity";
import { useDebounceFn } from "@vueuse/core";
import { AxiosError, AxiosResponse } from "axios";
import { onMounted, ref, watch } from "vue";
import { useRouter } from "vue-router";
import Api from "@/services/Api.ts";

const toast = createToaster();
const postCategories = ref<Array<any>>([]);
const loading = ref(true);
const showDeleteModal = ref(false);
const deleteSlug = ref("");
const authStore = useAuthStore();
const router = useRouter();
const domain = authStore.user.domain;

onMounted(() => {
    fetchPostCategories();
});
const debounceFn = useDebounceFn(() => {
    fetchPostCategories();
}, 500);
const fetchPostCategories = (): void => {
    Api()
        .get("/post-categories", { params: filters.value })
        .then((response: AxiosResponse) => {
            if (response.data.data.length < 1 && filters.value.page > 1) {
                filters.value.page = filters.value.page - 1;
            } else {
                postCategories.value = response.data;
            }
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        })
        .finally(() => {
            loading.value = false;
        });
};

const deletePostCategories = (slug: string): void => {
    Api()
        .delete(`/post-categories/${slug}`)
        .then((response: AxiosResponse) => {
            toast.success("Deleted successfully");
            fetchPostCategories();
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
};

const toggleDeleteModal = (slug: string): void => {
    showDeleteModal.value = !showDeleteModal.value;
    deleteSlug.value = slug;
};

const confirmDelete = (): void => {
    showDeleteModal.value = false;
    if (checkedPostCategories.value.length > 0) {
        deleteSelected();
        checkedPostCategories.value = [];
    } else {
        deletePostCategories(deleteSlug.value);
    }
};

const deleteSelected = (): void => {
    Api()
        .post("/delete-selected-post-categories", {
            post_category_slugs: checkedPostCategories.value,
        })
        .then(() => {
            fetchPostCategories();
            toast.success("Deleted successfully");
        })
        .catch((error) => {
            toast.error("Unable to delete");
        });
};

const cancelDelete = (): void => {
    showDeleteModal.value = false;
};

const cancelDeleteSelected = () => {
    checkedPostCategories.value = [];
    isAllSelected.value = false;
};

const isAllSelected = ref(false);

const checkedPostCategories = ref([]);

const checkAllPostCategories = () => {
    isAllSelected.value = !isAllSelected.value;

    if (isAllSelected.value == true) {
        checkedPostCategories.value = postCategories.value.data.map(
            (postCategory) => postCategory.slug,
        );
    } else {
        checkedPostCategories.value = [];
    }
};

const isAllChecked = computed(() => {
    return (
        checkedPostCategories.value.length === postCategories.value.data.length
    );
});

function addPostCategory() {
    router.push({
        name: "post-category-create",
    });
}

const filters = ref({
    perPage: 10,
    page: 1,
});
watch(
    filters,
    () => {
        debounceFn();
    },
    {
        deep: true,
    },
);

function paginationData(pagination_param, page_no) {
    switch (pagination_param) {
        case "prev":
            filters.value.page = filters.value.page - 1;
            break;
        case "page":
            filters.value.page = page_no;
            break;
        case "next":
            filters.value.page = filters.value.page + 1;
            break;
        default:
            break;
    }
}
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="flex items-center justify-between">
                        <h2
                            class="inline-flex text-3xl text-base-90 items-center gap-2"
                        >
                            Categories
                        </h2>

                        <div class="flex justify-center items-center gap-3">
                            <SearchField class="max-w-[320px]" />

                            <Button
                                classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                                v-if="postCategories"
                                @click="addPostCategory"
                            >
                                <span class="inline-flex">
                                    <AddSvg />
                                </span>
                                Add New Category
                            </Button>
                        </div>
                    </div>
                    <div class="border-b border-base-30 my-6"></div>
                    <div class="" v-if="loading">
                        <TableLoader />
                    </div>
                    <template v-else>
                        <EmptyCase
                            v-if="postCategories.data.length < 1"
                            title="You don't have any post categories yet"
                        >
                        </EmptyCase>
                        <div
                            class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                            v-else
                        >
                            <table class="w-full rounded-lg">
                                <thead class="w-full">
                                    <tr class="rounded-t-2xl bg-base-10">
                                        <th
                                            class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                        >
                                            <span
                                                class="inline-flex items-center"
                                            >
                                                <input
                                                    class="hidden select-all-checkbox"
                                                    type="checkbox"
                                                    id="checkAllPostCategories"
                                                    :checked="isAllChecked"
                                                    @click="
                                                        checkAllPostCategories
                                                    "
                                                    v-model="isAllSelected"
                                                />
                                                <label
                                                    for="checkAllPostCategories"
                                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                ></label>
                                            </span>

                                            <span
                                                class="align-middle inline-flex items-center gap-1"
                                                >Title
                                                <span
                                                    class="inline-block transition-all"
                                                >
                                                    <ArrowDownSvg />
                                                </span>
                                            </span>
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Description
                                        </th>

                                        <th
                                            class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            URL
                                        </th>

                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm text-center"
                                        >
                                            Posts
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <template
                                        v-for="(
                                            postCategory, index
                                        ) in postCategories.data"
                                        :key="index"
                                    >
                                        <tr
                                            class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                        >
                                            <td
                                                class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle"
                                            >
                                                <span
                                                    class="mr-3 inline-block absolute top-2/4 -translate-y-2/4"
                                                >
                                                    <span
                                                        class="inline-flex items-center"
                                                    >
                                                        <input
                                                            class="hidden simple-checkbox"
                                                            type="checkbox"
                                                            :id="
                                                                postCategory.slug
                                                            "
                                                            :value="
                                                                postCategory.slug
                                                            "
                                                            v-model="
                                                                checkedPostCategories
                                                            "
                                                        />
                                                        <label
                                                            :for="
                                                                postCategory.slug
                                                            "
                                                            class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                        ></label>
                                                    </span>
                                                </span>
                                                <span
                                                    class="align-middle pl-8 inline-block mr-3"
                                                >
                                                    <img
                                                        v-if="
                                                            postCategory.image
                                                        "
                                                        :src="
                                                            postCategory.image
                                                        "
                                                        alt="Destination image"
                                                        class="w-10 h-10 object-cover rounded-lg"
                                                    />

                                                    <PlaceholderSvg
                                                        v-else
                                                        class="w-10 h-10 rounded-lg"
                                                    />
                                                </span>

                                                <span
                                                    class="align-middle inline-block overflow-hidden"
                                                >
                                                    <router-link
                                                        class="line-clamp-1 hover:text-primary-100"
                                                        :to="{
                                                            name: 'update-post-category',
                                                            params: {
                                                                slug: postCategory.slug,
                                                            },
                                                        }"
                                                    >
                                                        {{
                                                            postCategory.parent_id
                                                                ? "-"
                                                                : ""
                                                        }}{{
                                                            postCategory.title
                                                        }}
                                                    </router-link>
                                                </span>
                                            </td>

                                            <td class="px-6 py-4 text-sm">
                                                <span class="line-clamp-2">
                                                    <editorjs-render
                                                        v-if="
                                                            postCategory.description &&
                                                            postCategory
                                                                .description
                                                                .blocks &&
                                                            postCategory
                                                                .description
                                                                .blocks.length >
                                                                0
                                                        "
                                                        :blocks="[
                                                            postCategory
                                                                .description
                                                                .blocks[0],
                                                        ]"
                                                    />
                                                </span>
                                            </td>

                                            <td class="px-6 py-4 text-sm">
                                                <span class="inline-block">
                                                    {{ postCategory.slug }}
                                                </span>
                                            </td>

                                            <td
                                                class="px-6 py-4 text-sm text-center tablet-md:min-w-[200px]"
                                            >
                                                {{
                                                    postCategory.posts_count > 0
                                                        ? postCategory.posts_count
                                                        : "-"
                                                }}
                                            </td>
                                            <td
                                                class="px-6 py-4 whitespace-nowrap"
                                            >
                                                <span class="space-x-6">
                                                    <a
                                                        class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                                        :href="`${authStore.user.agency_domain}/category/${postCategory.slug}/`"
                                                    >
                                                        <EyeSvg />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Preview
                                                        </span>
                                                    </a>
                                                    <router-link
                                                        class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                                        :to="{
                                                            name: 'update-post-category',
                                                            params: {
                                                                slug: postCategory.slug,
                                                            },
                                                        }"
                                                    >
                                                        <EditSvg />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Edit
                                                        </span>
                                                    </router-link>

                                                    <span
                                                        class="inline-block relative group text-base-50 hover:text-alert-red cursor-pointer"
                                                        @click="
                                                            toggleDeleteModal(
                                                                postCategory.slug,
                                                            )
                                                        "
                                                    >
                                                        <DeleteSvg />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Delete
                                                        </span>
                                                    </span>
                                                </span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                                <DeleteModal
                                    v-if="showDeleteModal"
                                    @confirmDelete="confirmDelete"
                                    @cancelDelete="cancelDelete"
                                />

                                <MultiDelete
                                    v-if="checkedPostCategories.length > 0"
                                    :imageIds="checkedPostCategories"
                                    @deleteClicked="toggleDeleteModal"
                                    @deleteCancelled="cancelDeleteSelected"
                                ></MultiDelete>
                            </table>
                        </div>
                        <Pagination
                            v-if="
                                postCategories.meta &&
                                postCategories.meta.total > filters.perPage
                            "
                            :meta="postCategories.meta"
                            :class="'pb-0'"
                            :links="postCategories.links"
                            @buttonClicked="paginationData"
                        ></Pagination>
                    </template>
                </div>
            </section>
        </main>
    </Layout>
</template>
