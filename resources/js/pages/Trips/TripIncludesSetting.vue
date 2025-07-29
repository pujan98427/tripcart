<script setup lang="ts">
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import RadioButtonGroup from "@/components/RadioButtonGroup.vue";
import { storeToRefs } from "pinia";
import { useTripStore } from "@/store/useTripStore";
import ValidationError from "@/components/ValidationError.vue";
import { createToaster } from "@/toast";
import { onMounted, onUnmounted, computed, ref, watch } from "vue";
import moment from "moment";
import { useRouter } from "vue-router";
import Editor from "@/components/Editor.vue";
import { useEventBus } from "@/eventBus";
import {
    checkTripExists,
    createTripIncludesExcludes,
    getTripIncludesExcludes,
} from "@/services/trip";
import {
    getGlobalInclude,
    getGlobalExclude,
} from "@/services/global-include-exclude";
import List from "@editorjs/list";
import CheckBox from "@/components/CheckBox.vue";
import { withDataLoading, safeTripSave } from "@/utils/tripDataLoader";
import TripLoader from "@/components/TripLoader.vue";
const pagination = ref({
    includes: {
        currentPage: 1,
        showingAll: false,
        itemsPerPage: 10,
    },
    excludes: {
        currentPage: 1,
        showingAll: false,
        itemsPerPage: 10,
    },
});
const toast = createToaster();
const router = useRouter();
const { emitEvent, onEvent, offEvent } = useEventBus();
const tripStore = useTripStore();
const { generalTrip, tripCheckerStack, includesExcludes } =
    storeToRefs(tripStore);
const tripSlug = tripStore.getOldSlug;
const showdescription = ref(false);

interface validationErrorInterface {
    includes_title: Array<string>;
    includes_list: Array<string>;
    excludes_title: Array<string>;
    excludes_list: Array<string>;
    inclusion_type: string;
    exclude_type: string;
    predefined_includes: Array<string>;
    predefined_excludes: Array<string>;
}

const validationError = ref<validationErrorInterface>({
    includes_title: [],
    includes_list: [],
    excludes_title: [],
    excludes_list: [],
    inclusion_type: "custom",
    exclude_type: "custom",
    predefined_includes: [],
    predefined_excludes: [],
});

const emits = defineEmits<{
    (event: "saved", menu: string);
}>();
const globalIncludes = ref([]);
const globalExcludes = ref([]);
const createIncludeExcludes = async (payload: any): void => {
    let showToast = true;
    let isCatchError = false;
    try {
        let is_published = tripCheckerStack.value.is_published;
        let is_updated = false;
        if (typeof payload == "object") {
            const objectKeys = Object.keys(payload);
            showToast = objectKeys.includes("is_toster")
                ? payload.is_toster
                : true;
            is_published = objectKeys.includes("is_published")
                ? payload.is_published
                : is_published;
            is_updated = objectKeys.includes("is_updated")
                ? payload.is_updated
                : is_updated;
        }
        const response = await createTripIncludesExcludes(tripSlug, {
            includes_title: includesExcludes.value.includes_title,
            includes_list: includesExcludes.value.includes_list,
            excludes_title: includesExcludes.value.excludes_title,
            excludes_list: includesExcludes.value.excludes_list,
            is_published: is_published,
            published_on: generalTrip.value.published_on
                ? moment(generalTrip.value.published_on).format("YYYY-MM-DD")
                : "",
            inclusion_type: includesExcludes.value.inclusion_type,
            predefined_includes: includesExcludes.value.predefined_includes,
            exclude_type: includesExcludes.value.exclude_type,
            predefined_excludes: includesExcludes.value.predefined_excludes,
        });
        if (!is_updated) {
            checkIfTripExists(generalTrip.value.slug);
        }
    } catch (error) {
        isCatchError = true;
        validationError.value = error.response.data.errors;
    } finally {
        tripStore.$resetLoading();
        if (showToast && !isCatchError) {
            emitEvent("tripSavedEventHandler");
        }
    }
};
const checkIfTripExists = async (slug = "") => {
    try {
        const response = await checkTripExists(slug);
        if (response.status === 200) {
            await router.push({
                name: "trips-edit",
                params: {
                    slug: generalTrip.value.slug,
                },
            });
        }
    } catch (error) {
        console.log(error);
    }
};
const getIncludesExcludes = async () => {
    try {
        await withDataLoading(async () => {
            const response = await getTripIncludesExcludes(tripSlug);
            showdescription.value = true;
            const res = response.data.data.includes_excludes;
            if (res !== null) {
                includesExcludes.value = {
                    ...res,
                    inclusion_type: response.data.data.inclusion_type ?? "custom",
                    exclude_type: response.data.data.exclude_type ?? "custom",
                    predefined_includes:
                        response.data.data.predefined_includes ?? [],
                    predefined_excludes:
                        response.data.data.predefined_excludes ?? [],
                };
            }
        }, tripStore);
    } catch (error) {}
};

const fetchGlobalIncludes = async () => {
    try {
        await withDataLoading(async () => {
            const response = await getGlobalInclude(tripSlug);
            globalIncludes.value = response.data.data;
        }, tripStore);
    } catch (error) {}
};

const fetchGlobalExcludes = async () => {
    try {
        await withDataLoading(async () => {
            const response = await getGlobalExclude(tripSlug);
            globalExcludes.value = response.data.data;
        }, tripStore);
    } catch (error) {}
};

const togglePredefinedInclude = (id: any) => {
    const index = includesExcludes.value.predefined_includes.indexOf(id);
    if (index !== -1) {
        includesExcludes.value.predefined_includes.splice(index, 1);
    } else {
        includesExcludes.value.predefined_includes.push(id);
    }
};

const togglePredefinedExclude = (id: any) => {
    const index = includesExcludes.value.predefined_excludes.indexOf(id);
    if (index !== -1) {
        includesExcludes.value.predefined_excludes.splice(index, 1);
    } else {
        includesExcludes.value.predefined_excludes.push(id);
    }
};

onMounted(async () => {
    await getIncludesExcludes();
    await fetchGlobalIncludes();
    await fetchGlobalExcludes();
    onEvent("tripChangeEventHandler", async (data) => {
        if (data.component == "TripIncludesSetting") {
            await safeTripSave(createIncludeExcludes, tripStore, "TripIncludesSetting", data);
        }
    });
});

onUnmounted(async () => {
    offEvent("tripChangeEventHandler");
    if (!tripCheckerStack.value.is_back) {
        await safeTripSave(createIncludeExcludes, tripStore, "TripIncludesSetting", { is_toster: false });
    }
});
watch(
    includesExcludes,
    () => {
        emitEvent("trip-detail-event-handler", {
            type: "includes_list",
            blocks: includesExcludes.value?.includes_list?.blocks,
        });
        emitEvent("trip-detail-event-handler", {
            type: "excludes_list",
            blocks: includesExcludes.value.excludes_list?.blocks,
        });
    },
    { deep: true },
);
// Computed property for displayed items
const displayedIncludes = computed(() => {
    const { currentPage, showingAll, itemsPerPage } = pagination.value.includes;
    const endIndex = showingAll
        ? globalIncludes.value.length
        : itemsPerPage * currentPage;
    return globalIncludes.value.slice(0, endIndex);
});

const displayedExcludes = computed(() => {
    const { currentPage, showingAll, itemsPerPage } = pagination.value.excludes;
    const endIndex = showingAll
        ? globalExcludes.value.length
        : itemsPerPage * currentPage;
    return globalExcludes.value.slice(0, endIndex);
});
// Load more items
const loadMoreIncludes = () => {
    const { currentPage, itemsPerPage } = pagination.value.includes;
    if ((currentPage + 1) * itemsPerPage >= globalIncludes.value.length) {
        pagination.value.includes.showingAll = true;
    }
    pagination.value.includes.currentPage++;
};
const loadMoreExcludes = () => {
    const { currentPage, itemsPerPage } = pagination.value.excludes;
    if ((currentPage + 1) * itemsPerPage >= globalExcludes.value.length) {
        pagination.value.excludes.showingAll = true;
    }
    pagination.value.excludes.currentPage++;
};

// Separate show less functions
const showLessIncludes = () => {
    pagination.value.includes.currentPage = 1;
    pagination.value.includes.showingAll = false;
};

const showLessExcludes = () => {
    pagination.value.excludes.currentPage = 1;
    pagination.value.excludes.showingAll = false;
};
</script>
<template>
    <!-- Trip Loader Component -->
    <TripLoader 
        :data-loading="tripCheckerStack.data_loading"
        :draft-loading="tripCheckerStack.draft_loading"
        :save-loading="tripCheckerStack.save_loading"
        :show-overlay="true"
        :show-inline="true"
    />
    
    <div class="">
        <div class="  ">
            <form
                @submit.prevent="createIncludeExcludes"
                class="include-exclude"
            >
                <div class="space-y-6">
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="tablet-md:basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-100"
                            >
                                Includes Title</label
                            >
                        </div>
                        <div class="flex-1">
                            <Input
                                type="text"
                                placeholder="The Cost Includes"
                                class="w-full"
                                v-model="includesExcludes.includes_title"
                            />
                            <ValidationError
                                :errors="validationError.includes_title"
                            />
                        </div>
                    </div>

                    <div
                        class="flex flex-col items-start tablet-md:flex-row gap-4"
                    >
                        <div
                            class="tablet-md:basis-[248px] inline-flex items-center mt-2.5 gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-100"
                            >
                                List of Includes</label
                            >
                        </div>
                        <div class="flex-1">
                            <RadioButtonGroup
                                :options="[
                                    { id: 'include_type_custom', label: 'Add Your Own', value: 'custom' },
                                    { id: 'include_type_predefined', label: 'Predefined Includes', value: 'predefined' },
                                ]"
                                name="include_type"
                                v-model="includesExcludes.inclusion_type"
                                class="max-w-md"
                            />
                            <div
                                class="mt-4 -ml-4"
                                v-if="
                                    showdescription &&
                                    includesExcludes.inclusion_type == 'custom'
                                "
                            >
                                <Editor
                                    :note="includesExcludes.includes_list"
                                    @saveNote="
                                        (data) =>
                                            (includesExcludes.includes_list =
                                                data)
                                    "
                                    :autofocus="true"
                                    default-block="unorderedList"
                                    :tools="{
                                        unorderedList: {
                                            class: List,
                                            inlineToolbar: true,
                                        },
                                        paragraph: false,
                                    }"
                                />
                            </div>
                            <div
                                class="mt-4"
                                v-if="
                                    includesExcludes.inclusion_type ==
                                    'predefined'
                                "
                            >
                                <TransitionGroup
                                    name="list"
                                    tag="ul"
                                    class="space-y-4"
                                >
                                    <li
                                        class="flex items-start gap-2"
                                        v-for="include in displayedIncludes"
                                        :key="include.id"
                                    >
                                        <CheckBox
                                            :cssClass="'!text-base !font-normal leading-[1.5]'"
                                            :label="include.title"
                                            @click.prevent="
                                                togglePredefinedInclude(
                                                    include.id,
                                                )
                                            "
                                            :checked="
                                                includesExcludes.predefined_includes.includes(
                                                    include.id,
                                                )
                                            "
                                        />
                                    </li>
                                </TransitionGroup>
                                <div
                                    v-if="
                                        globalIncludes.length >
                                        pagination.includes.itemsPerPage
                                    "
                                    class="mt-6"
                                >
                                    <Button
                                        v-if="!pagination.includes.showingAll"
                                        :outline="true"
                                        classes="py-2 px-4 text-sm"
                                        @click="loadMoreIncludes"
                                    >
                                        Load More
                                    </Button>
                                    <Button
                                        v-else
                                        :outline="true"
                                        classes="py-2 px-4 text-sm"
                                        @click="showLessIncludes"
                                    >
                                        Show Less
                                    </Button>
                                </div>
                            </div>
                            <!-- <Input type="text" placeholder="Write you text..." class="w-full min-h-[250px]" v-model="includesExcludes.includes_list"/> -->
                            <ValidationError
                                :errors="validationError.includes_list"
                            />
                        </div>
                    </div>
                    <div class="border-b border-base-20"></div>

                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="tablet-md:basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-100"
                            >
                                Excludes Title</label
                            >
                        </div>
                        <div class="flex-1">
                            <Input
                                type="text"
                                placeholder="The Cost Excludes"
                                class="w-full"
                                v-model="includesExcludes.excludes_title"
                            />
                            <ValidationError
                                :errors="validationError.excludes_title"
                            />
                        </div>
                    </div>

                    <div
                        class="flex flex-col items-start tablet-md:flex-row gap-4"
                    >
                        <div
                            class="tablet-md:basis-[248px] inline-flex items-center mt-2.5 gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-100"
                            >
                                List of Excludes</label
                            >
                        </div>
                        <div class="flex-1">
                            <RadioButtonGroup
                                :options="[
                                    { id: 'exclude_type_custom', label: 'Add Your Own', value: 'custom' },
                                    { id: 'exclude_type_predefined', label: 'Predefined Excludes', value: 'predefined' },
                                ]"
                                name="exclude_type"
                                v-model="includesExcludes.exclude_type"
                                class="max-w-md"
                            />
                            <div
                                class="mt-4 -ml-4"
                                v-if="
                                    showdescription &&
                                    includesExcludes.exclude_type == 'custom'
                                "
                            >
                                <Editor
                                    :note="includesExcludes.excludes_list"
                                    @saveNote="
                                        (data) =>
                                            (includesExcludes.excludes_list =
                                                data)
                                    "
                                    default-block="unorderedList"
                                    :tools="{
                                        unorderedList: {
                                            class: List,
                                            inlineToolbar: true,
                                        },
                                        paragraph: false,
                                    }"
                                />
                            </div>
                            <div
                                class="mt-4"
                                v-if="
                                    includesExcludes.exclude_type ==
                                    'predefined'
                                "
                            >
                                <transition-group
                                    name="list"
                                    tag="ul"
                                    class="space-y-4"
                                >
                                    <li
                                        class="flex items-start gap-2"
                                        v-for="exclude in displayedExcludes"
                                        :key="exclude.id"
                                    >
                                        <CheckBox
                                            :cssClass="'!text-base !font-normal '"
                                            :label="exclude.title"
                                            @click.prevent="
                                                togglePredefinedExclude(
                                                    exclude.id,
                                                )
                                            "
                                            :checked="
                                                includesExcludes.predefined_excludes.includes(
                                                    exclude.id,
                                                )
                                            "
                                        />
                                    </li>
                                </transition-group>
                                <div
                                    v-if="
                                        globalExcludes.length >
                                        pagination.excludes.itemsPerPage
                                    "
                                    class="mt-6"
                                >
                                    <Button
                                        v-if="!pagination.excludes.showingAll"
                                        :outline="true"
                                        classes="py-2 px-4 text-sm"
                                        @click="loadMoreExcludes"
                                    >
                                        Load More
                                    </Button>
                                    <Button
                                        v-else
                                        :outline="true"
                                        classes="py-2 px-4 text-sm"
                                        @click="showLessExcludes"
                                    >
                                        Show Less
                                    </Button>
                                </div>
                            </div>
                            <!-- <Input type="text" placeholder="Write you text..." class="w-full min-h-[250px]" v-model="includesExcludes.excludes_list"/> -->
                            <ValidationError
                                :errors="validationError.excludes_list"
                            />
                        </div>
                    </div>
                </div>
                <div class="border-b border-base-20 my-6"></div>
                <!-- <Button classes=" mt-8" type="submit">
                    Save & Continue
                </Button> -->
            </form>
        </div>
    </div>
</template>

<style>
.ct--bottom,
.include-exclude .ce-toolbar__settings-btn,
.include-exclude .ce-toolbar__plus {
    display: none;
}

.include-exclude .codex-editor__redactor {
    padding-bottom: 50px !important;
}
</style>
