<script setup lang="ts">
const pagination = defineProps({
    meta: {
        type: Object,
        required: true,
    },
    links: {
        type: Object,
        required: true,
    },
});
const emits = defineEmits(['buttonClicked']);
const clicked = (pagination_param, page_no = null) => {
    return emits('buttonClicked', pagination_param, page_no);
};
</script>

<template>
    <div
        class="px-6 py-3.5 border-light text-sm text-base-500 flex justify-between items-center"
    >
        <a
            v-if="pagination.links.prev"
            class="bg-light-grey rounded-lg cursor-pointer font-semibold inline-block text-base-500 hover:bg-primary-500 shadow-1 px-3.5 py-2 hover:text-white"
            @click="clicked('prev')"
        >
            <span class="inline-block mr-3">
                <svg
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        d="M10.6668 6.00001H1.3335M1.3335 6.00001L6.00016 10.6667M1.3335 6.00001L6.00016 1.33334"
                        stroke="currentcolor"
                        stroke-width="1.66667"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
            </span>
            <span class=""> Previous </span>
        </a>
        <button
            v-else
            class="bg-light-grey rounded-lg cursor-pointer font-semibold inline-block text-base-500 hover:bg-primary-500 shadow-1 px-3.5 py-2 hover:text-white"
            disabled
        >
            <span class="inline-block mr-3">
                <svg
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        d="M10.6668 6.00001H1.3335M1.3335 6.00001L6.00016 10.6667M1.3335 6.00001L6.00016 1.33334"
                        stroke="currentcolor"
                        stroke-width="1.66667"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
            </span>
            <span class=""> Previous </span>
        </button>
        <div class="space-x-2 flex justify-center items-center">
            <!-- for current page : bg-light-grey text-primary-500  shadow-1  -->
            <a
                v-if="pagination.meta.current_page - 3 > 0"
                class="text-base-500 rounded-lg cursor-pointer font-medium inline-block w-10 h-10 flex justify-center items-center hover:bg-light-grey hover:text-primary-500 hover:shadow-1"
                @click="clicked('page', 1)"
            >
                1
            </a>
            <a
                v-if="pagination.meta.current_page - 3 > 0"
                class="text-base-500 rounded-lg cursor-pointer font-medium inline-block w-10 h-10 flex justify-center items-center hover:bg-light-grey hover:text-primary-500 hover:shadow-1"
                href="javascript:void(0);"
            >
                ...
            </a>

            <a
                v-if="pagination.meta.current_page - 2 > 0"
                class="text-base-500 rounded-lg font-medium cursor-pointer inline-block w-10 h-10 flex justify-center items-center hover:bg-light-grey hover:text-primary-500 hover:shadow-1"
                @click="clicked('page', pagination.meta.current_page - 2)"
            >
                {{ pagination.meta.current_page - 2 }}
            </a>
            <a
                v-if="pagination.meta.current_page - 1 > 0"
                class="text-base-500 rounded-lg font-medium cursor-pointer inline-block w-10 h-10 flex justify-center items-center hover:bg-light-grey hover:text-primary-500 hover:shadow-1"
                @click="clicked('page', pagination.meta.current_page - 1)"
            >
                {{ pagination.meta.current_page - 1 }}
            </a>
            <a
                class="bg-light-grey text-primary-500 cursor-pointer shadow-1 text-base-500 rounded-lg font-medium inline-block w-10 h-10 flex justify-center items-center hover:bg-light-grey hover:text-primary-500 hover:shadow-1"
                @click="clicked('page', pagination.meta.current_page)"
            >
                {{ pagination.meta.current_page }}
            </a>
            <a
                v-if="
                    pagination.meta.current_page + 1 <=
                    pagination.meta.last_page
                "
                class="text-base-500 rounded-lg font-medium cursor-pointer inline-block w-10 h-10 flex justify-center items-center hover:bg-light-grey hover:text-primary-500 hover:shadow-1"
                @click="clicked('page', pagination.meta.current_page + 1)"
            >
                {{ pagination.meta.current_page + 1 }}
            </a>
            <a
                v-if="
                    pagination.meta.current_page + 2 <=
                    pagination.meta.last_page
                "
                class="text-base-500 rounded-lg font-medium cursor-pointer inline-block w-10 h-10 flex justify-center items-center hover:bg-light-grey hover:text-primary-500 hover:shadow-1"
                @click="clicked('page', pagination.meta.current_page + 2)"
            >
                {{ pagination.meta.current_page + 2 }}
            </a>
            <a
                v-if="
                    pagination.meta.current_page + 3 < pagination.meta.last_page
                "
                class="text-base-500 rounded-lg font-medium inline-block w-10 h-10 flex justify-center items-center hover:bg-light-grey hover:text-primary-500 hover:shadow-1"
                href="javascript:void(0);"
            >
                ...
            </a>
            <a
                v-if="
                    pagination.meta.current_page + 3 < pagination.meta.last_page
                "
                class="text-base-500 rounded-lg font-medium inline-block w-10 h-10 flex justify-center items-center hover:bg-light-grey hover:text-primary-500 hover:shadow-1"
                href="javascript:void(0);"
                @click="clicked('page', pagination.meta.last_page)"
            >
                {{ pagination.meta.last_page }}
            </a>
        </div>

        <a
            v-if="pagination.links.next"
            class="bg-light-grey shadow-1 font-semibold cursor-pointer rounded-lg px-3.5 py-2 inline-block text-base-500 hover:bg-primary-500 hover:text-white"
            @click="clicked('next')"
        >
            <span class="">Next</span>

            <span class="inline-block ml-3">
                <svg
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        d="M1.3335 6.00001H10.6668M10.6668 6.00001L6.00016 1.33334M10.6668 6.00001L6.00016 10.6667"
                        stroke="currentcolor"
                        stroke-width="1.66667"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
            </span>
        </a>
        <button
            v-else
            class="bg-light-grey shadow-1 font-semibold rounded-lg px-3.5 py-2 inline-block text-base-500 hover:bg-primary-500 hover:text-white"
            disabled
        >
            <span class="">Next</span>

            <span class="inline-block ml-3">
                <svg
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        d="M1.3335 6.00001H10.6668M10.6668 6.00001L6.00016 1.33334M10.6668 6.00001L6.00016 10.6667"
                        stroke="currentcolor"
                        stroke-width="1.66667"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
            </span>
        </button>
    </div>
</template>
