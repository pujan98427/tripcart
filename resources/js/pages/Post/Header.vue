<script setup lang="ts">
import {onMounted, onUnmounted, ref, watch} from "vue";
import Button from "@/components/Button.vue";
import RankSvg from "@/svgs/RankSvg.vue";
import KidStarSvg from "@/svgs/KidStarSvg.vue";
import UserSvg from "@/svgs/UserSvg.vue";
import CategorySvg from "@/svgs/CategorySvg.vue";
import ValidationError from "@/components/ValidationError.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import ButtonOutlinePrimary from "@/components/ButtonOutlinePrimary.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import DropdownCard from "@/components/DropdownCard.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import axios, {AxiosError, AxiosResponse} from "axios";
import DeleteModal from "@/components/DeleteModal.vue";

const expandDropdown = ref<boolean>(false);

function showDropdown() {
    expandDropdown.value = true;
}
const showDeleteModal = ref(false);
const deleteSlug = ref("");

const emits = defineEmits(["toggleImageModalPost", "removeImageFromGallery", "submit", "toggleSeoModal"]);

const toggleImageModal = () => {
    return emits("toggleImageModalPost");
};

const toggleDeleteModal = (slug: string): void => {
    showDeleteModal.value = !showDeleteModal.value;
    deleteSlug.value = slug;
};

const toggleSeoModal = () => {
    return emits("toggleSeoModal");
};

const removeImageFromGallery = (imageId) => {
    return emits("removeImageFromGallery", imageId);
};

const submit = (published) => {
    return emits("submit", published);
};


const props = defineProps<{
    selectedImage?: object,
    formData?: object,
    validationErrors?: object,
    btnText?: string
    createMode?: boolean
    postUrl?: string
}>();

const emitAfterClickOutside = (event) => {
    if (
        !event.target.closest(".postSetting") &&
        !event.target.closest(".postSettingIcon") &&
        !event.target.closest(".post-image-modal")
    ) {
        expandDropdown.value = false;
    }
};
const cancelDelete = (): void => {
    showDeleteModal.value = false;
};
const confirmDelete = (): void => {
    showDeleteModal.value = false;
    deletePost(deleteSlug.value);

};

const deletePost = (slug: string): void => {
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

onMounted(() => {
    fetchParentData();
    window.addEventListener("click", emitAfterClickOutside, false);
});

onUnmounted(() => {
    window.removeEventListener("click", emitAfterClickOutside, false);
});

const postCategories = ref();
const authors = ref();

const fetchParentData = () => {
    axios
        .post("/api/v1/post/get-parent-data")
        .then((response: AxiosResponse) => {
            postCategories.value = response.data.data.postCategories;
            authors.value = response.data.data.authors;
            props.formData.author_id = response.data.data.author_id;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
};


</script>

<template>
    <div
        class="flex items-center justify-between px-8 py-4 sticky top-0 z-[99999] border-b"
    >
        <router-link
            :to="{ name: 'post' }"
            class="flex items-center gap-3 text-base-100 hover:text-primary-100">
                <span class="bg-[#F1F1F1]   p-3 rounded-xl ">
                    <ArrowLeftSvg/>
                </span>
            <strong class="font-semibold">Go Back</strong>
        </router-link>


        <div class="flex items-center justify-end gap-4">
            <a
                :href="postUrl"
                target="_blank"
               class="text-base-100 hover:text-primary-100"
            >
                <PreviewSvg />
            </a>
            <button
                v-if="!createMode"
                @click.prevent="toggleSeoModal"
                class="bg-[#ED807F] hover:bg-[#FF6F6D] rounded-lg inline-flex items-center gap-2 hover:bg-[] text-white px-6 py-[6px]"
            >
                <span>
                    <RankSvg/>
                </span>
                SEO
            </button>
            <ButtonOutlinePrimary
                classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                @click="submit(false)"
            >
                Draft
            </ButtonOutlinePrimary>
            <Button
                classes="py-[11px]  inline-flex   px-6  text-sm"
                @click="submit(true)"
            >
                {{ btnText }}
            </Button>
            <span
                class="border-l border-base-30 pl-4 relative"
                @click="showDropdown"
            >
                <span
                    class="text-base-50 postSettingIcon cursor-pointer"
                    :class="expandDropdown ? 'text-primary-100' : ''"
                >
                    <SettingSvg/>
                </span>
                <transition
                    enter-active-class="transition ease-out duration-100"
                    enter-from-class="transform opacity-0 scale-95"
                    enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100"
                    leave-to-class="transform opacity-0 scale-95"
                >
                    <DropdownCard
                        v-if="expandDropdown"
                        :left="true"
                        class="min-w-[295px] postSetting showSetting right-0 z-10 px-4   transition-[max-height] duration-10000 ease-in-out "
                        :class="expandDropdown ? '' : 'hideSetting'"
                    >
                        <div
                            class="post-sidebar"
                        >
                            <fieldset>
                                <label
                                    class="text-sm inline-flex gap-3 font-semibold text-base-100"
                                    for=""
                                >
                                    <KidStarSvg class="text-base-50"/>
                                    Featured image
                                </label>
                                <div class="mt-1" v-if="!props.selectedImage">
                                    <div
                                        class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
                                        @click="toggleImageModal"
                                    >
                                        <span
                                            class="inline-block text-center text-primary-100"
                                        >
                                            <UploadSvg/>
                                        </span>
                                        <p class="text-sm">
                                            <span
                                                class="font-semibold text-primary-100"
                                            >Open Image Gallery</span
                                            >
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-2" v-if="props.selectedImage">
                                    <div
                                        v-if="props.selectedImage"
                                        class="group mx-auto relative max-h-[198px] rounded-lg overflow-hidden"
                                    >
                                        <img
                                            :src="props.selectedImage.path"
                                            class="rounded-lg w-full h-full object-cover"
                                        />
                                    </div>
                                    <div
                                        class="mt-4 flex items-center justify-center gap-4"
                                    >
                                        <Button
                                            class="py-[7px] px-6"
                                            @click="toggleImageModal"
                                        >
                                            Replace
                                        </Button>

                                        <button
                                            class="group relative overflow-hidden inline-flex shadow-1 items-center gap-2 rounded-lg border text-alert-red border-base-30 font-medium transition-all hover:bg-alert-red hover:text-white hover:border-alert-red py-[7px] px-6"
                                            type="button"
                                            @click="removeImageFromGallery(props.selectedImage.id)"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </fieldset>
                            <div class="border-b border-base-20 my-4"></div>
                            <fieldset>
                                <label
                                    class="text-sm inline-flex gap-3 font-semibold text-base-100"
                                    for=""
                                >
                                    <CategorySvg class="text-base-50"/>
                                    Categories
                                </label>
                                <v-select
                                    :options="postCategories"
                                    clearable
                                    class=" w-full mt-2 text-sm"
                                    placeholder="select category"
                                    selectOnTab
                                    multiple
                                    v-model="formData.post_category_id"
                                    :reduce="(post_category) => post_category.id"
                                >
                                    <template v-slot:no-options>
                                        <span></span>
                                    </template>
                                </v-select>
                                   <ValidationError
                                       :errors="validationErrors.post_category_id"
                                   />
                            </fieldset>
                            <div class="border-b border-base-20 my-4"></div>
                            <fieldset>
                                <label
                                    class="text-sm inline-flex gap-3 font-semibold text-base-100"
                                    for=""
                                >
                                    <UserSvg class="text-base-50"/>
                                    Author
                                </label>
                                <v-select
                                    :options="authors"
                                    v-model="formData.author_id"
                                    clearable
                                    class=" w-full mt-2 text-sm"
                                    placeholder="select author"
                                    selectOnTab
                                    :reduce="(author) => author.id"
                                >
                                    <template v-slot:no-options>
                                        <span></span>
                                    </template>
                                </v-select>
                            </fieldset>
                         <div v-if="btnText == 'Update'">
                            <div class="border-b border-base-20 my-4"></div>
                            <button

                                class="text-sm inline-flex gap-3 group font-semibold text-base-100 hover:text-alert-red">
                                <DeleteSvg class="text-alert-red"/>
                                Delete
                                <span
                                    class="inline-block relative group text-base-50 hover:text-alert-red cursor-pointer"
                                    @click="toggleDeleteModal(post.slug)"
                                >
                                                    <DeleteSvg class="text-alert-red" />
                                                    <span
                                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                    >
                                                        <span
                                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                        ></span>
                                                        Delete
                                                    </span>
                                                </span>
                            </button>

                         </div>

                        </div>
                    </DropdownCard>
                </transition>
            </span>
        </div>
    </div>
    <DeleteModal
        v-if="showDeleteModal"
        @confirmDelete="confirmDelete"
        @cancelDelete="cancelDelete"
    />
</template>

<style scoped>

.showSetting {

    max-height: 1500px !important;
    transition: max-height 200ms ease-in-out;
    animation-iteration-count: infinite;
    animation-direction: alternate;
}

.hideSetting {
    animation: 200ms ease 0s 1 normal none running cySQeB;
    max-height: 0 !important;
    transition: max-height 200ms ease-in-out;
    animation-iteration-count: infinite;
    animation-direction: alternate;
}

</style>
