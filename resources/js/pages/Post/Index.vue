<script lang="ts" setup>
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import layout from "@/layouts/Layout.vue";
import { useAuthStore } from "@/store/useAuthStore.js";
import Heading from "@/components/Header.vue";
import asideMenu from "@/layouts/aside/AsideMenu.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import CopySvg from "@/svgs/CopySvg.vue";
import TableLoader from "@/components/TableLoader.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import SearchField from "@/components/SearchField.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import { onMounted, ref, watch } from "vue";
import EyeSvg from "@/svgs/EyeSvg.vue";
import Pagination from "@/components/Pagination.vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { useDebounceFn } from "@vueuse/core";
import MultiDelete from "@/components/MultiDelete.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import { createToaster } from "@/toast";
import { computed } from "@vue/reactivity";
import { useRouter } from "vue-router";
import EmptyCase from "@/components/EmptyCase.vue";

const showDeleteModal = ref(false);
const deleteSlug = ref("");
const loading = ref(true);
const posts = ref<Array<any>>([]);
const toast = createToaster();
const router = useRouter();
const emptyMessage = ref({
    title: "No posts available",
});
const authStore = useAuthStore();
const seoData = ref<Array<any>>([]);
onMounted(() => {
    fetchPosts();
    fetchSeo();
});
const debounceFn = useDebounceFn(() => {
    fetchPosts();
}, 500);
const fetchPosts = (): void => {
    axios
        .get("/api/v1/posts", { params: filters.value })
        .then((response: AxiosResponse) => {
            // if (response.data.data.length < 1 && filters.value.page > 1) {
            //     filters.value.page = filters.value.page - 1;
            // } else {
            //     posts.value = response.data;
            // }
            posts.value = response.data;

            if (
                filters.value.page != 1 &&
                response.data.data.length < 1 &&
                filters.value.search_post.length > 0
            ) {
                loading.value = true;
                filters.value.page = 1;
            } else {
                filters.value.page = response.data.meta.current_page;
                loading.value = false;
            }
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        })
        .finally(() => {
            loading.value = false;
            if (
                posts.value.data.length < 1 &&
                filters.value.search_post.length > 0
            ) {
                emptyMessage.value.title = `${filters.value.search_post} doesn't exist`;
            }
        });
};

const deletePostCategories = (slug: string): void => {
    axios
        .delete(`/api/v1/posts/${slug}`)
        .then((response: AxiosResponse) => {
            toast.success("Deleted successfully");
            fetchPosts();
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
    if (checkedPosts.value.length > 0) {
        deleteSelected();
        checkedPosts.value = [];
    } else {
        deletePostCategories(deleteSlug.value);
    }
};

const deleteSelected = (): void => {
    axios
        .post("/api/v1/delete-selected-posts", {
            post_slugs: checkedPosts.value,
        })
        .then(() => {
            fetchPosts();
            toast.success("Deleted successfully");
        })
        .catch((error) => {
            toast.error("Unable to delete");
        });
};

const cancelDelete = (): void => {
    showDeleteModal.value = false;
};

const clonePost = (slug): void => {
    axios
        .post("/api/v1/post/clone", { slug })
        .then(() => {
            fetchPosts();
            toast.success("Cloned successfully");
        })
        .catch(() => {
            toast.error("Can not clone contact system admin");
        });
};

const cancelDeleteSelected = () => {
    checkedPosts.value = [];
    isAllSelected.value = false;
};

const isAllSelected = ref(false);

const checkedPosts = ref([]);

const checkAllPosts = () => {
    isAllSelected.value = !isAllSelected.value;

    if (isAllSelected.value == true) {
        checkedPosts.value = posts.value.data.map((post) => post.slug);
    } else {
        checkedPosts.value = [];
    }
};

const isAllChecked = computed(() => {
    return checkedPosts.value.length === posts.value.data?.length;
});

function addPost() {
    router.push({
        name: "post-create",
    });
}

const filters = ref({
    perPage: 10,
    page: 1,
    search_post: "",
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
const fetchSeo = (): void => {
    axios
        .get("/api/v1/get-seo")
        .then((response) => {
            seoData.value = response.data.data;
        })
        .catch((error) => {});
};
</script>
<template>
    <layout>
        <Heading />
        <main>
            <aside-menu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="flex items-center justify-between">
                        <h2 class="text-3xl text-base-90">Posts</h2>

                        <div class="flex justify-center items-center gap-3">
                            <SearchField
                                class="max-w-[320px]"
                                v-model="filters.search_post"
                            />

                            <router-link
                                :to="{ name: 'post-create' }"
                                class="group relative overflow-hidden rounded border font-medium transition-all text-white border-primary-100 bg-primary-100 hover:bg-white hover:text-primary-100 hover:border-primary-100 py-[11px] gap-2 inline-flex px-6 text-sm"
                            >
                                <span class="inline-flex" @click="addPost">
                                    <AddSvg />
                                </span>
                                Add New Post
                            </router-link>
                        </div>
                    </div>
                    <div class="border-b border-base-30 my-6"></div>
                    <div class="mt-8" v-if="loading">
                        <TableLoader />
                    </div>
                    <template v-else>
                        <EmptyCase
                            v-if="posts.data?.length < 1 && !loading"
                            :title="emptyMessage.title"
                        >
                        </EmptyCase>
                        <div
                            class="text-left bg-white border border-base-20 rounded-lg small-v-scroll max-[1366px]:overflow-x-auto max-[1366px]:overflow-y-hidden"
                            v-else
                        >
                            <table class="w-full rounded-lg">
                                <thead class="w-full">
                                    <tr class="rounded-t-2xl bg-base-10">
                                        <th
                                            class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-xs"
                                        >
                                            <span
                                                class="inline-flex items-center"
                                            >
                                                <input
                                                    class="hidden select-all-checkbox"
                                                    type="checkbox"
                                                    id="checkAllPosts"
                                                    :checked="isAllChecked"
                                                    @click="checkAllPosts"
                                                    v-model="isAllSelected"
                                                />
                                                <label
                                                    for="checkAllPosts"
                                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                ></label>
                                            </span>

                                            <span
                                                class="inline-flex items-center gap-1"
                                                >Title
                                                <span
                                                    class="inline-block transition-all"
                                                >
                                                    <ArrowDownSvg />
                                                </span>
                                            </span>
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-xs"
                                        >
                                            Status
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-xs"
                                        >
                                            Date Added
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 text-center font-medium text-xs"
                                        >
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <template
                                        v-for="(post, index) in posts.data"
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
                                                            :id="post.slug"
                                                            :value="post.slug"
                                                            v-model="
                                                                checkedPosts
                                                            "
                                                        />
                                                        <label
                                                            :for="post.slug"
                                                            class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                        ></label>
                                                    </span>
                                                </span>

                                                <span
                                                    class="inline-block overflow-hidden pl-8"
                                                >
                                                    <router-link
                                                        :to="{
                                                            name: 'update-post',
                                                            params: {
                                                                slug: post.slug,
                                                            },
                                                        }"
                                                        class="line-clamp-1 hover:text-primary-100 cursor-pointer"
                                                    >
                                                        {{ post.title }}
                                                    </router-link>
                                                </span>
                                            </td>

                                            <td class="px-6 py-4 text-sm">
                                                <span
                                                    v-if="post.published"
                                                    class="inline-block text-xs font-medium px-3 py-0.5 rounded-2xl capitalize text-alert-green bg-[#E6F5EE]"
                                                    >Published</span
                                                >
                                                <span
                                                    v-else
                                                    class="inline-block text-xs text-[#F79009] font-medium px-3 py-0.5 rounded-2xl capitalize bg-[#FFF6EB]"
                                                    >Draft</span
                                                >
                                            </td>
                                            <td class="px-6 py-4 text-sm">
                                                <span class="whitespace-nowrap">
                                                    {{ post.created_at }}
                                                </span>
                                            </td>

                                            <td
                                                class="px-6 py-4 text-center whitespace-nowrap"
                                            >
                                                <span class="space-x-4">
                                                    <a
                                                        :href="`${authStore.user.agency_domain}/${post.slug}/`"
                                                        target="_blank"
                                                        class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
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
                                                        :to="{
                                                            name: 'update-post',
                                                            params: {
                                                                slug: post.slug,
                                                            },
                                                        }"
                                                        class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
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
                                                        class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                                        @click="
                                                            clonePost(post.slug)
                                                        "
                                                    >
                                                        <CopySvg />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Duplicate
                                                        </span>
                                                    </span>

                                                    <span
                                                        class="inline-block relative group text-base-50 hover:text-alert-red cursor-pointer"
                                                        @click="
                                                            toggleDeleteModal(
                                                                post.slug,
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
                                    v-if="checkedPosts.length > 0"
                                    :imageIds="checkedPosts"
                                    @deleteClicked="toggleDeleteModal"
                                    @deleteCancelled="cancelDeleteSelected"
                                ></MultiDelete>
                            </table>
                        </div>
                    </template>
                    <div class="mt-8">
                        <Pagination
                            v-if="
                                posts.meta && posts.meta.total > filters.perPage
                            "
                            :meta="posts.meta"
                            :class="'pb-0'"
                            :links="posts.links"
                            @buttonClicked="paginationData"
                        ></Pagination>
                    </div>
                </div>
            </section>
        </main>
    </layout>
</template>
<style lang="scss" scoped></style>
