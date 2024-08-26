<script setup lang="ts">
import {computed} from "vue";
import Button from "@/components/Button.vue";

const props = defineProps({
    data: {
        type: Object,
        default: () => {},
    },
    keepLength: {
        type: Boolean,
        default: false,
    },
    limit: {
        type: Number,
        default: 0,
    },
});

const emits = defineEmits(["changePage"]);

const from = computed(() => {
    return isApiResource.value
        ? props.data.meta.from
        : props.data.from ?? null;
});

const lastPage = computed(() => {
    return isApiResource.value
        ? props.data.meta.last_page
        : props.data.last_page ?? null;
});

const lastPageUrl = computed(() => {
    return (
        props.data.last_page_url ??
        props.data.meta?.last_page_url ??
        props.data.links?.last ??
        null
    );
});

const nextPageUrl = computed(() => {
    return (
        props.data.next_page_url ??
        props.data.meta?.next_page_url ??
        props.data.links?.next ??
        null
    );
});

const perPage = computed(() => {
    return isApiResource.value
        ? props.data.meta.per_page
        : props.data.per_page ?? null;
});

const prevPageUrl = computed(() => {
    return (
        props.data.prev_page_url ??
        props.data.meta?.prev_page_url ??
        props.data.links?.prev ??
        null
    );
});

const isApiResource = computed(() => {
    return !!props.data.meta;
});

const currentPage = computed(() => {
    return isApiResource.value
        ? props.data.meta.current_page
        : props.data.current_page ?? null;
});

const firstPageUrl = computed(() => {
    return (
        props.data.first_page_url ??
        props.data.meta?.first_page_url ??
        props.data.links?.first ??
        null
    );
});

const pageRange = computed(() => {
    if (props.limit === -1) {
        return 0;
    }

    if (props.limit === 0) {
        return lastPage.value;
    }

    var current = currentPage.value;
    var size = props.keepLength;
    var last = lastPage.value;
    var delta = props.limit;
    var left = current - delta;
    var right = current + delta;
    var leftPad = (delta + 2) * 2;
    var rightPad = (delta + 2) * 2 - 1;
    var range = [];
    var pages = [];
    var l;

    for (var i = 1; i <= last; i++) {
        // Item is first or last
        if (i === 1 || i === last) {
            range.push(i);
        }
        // Item is within the delta
        else if (i >= left && i <= right) {
            range.push(i);
        }
        // Item is before max left padding
        else if (size && i < leftPad && current < leftPad - 2) {
            range.push(i);
        }
        // Item is after max right padding
        else if (
            size &&
            i > last - rightPad &&
            current > last - rightPad + 2
        ) {
            range.push(i);
        }
    }

    range.forEach(function (i) {
        if (l) {
            if (i - l === 2) {
                pages.push(l + 1);
            } else if (i - l !== 1) {
                pages.push("...");
            }
        }
        pages.push(i);
        l = i;
    });

    return pages;
});

/*
 * Methods
 */
function onPaginationChangePage(page) {
    emits("changePage", page);
}

function previousPage() {
    selectPage(currentPage.value - 1);
}
function nextPage() {
    selectPage(currentPage.value + 1);
}
function selectPage(page) {
    if (page === "..." || page === currentPage.value) {
        return;
    }
    emits("changePage", page);
}
</script>

<template>
    <div class="px-6 py-3.5 border-base-20 text-sm text-base-100 flex justify-between items-center" v-if="pageRange > 1">
        <button
            @click.prevent="previousPage"
            :disabled="!prevPageUrl"
            class="bg-base-20 rounded-lg cursor-pointer font-semibold inline-block text-base-100 hover:bg-primary-500 shadow-1 px-3.5 py-2 hover:text-white">
            <span class="inline-block mr-3">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.6668 6.00001H1.3335M1.3335 6.00001L6.00016 10.6667M1.3335 6.00001L6.00016 1.33334" stroke="currentcolor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </span>
            <span class=""> Previous </span>
        </button>

        <div class="space-x-2 flex justify-center items-center" v-if="pageRange < 3">
            <a
                v-for="(page, key) in pageRange"
                :key="key"
                @click.prevent="selectPage(page)"
                :class="page===currentPage ? 'bg-base-20': ''"
                class="text-base-90 rounded-lg cursor-pointer font-medium inline-block w-10 h-10 flex justify-center items-center hover:bg-base-20 hover:text-primary-100 hover:shadow-1">
                {{ page }}
            </a>
        </div>
        <div class="space-x-2 flex justify-center items-center" v-else>
            <a
                v-for="(page, key) in pageRange"
                :key="key"
                @click.prevent="selectPage(page)"
                :class="page===currentPage ? 'bg-base-20': ''"
                class="text-base-90 rounded-lg cursor-pointer font-medium inline-block w-10 h-10 flex justify-center items-center hover:bg-base-20 hover:text-primary-100 hover:shadow-1">
                {{ page }}
            </a>
        </div>

        <button
            class="bg-base-20 shadow-1 font-semibold cursor-pointer rounded-lg px-3.5 py-2 inline-block text-base-100 hover:bg-primary-500 hover:text-white"
            @click="nextPage"
            :disabled="!nextPageUrl">
            <span class="">Next</span>
            <span class="inline-block ml-3">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.3335 6.00001H10.6668M10.6668 6.00001L6.00016 1.33334M10.6668 6.00001L6.00016 10.6667" stroke="currentcolor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </span>
        </button>
    </div>
</template>
