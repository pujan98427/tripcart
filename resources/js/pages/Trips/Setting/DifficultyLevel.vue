<script setup lang="ts">
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import Header from "@/components/Header.vue";
import Input from "@/components/Input.vue";
import TableLoader from "@/components/TableLoader.vue";
import ValidationError from "@/components/ValidationError.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import ChallengingIconSvg from "@/svgs/ChallengingIconSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import EasyIconSvg from "@/svgs/EasyIconSvg.vue";
import HardIconSvg from "@/svgs/HardIconSvg.vue";
import MediumIconSvg from "@/svgs/MediumIconSvg.vue";
import { createToaster } from "@/toast";
import { onMounted, ref } from "vue";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import {
    getDifficultyLevel,
    removeDifficultyLevel,
    saveDifficultyLevel,
} from "@/services/trip";
import DeleteModal from "@/components/DeleteModal.vue";
const toast = createToaster();
const loading = ref(true);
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
    fetchDifficultyLevels();
});

const fetchDifficultyLevels = async (): void => {
    try {
        const response = await getDifficultyLevel();
        difficultyLevelDatas.value = response.data.data;
    } catch (error) {
        console.log(error.message);
    } finally {
        loading.value = false;
    }
};

const deleteDifficultyLevel = async (index, slug = null): void => {
    difficultyLevelDatas.value.splice(index, 1);
    if (slug) {
        try {
            await removeDifficultyLevel(slug);
            toast.success("Deleted successfully");
        } catch (error) {
            difficultyError.value = error.response.data.errors;
            toast.error("Error while deleting Difficulty Level");
        }
    }
};

const saving = ref(false);

const storeDifficultyLevel = async (): void => {
    if (saving.value) return; // Prevent multiple clicks
    saving.value = true;
    try {
        difficultyError.value = [];
        await saveDifficultyLevel({
            difficulty_levels: difficultyLevelDatas.value,
        });
        fetchDifficultyLevels();
        toast.success("Saved successfully");
    } catch (error) {
        difficultyError.value = error.response.data.errors;
        toast.error("Error while storing Difficulty Level");
    } finally {
        saving.value = false;
    }
};

const addDifficultyLevel = (): void => {
    difficultyLevelDatas.value.push({
        title: "",
        slug: "",
        icon: "",
        description: "",
    });
    setTimeout(() => {
        const tripInfoTitle = document.querySelectorAll(".tripDifficultyTitle");
        if (tripInfoTitle.length > 0) {
            const lastElement = tripInfoTitle[tripInfoTitle.length - 1];
            lastElement.classList.add("lastElementStyle");
            lastElement.focus();
        }
    }, 100);
};

const selectDifficultyIcon = ref([
    {
        IconName: "Easy",
        __icon: EasyIconSvg,
    },
    {
        IconName: "Medium",
        __icon: MediumIconSvg,
    },
    {
        IconName: "Hard",
        __icon: HardIconSvg,
    },
    {
        IconName: "Challenging",
        __icon: ChallengingIconSvg,
    },
]);
const computeIcon = (label): void => {
    switch (label) {
        case "Easy":
            return EasyIconSvg;
        case "Medium":
            return MediumIconSvg;
        case "Hard":
            return HardIconSvg;
        case "Challenging":
            return ChallengingIconSvg;
        default:
            return EasyIconSvg;
            break;
    }
};
const show_delete_modal = ref(false);
const difficultyLevelIndex = ref("");
const deleteSlug = ref("");

const toggleDeleteModal = (index, slug: string): void => {
    show_delete_modal.value = !show_delete_modal.value;
    deleteSlug.value = slug;
    difficultyLevelIndex.value = index;
};

const confirmDelete = (): void => {
    show_delete_modal.value = false;
    deleteDifficultyLevel(difficultyLevelIndex.value, deleteSlug.value);
};

const cancelDelete = (): void => {
    show_delete_modal.value = false;
};
</script>
<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main
            class="pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section class="max-w-[1139px] p-8 pr-16 laptop-md:pr-20 bg-white mx-auto">
                <div class="">
                    <h2 class="text-3xl">Difficulty Level</h2>
                    <div
                        class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
                    ></div>
                    <div class="" v-if="loading">
                        <TableLoader />
                    </div>
                    <div
                        class="text-left mt-8 border border-base-20 rounded-lg small-v-scroll max-[1380px]:overflow-x-auto max-[1380px]:overflow-y-hidden"
                        v-if="difficultyLevelDatas.length"
                    >
                        <table
                            class="w-full rounded-lg border-collapse table-fixed"
                        >
                            <thead class="w-full">
                                <tr class="rounded-t-2xl bg-base-10">
                                    <th
                                        class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-[14px] w-[200px]"
                                    >
                                        <span class="align-middle">Level </span>
                                    </th>
                                    <th
                                        class="px-6 py-3 w-[251px] border-b text-left border-base-20 text-base-70 font-medium text-[14px]"
                                    >
                                        Icon
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-[14px] lg:w-[250px] xl:w-[450px]"
                                    >
                                        Description
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b border-base-20 w-24 text-base-70 font-medium text-[14px] text-center"
                                    >
                                        Action
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="w-full">
                                <transition-group name="slide-up" appear>
                                    <tr
                                        v-for="(
                                            difficultyLevel, index
                                        ) in difficultyLevelDatas"
                                        :key="index"
                                        class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0 "
                                    >
                                        <td
                                            class="px-6 py-4 max-w-[208px] font-medium  text-base-100 text-left align-middle"
                                        >
                                          
                                            <Input
                                                    class="min-w-[200px]"
                                                      placeholder="Enter info text"
                                                      v-model="difficultyLevel.title"
                                                />
                                            <ValidationError
                                                :errors="
                                                    errorMessage(index, 'title')
                                                "
                                            />
                                        </td>

                                        <td class="px-6 py-4 text-sm">
                                            <v-select
                                                :options="selectDifficultyIcon"
                                                class="w-full min-w-[200px] xl:min-w-[230px]"
                                                v-model="difficultyLevel.icon"
                                                clearable
                                                select-on-tab
                                            >
                                                <template #selected-option="option">
                                                    <div
                                                        class="flex gap-1.5 items-center"
                                                    >
                                                        <component
                                                            :is="
                                                                computeIcon(
                                                                    option.label,
                                                                )
                                                            "
                                                            class="opacity-60"
                                                        />
                                                        <span>{{
                                                            option.label
                                                                ? option.label
                                                                : option.IconName
                                                        }}</span>
                                                    </div>
                                                </template>
                                                <template #option="option">
                                                    <span
                                                        class="flex items-center gap-1.5"
                                                    >
                                                        <component
                                                            :is="option.__icon"
                                                            class="opacity-60"
                                                        />
                                                        <span>{{
                                                            option.IconName
                                                        }}</span>
                                                    </span>
                                                </template>
                                            </v-select>

                                            <ValidationError
                                                :errors="
                                                    errorMessage(index, 'icon')
                                                "
                                            />
                                        </td>
                                        <td class="px-6 py-4 text-sm ">
                                            <textarea
                                                v-model="
                                                    difficultyLevel.description
                                                "
                                                class="w-full border border-base-30 py-2.5 px-4 [field-sizing:content] rounded"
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

                                        <td class="px-6 py-4 text-center w-16">
                                            <span class="space-x-6">
                                                <span
                                                    class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                    @click="
                                                        toggleDeleteModal(
                                                            index,
                                                            difficultyLevel.slug,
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
                                </transition-group>
                            </tbody>
                            <transition
                                enter-active-class="transition ease-out duration-100"
                                enter-from-class="transform opacity-0 scale-95"
                                enter-to-class="transform opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-75"
                                leave-from-class="transform opacity-100 scale-100"
                                leave-to-class="transform opacity-0 scale-95"
                            >
                                <DeleteModal
                                    v-if="show_delete_modal"
                                    @confirmDelete="confirmDelete"
                                    @cancelDelete="cancelDelete"
                                />
                            </transition>
                        </table>
                    </div>
                    <ButtonOutline
                        classes="py-[11px] gap-2 inline-flex  px-6  mt-6 text-sm"
                        @click="addDifficultyLevel"
                    >
                        <span class="inline-flex">
                            <AddSvg />
                        </span>
                        Add Difficulty Level
                    </ButtonOutline>
                    <div class="border-t border-base-20 my-6"></div>
                    <Button :disabled="saving" classes="py-[7px] px-6" @click="storeDifficultyLevel">
                        Save
                    </Button>
                </div>
            </section>
        </main>
    </Layout>
</template>
<style scoped>
.slide-up-enter {
    transform: translateX(10px);
    opacity: 0;
}
.slide-up-enter-active,
.slide-up-leave-active {
    transition: all 0.2s ease;
}
.slide-up-leave-active {
    position: absolute;
}
.slide-up-leave-to {
    transform: translateX(-10px);
    opacity: 0;
}
.slide-up-move {
    transition: transform 0.5s ease-out;
}
</style>
