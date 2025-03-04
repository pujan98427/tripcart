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
const emits = defineEmits(["buttonClicked"]);
const clicked = (pagination_param, page_no = null) => {
    return emits("buttonClicked", pagination_param, page_no);
};
</script>

<template>
    <div
        class="py-5"
    >
        <div class="flex justify-between items-center w-fit ml-auto border border-base-30 text-sm leading-5 text-base-100 rounded overflow-hidden divide-x-[1px] divide-base-30">
            <a
                v-if="pagination.links.prev"
                class="flex items-center gap-2 justify-center bg-white cursor-pointer font-semibold text-base-100 hover:bg-primary-100 shadow-1 px-4 py-2.5 h-full hover:text-white"
                @click="clicked('prev')"
            >
                <span class="inline-block">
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
                class="flex items-center gap-2 justify-center bg-white cursor-pointer font-semibold text-base-100 hover:bg-primary-100 shadow-1 px-4 py-2.5 h-full hover:text-white"
                disabled
            >
                <span class="inline-block">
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
            <div class="flex justify-center items-center divide-x-[1px] divide-base-30">
                <!-- for current page : bg-base-20 text-base-100 shadow-1  -->
                <a
                    v-if="pagination.meta.current_page - 3 > 0"
                    class="text-base-70 cursor-pointer font-medium w-10 h-10 flex justify-center items-center hover:bg-base-20 hover:text-base-100 hover:shadow-1"
                    @click="clicked('page', 1)"
                >
                    1
                </a>
                <a
                    v-if="pagination.meta.current_page - 3 > 0"
                    class="text-base-70 cursor-pointer font-medium w-10 h-10 flex justify-center items-center hover:bg-base-20 hover:text-base-100 hover:shadow-1"
                    href="javascript:void(0);"
                >
                    ...
                </a>
                <a
                    v-if="pagination.meta.current_page - 2 > 0"
                    class="text-base-70 font-medium cursor-pointer w-10 h-10 flex justify-center items-center hover:bg-base-20 hover:text-base-100 hover:shadow-1"
                    @click="clicked('page', pagination.meta.current_page - 2)"
                >
                    {{ pagination.meta.current_page - 2 }}
                </a>
                <a
                    v-if="pagination.meta.current_page - 1 > 0"
                    class="text-base-70 font-medium cursor-pointer w-10 h-10 flex justify-center items-center hover:bg-base-20 hover:text-base-100 hover:shadow-1"
                    @click="clicked('page', pagination.meta.current_page - 1)"
                >
                    {{ pagination.meta.current_page - 1 }}
                </a>
                <a
                    class="bg-base-20 text-base-100 cursor-pointer shadow-1 font-medium w-10 h-10 flex justify-center items-center hover:bg-base-20 hover:text-base-100 hover:shadow-1"
                    @click="clicked('page', pagination.meta.current_page)"
                >
                    {{ pagination.meta.current_page }}
                </a>
                <a
                    v-if="
                        pagination.meta.current_page + 1 <=
                        pagination.meta.last_page
                    "
                    class="text-base-70 font-medium cursor-pointer w-10 h-10 flex justify-center items-center hover:bg-base-20 hover:text-base-100 hover:shadow-1"
                    @click="clicked('page', pagination.meta.current_page + 1)"
                >
                    {{ pagination.meta.current_page + 1 }}
                </a>
                <a
                    v-if="
                        pagination.meta.current_page + 2 <=
                        pagination.meta.last_page
                    "
                    class="text-base-70 font-medium cursor-pointer w-10 h-10 flex justify-center items-center hover:bg-base-20 hover:text-base-100 hover:shadow-1"
                    @click="clicked('page', pagination.meta.current_page + 2)"
                >
                    {{ pagination.meta.current_page + 2 }}
                </a>
                <a
                    v-if="
                        pagination.meta.current_page + 3 < pagination.meta.last_page
                    "
                    class="text-base-70 font-medium w-10 h-10 flex justify-center items-center hover:bg-base-20 hover:text-base-100 hover:shadow-1"
                    href="javascript:void(0);"
                >
                    ...
                </a>
                <a
                    v-if="
                        pagination.meta.current_page + 3 < pagination.meta.last_page
                    "
                    class="text-base-70 font-medium w-10 h-10 flex justify-center items-center hover:bg-base-20 hover:text-base-100 hover:shadow-1"
                    href="javascript:void(0);"
                    @click="clicked('page', pagination.meta.last_page)"
                >
                    {{ pagination.meta.last_page }}
                </a>
            </div>
            <a
                v-if="pagination.links.next"
                class="flex items-center gap-2 justify-center bg-white cursor-pointer font-semibold text-base-100 hover:bg-primary-100 shadow-1 px-4 py-2.5 h-full hover:text-white"
                @click="clicked('next')"
            >
                <span class="">Next</span>
                <span class="inline-block">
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
                class="flex items-center gap-2 justify-center bg-white cursor-pointer font-semibold text-base-100 hover:bg-primary-100 shadow-1 px-4 py-2.5 h-full hover:text-white"
                disabled
            >
                <span class="">Next</span>
                <span class="inline-block">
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
    </div>
</template>
