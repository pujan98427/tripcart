<script setup lang="ts">
import { ref, onMounted, onUnmounted } from "vue";
import Accordion from "@/components/Accordion.vue";
import Button from "@/components/Button.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import VSelect from "vue-select";
import { useEventBus } from "@/eventBus";
const { onEvent, offEvent } = useEventBus();
const expandFaq = ref(false);
const seoTest = ref(true);
const emits = defineEmits(["handleSeoModal", "closeSeoAnalyzer"]);
const handleSeoModal = () => {
    return emits("handleSeoModal");
};
const closeSeoAnalyzer = () => {
    return emits("closeSeoAnalyzer");
};
const props = defineProps({
    mode: Boolean,
    title: String,
    content: String,
});

const basicSEO = ref([
    {
        title: "Add Focus Keyword to the SEO title.",
        alt: "Hurray! You're using Focus Keyword in the SEO Title.",
        status: "fail",
    },
    {
        title: "Add Focus Keyword to your SEO Meta Description.",
        alt: "Focus Keyword used inside SEO Meta Description.",
        status: "fail",
    },
    {
        title: "Use Focus Keyword in the URL.",
        alt: "Focus Keyword used in the URL.",
        status: "fail",
    },
    {
        title: "Use Focus Keyword at the beginning of your content.",
        alt: "Focus Keyword appears in the first {first_appear_percentage}% of the content.",
        status: "fail",
    },
    {
        title: "Use Focus Keyword in the content.",
        alt: "Focus Keyword found in the content.",
        status: "fail",
    },
    {
        title: "Content is {word_count} words long. Consider using at least 600 words.",
        alt: "Content is {word_count} words long. {job_greeting}",
        status: "fail",
    },
]);

const additionalSEO = ref([
    {
        title: "Use Focus Keyword in subheading(s) like H2, H3, H4, etc..",
        alt: "Focus Keyword found in the subheading(s).",
        status: "fail",
    },
    {
        title: "Add an image with your Focus Keyword as alt text.",
        alt: "Focus Keyword found in image alt attribute(s).",
        status: "fail",
    },
    {
        title: "Keyword Density is {focus_keyword_density}. Aim for around 1% Keyword Density.",
        alt: "Keyword Density is {focus_keyword_density}, the Focus Keyword and combination appears {combination_appears} times.",
        status: "fail",
    },
    {
        title: "URL is {slug_character_count} characters long. Consider shortening it.",
        alt: "URL is {slug_character_count} characters long.",
        status: "fail",
    },
    {
        title: "Link out to external resources.",
        alt: "Great! You are linking to external resources.",
        status: "fail",
    },
    {
        title: "Add DoFollow links pointing to external resources.",
        alt: "At least one external link with DoFollow found in your content.",
        status: "fail",
    },
    {
        title: "Add internal links in your content.",
        alt: "You are linking to other resources on your website which is great.",
        status: "fail",
    },
    {
        title: "Set a Focus Keyword for this content.",
        alt: "You haven't used this Focus Keyword before.",
        status: "fail",
    },
]);

const titleReadabilitySEO = ref([
    {
        title: "Use the Focus Keyword near the beginning of SEO title.",
        alt: "Focus Keyword used at the beginning of SEO title.",
        status: "fail",
    },
    {
        title: "Your SEO title doesn't contain a number.",
        alt: "You are using a number in your SEO title.",
        status: "fail",
    },
]);

const keywords = ref([]);
const selectedKeywords = ref([]);
const typedKeyword = ref("");

const onSearch = (search) => {
    typedKeyword.value = search;
};

const addKeyword = () => {
    if (typedKeyword.value && !keywords.value.includes(typedKeyword.value)) {
        keywords.value.push(typedKeyword.value);
        selectedKeywords.value.push(typedKeyword.value);
    }
    typedKeyword.value = "";
};

onMounted(() => {
    onEvent("save-focus-keyword", () => {
        alert("save-focus-keyword");
    });
});
onUnmounted(() => {
    offEvent("save-focus-keyword");
});
</script>
<!-- content?.blocks?.map(el=>el.data.text).join(" ") -->
<template>
    <transition
        v-if="mode"
        enter-active-class="transition ease-out duration-300"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-300"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-300"
        leave-to-class="transform opacity-0 scale-95"
    >
        <section
            class="fixed top-[76px] bottom-0 right-0 left-auto w-auto z-[99998]"
        >
            <div
                class="w-[280px] overflow-y-auto bg-white ml-auto h-full border-l border-base-30 pb-8"
            >
                <div class="flex items-center justify-between bg-base-10 p-4">
                    <strong class="font-medium text-sm">Seo Analytics</strong>
                    <span
                        class="w-4 h-4 inline-flex cursor-pointer text-alert-red hover:opacity-70"
                        @click="closeSeoAnalyzer"
                    >
                        <CrossSvg />
                    </span>
                </div>
                <div class="px-4 pt-4">
                    <Button @click="handleSeoModal" class="px-6 py-2 !text-sm">
                        Edit Snippet
                    </Button>
                </div>
                <div class="border-b border-base-20 my-4"></div>
                <div class="px-4">
                    <fieldset>
                        <label class="text-sm font-medium">
                            Focus Keyword
                            <span
                                class="inline-block align-middle text-base-50 group hover:text-primary-100 relative cursor-pointer"
                            >
                                <a href=""> <HelpToolSvg /></a>
                            </span>
                        </label>
                        <v-select
                            v-model="selectedKeywords"
                            :options="keywords"
                            clearable
                            class="w-full mt-2 text-sm"
                            placeholder="Focus Keyword"
                            select-on-tab
                            multiple
                            @search="onSearch"
                            @keyup.enter="addKeyword"
                        >
                            <template v-slot:no-options>
                                <span>No options available</span>
                            </template>
                        </v-select>
                    </fieldset>
                </div>
                <div class="border-b border-base-20 my-4"></div>
                <div class="px-4">
                    <Accordion class="relative" :is-active="!expandFaq">
                        <template #AccodionTitle>
                            <strong class="font-medium text-sm">
                                Basic SEO

                                <span
                                    v-if="seoTest"
                                    class="inline-block ml-1 text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-green bg-green-100"
                                >
                                    All Good
                                </span>
                                <span
                                    v-else
                                    class="inline-block ml-1 text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-red bg-red-100"
                                >
                                    Errors
                                </span>
                            </strong>
                        </template>

                        <div class="">
                            <ul class="text-sm mt-2">
                                <li
                                    v-for="(seo, seoIndex) in basicSEO"
                                    :class="`test-${seo.status}`"
                                    :key="seoIndex"
                                >
                                    <span> {{ seo.title }} </span>
                                    <span
                                        class="ml-0.5 inline-block align-middle text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <a href=""> <HelpToolSvg /></a>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </Accordion>
                </div>
                <div class="border-b border-base-20 my-4"></div>
                <div class="px-4">
                    <Accordion class="relative" :is-active="expandFaq">
                        <template #AccodionTitle>
                            <strong class="font-medium text-sm">
                                Additional

                                <span
                                    v-if="seoTest"
                                    class="inline-block text-xs ml-1 font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-green bg-green-100"
                                >
                                    All Good
                                </span>
                                <span
                                    v-else
                                    class="inline-block text-xs ml-1 font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-red bg-red-100"
                                >
                                    Errors
                                </span>
                            </strong>
                        </template>

                        <div class="">
                            <ul class="text-sm mt-2">
                                <li
                                    v-for="(
                                        seo, additionalIndex
                                    ) in additionalSEO"
                                    :class="`test-${seo.status}`"
                                    :key="additionalIndex"
                                >
                                    <span>
                                        {{ seo.title }}
                                    </span>
                                    <span
                                        class="inline-block align-middle text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <a href=""> <HelpToolSvg /></a>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </Accordion>
                </div>
                <div class="border-b border-base-20 my-4"></div>
                <div class="px-4">
                    <Accordion class="relative" :is-active="expandFaq">
                        <template #AccodionTitle>
                            <strong class="font-medium text-sm">
                                Title Readability
                                <span
                                    v-if="seoTest"
                                    class="inline-block text-xs ml-1 font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-green bg-green-100"
                                >
                                    All Good
                                </span>
                                <span
                                    v-else
                                    class="inline-block text-xs ml-1 font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-red bg-red-100"
                                >
                                    Errors
                                </span>
                            </strong>
                        </template>

                        <div class="">
                            <ul class="text-sm mt-2">
                                <li
                                    v-for="(
                                        seo, titleReadabilityIndex
                                    ) in titleReadabilitySEO"
                                    :class="`test-${seo.status}`"
                                    :key="titleReadabilityIndex"
                                >
                                    <span>
                                        {{ seo.title }}
                                    </span>
                                    <span
                                        class="inline-block align-middle text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <a href=""> <HelpToolSvg /></a>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </Accordion>
                </div>
            </div>
        </section>
    </transition>
</template>
<style scoped>
:is(ol, ul) {
    list-style: none;
    padding: 0;
}
:is(ol, ul) li {
    position: relative;
    padding: 0 0 0 24px;
}
:is(ol, ul) li:not(:last-child) {
    margin-bottom: 10px;
}
:is(ol, ul) li.test-correct::before {
    background-color: #58c27d;
    -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='22' height='22' viewBox='0 0 22 22' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M6.5 11L9.5 14L15.5 8M21 11C21 16.5228 16.5228 21 11 21C5.47715 21 1 16.5228 1 11C1 5.47715 5.47715 1 11 1C16.5228 1 21 5.47715 21 11Z' stroke='%2358C27D' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
    mask-image: url("data:image/svg+xml,%3Csvg width='22' height='22' viewBox='0 0 22 22' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M6.5 11L9.5 14L15.5 8M21 11C21 16.5228 16.5228 21 11 21C5.47715 21 1 16.5228 1 11C1 5.47715 5.47715 1 11 1C16.5228 1 21 5.47715 21 11Z' stroke='%2358C27D' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
}
:is(ol, ul) li.test-fail::before {
    background-color: #e84b4b;
    -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='24' height='24' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M15 9L9 15M9 9L15 15M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z' stroke='%23E84B4B' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E ");
    mask-image: url("data:image/svg+xml,%3Csvg width='24' height='24' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M15 9L9 15M9 9L15 15M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z' stroke='%23E84B4B' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E ");
}
:is(ol, ul) :is(.test-fail, .test-correct)::before {
    -webkit-mask-size: contain;
    mask-size: contain;
    width: 16px;
    height: 16px;
    content: "";
    position: absolute;
    top: 4px;
    left: 0;
}
</style>
