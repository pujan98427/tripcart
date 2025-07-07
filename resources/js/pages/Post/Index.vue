<script lang="ts" setup>
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import Layout from "@/layouts/Layout.vue";
import { useAuthStore } from "@/store/useAuthStore";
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
import { useDebounceFn } from "@vueuse/core";
import MultiDelete from "@/components/MultiDelete.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import { createToaster } from "@/toast";
import { computed } from "@vue/reactivity";
import { useRouter } from "vue-router";
import EmptyCase from "@/components/EmptyCase.vue";
import SelectField from "@/components/SelectField.vue";
import Api from "@/services/Api.ts";
import PreviewLink from "@/components/PreviewLink.vue";
import {
    copyPost,
    deleteMultiplePost,
    deleteSinglePost,
    getAllPosts,
    getPostCategoryList,
} from "@/services/post";
import { getSeoData } from "@/services/seo";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import SmallStarSvg from "@/svgs/SmallStarSvg.vue";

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
    fetchCategories();
});
const debounceFn = useDebounceFn(() => {
    loading.value = true;
    fetchPosts();
}, 500);
const fetchPosts = async () => {
    try {
        loading.value = true;
        const response = await getAllPosts({ params: filters.value });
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
    } catch (error) {
        toast.error(error.response.data.message);
    } finally {
        loading.value = false;
        if (
            posts.value.data?.length < 1 &&
            filters.value.search_post.length > 0
        ) {
            emptyMessage.value.title = `${filters.value.search_post} doesn't exist`;
        }
    }
};

const deletePost = async (slug: string): void => {
    try {
        const response = await deleteSinglePost(slug);
        toast.success("Deleted successfully");
        await fetchPosts();
    } catch (error) {
        toast.error(error.response.data.message);
    }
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
        deletePost(deleteSlug.value);
    }
};

const deleteSelected = async (): void => {
    try {
        const response = await deleteMultiplePost({
            post_slugs: checkedPosts.value,
        });
        await fetchPosts();
        toast.success("Deleted successfully");
    } catch (e) {
        toast.error("Unable to delete");
    }
};

const cancelDelete = (): void => {
    showDeleteModal.value = false;
};

const clonePost = async (slug): void => {
    try {
        await copyPost({ slug });
        await fetchPosts();
        toast.success("Post Duplicated Successfully.");
    } catch (e) {
        toast.error("Can not clone contact system admin");
    }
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
    search_status: null,
    search_category: null,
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

const statusOptions = [
    {
        value: null,
        label: "All",
    },
    {
        value: "published",
        label: "Published",
    },
    {
        value: "draft",
        label: "Draft",
    },
];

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
const fetchSeo = async (): void => {
    try {
        const response = await getSeoData();
        seoData.value = response.data.data;
    } catch (e) {
        console.log(e.message);
    }
};

const categories = ref([]);

const fetchCategories = async (): void => {
    try {
        const response = await getPostCategoryList();
        categories.value = response.data.data.postCategories;
    } catch (e) {
        console.log(e.message);
    }
};
</script>
<template>
    <Layout>
        <Heading />
        <aside-menu />
        <main class="pl-[282px] bg-white min-h-full">
            <section class="max-w-[1139px] p-8 pr-16 laptop-md:pr-[80px] bg-white mx-auto">
                <div class="flex items-center justify-between">
                    <h2
                        class="inline-flex text-3xl text-base-90 items-center gap-2"
                    >
                        Posts
                        <span
                            class="text-[12px] inline-block text-white bg-alert-green font-medium px-3 py-0.5 rounded-2xl capitalize whitespace-nowrap"
                        >
                            {{ posts.meta?.total }}
                        </span>
                    </h2>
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
                <div class="border-t border-base-30 my-6"></div>
                <div class="flex items-center justify-between flex-wrap">
                    <div
                        class="flex items-center rounded border border-base-30 overflow-hidden"
                    >
                        <label
                            v-for="(option, index) in statusOptions"
                            :key="option.value"
                            class="flex-1 cursor-pointer border-r border-base-30 last:border-r-0"
                        >
                            <input
                                type="radio"
                                :value="option.value"
                                name="upcoming-tours-filter"
                                :checked="index === 0"
                                class="sr-only peer"
                                v-model="filters.search_status"
                            />
                            <span
                                class="flex items-center text-center min-h-11 py-2.5 px-4 text-sm font-semibold whitespace-nowrap text-base-70 bg-white peer-checked:bg-base-20 peer-checked:text-base-100 peer-hover:bg-base-20 peer-hover:text-base-100 peer-focus:ring-2 peer-focus-visible:ring-primary-100 transition-colors"
                            >
                                {{ option.label }}
                            </span>
                        </label>
                    </div>

                    <fieldset class="grow max-w-[192px]">
                        <label class="sr-only">Category</label>
                        <SelectField
                            :lists="categories"
                            v-model="filters.search_category"
                            valueKey="value"
                            nameKey="label"
                            class="font-medium"
                            listClass="font-medium"
                        />
                    </fieldset>
                </div>

                <div class="-mt-6" v-if="loading">
                    <TableLoader />
                </div>
                <template v-else>
                    <EmptyCase
                        v-if="posts.data?.length < 1 && !loading"
                        :title="emptyMessage.title"
                    >
                    </EmptyCase>
                    <div
                        class="text-left bg-white border border-base-20 rounded-lg small-v-scroll max-[1366px]:overflow-x-auto max-[1366px]:overflow-y-hidden mt-4"
                        v-else
                    >
                        <table class="w-full rounded-lg">
                            <thead class="w-full">
                                <tr class="rounded-t-2xl bg-base-10">
                                    <th
                                        class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                    >
                                        <span class="inline-flex items-center">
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

                                        <span class="">Title </span>
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm text-center"
                                    >
                                        Status
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                                    >
                                        Date Added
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
                                    v-for="(post, index) in posts.data"
                                    :key="index"
                                >
                                    <tr
                                        class="odd:bg-base-150 relative rounded-2xl border-b border-base-20 last:border-b-0 even:bg-base-10"
                                    >
                                        <td
                                            class="px-6 py-4 tablet-md:min-w-[500px]  tablet-md:max-w-[400px]  font-medium text-sm text-base-100 text-left align-middle"
                                        >
                                        <span
                                                   v-if="post.is_sticky"
                                                    class="inline-flex  absolute top-0 left-0 before:content-[''] before:absolute before:-top-[13px] before:-right-[6px] before:border-alert-yellow  before:border-transparent rotate-[45deg] before:border-r-alert-yellow before:border-[20px] before:-z-10 text-white"
                                                >
                                                    <span
                                                        class="relative top-0 left-[3.5px]"
                                                    >
                                                        <SmallStarSvg
                                                        />
                                                    </span>
                                                </span>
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
                                                        v-model="checkedPosts"
                                                    />
                                                    <label
                                                        :for="post.slug"
                                                        class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                    ></label>
                                                </span>
                                            </span>

                                            <span class="inline-block pl-8">
                                                <router-link
                                                    :to="{
                                                        name: 'update-post',
                                                        params: {
                                                            slug: post.slug,
                                                        },
                                                    }"
                                                    class="hover:text-primary-100 cursor-pointer"
                                                >
                                                    {{ post.title }}
                                                </router-link>
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 text-center">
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
                                        <td class="px-6 py-4 text-sm text-base-70">
                                            <span class="whitespace-nowrap">
                                                {{ post.created_at }}
                                            </span>
                                        </td>

                                        <td
                                            class="px-6 py-4 whitespace-nowrap"
                                        >
                                            <span class="space-x-4">
                                                <PreviewLink
                                                    :url="`${authStore.user.agency_domain}/${post.published ? '' : 'preview/'}${post.slug}/`"
                                                />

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
                                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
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
                                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                    >
                                                        <span
                                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                        ></span>
                                                        Duplicate
                                                    </span>
                                                </span>

                                                <span
                                                    class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                    @click="
                                                        toggleDeleteModal(
                                                            post.slug,
                                                        )
                                                    "
                                                >
                                                    <DeleteSvg />
                                                    <span
                                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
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
                <div class="flex items-center justify-between flex-wrap">
                    <fieldset
                        class="flex items-center gap-2 pt-5 flex-shrink-0"
                        v-if="posts.data?.length >= 1 && !loading"
                    >
                        <label class="text-sm block text-base-100 font-medium"
                            >Rows per page</label
                        >
                        <SelectField
                            :lists="[
                                {
                                    value: 10,
                                    label: '10',
                                },
                                {
                                    value: 20,
                                    label: '20',
                                },
                                {
                                    value: 50,
                                    label: '50',
                                },
                                {
                                    value: 100,
                                    label: '100',
                                },
                            ]"
                            :top="true"
                            v-model="filters.perPage"
                            valueKey="value"
                            nameKey="label"
                            class="min-w-[88px]"
                            buttonClass="flex items-center h-[40px] bg-white border border-dark text-base-100 sm:text-sm pl-4 pr-10"
                        />
                        <span class="text-base-100 text-sm font-medium ml-2">
                            <span class="font-bold">
                                {{ posts.meta?.from }} -
                                {{ posts.meta?.to }}
                            </span>
                            of {{ posts.meta?.total }}
                        </span>
                    </fieldset>
                    <Pagination
                        v-if="posts.meta && posts.meta.total > filters.perPage"
                        :meta="posts.meta"
                        :class="'pb-0'"
                        :links="posts.links"
                        @buttonClicked="paginationData"
                    ></Pagination>
                </div>
            </section>
        </main>
    </Layout>
</template>
<style lang="scss" scoped></style>
