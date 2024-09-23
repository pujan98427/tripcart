<script setup lang="ts">
import VSelect from "vue-select";
import SettingSvg from "@/svgs/SettingSvg.vue";
import { ref } from "vue";

const expandDropdown = ref<boolean>(false);
</script>
<template>
    <span class="border-l border-base-30 pl-4 relative">
        <span
            class="text-base-50 postSettingIcon cursor-pointer"
            :class="expandDropdown ? 'text-primary-100' : ''"
            @click="expandDropdown = !expandDropdown"
        >
            <SettingSvg />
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
                class="min-w-[295px] postSetting showSetting right-0 z-10 px-4 transition-[max-height] duration-10000 ease-in-out"
                :class="expandDropdown ? '' : 'hideSetting'"
            >
                <div class="post-sidebar">
                    <div class="border-b border-base-20 my-4"></div>
                    <fieldset>
                        <label
                            class="text-sm inline-flex gap-3 font-semibold text-base-100"
                        >
                            Focus Keyword
                        </label>
                        <v-select
                            clearable
                            class="w-full mt-2 text-sm"
                            placeholder="Focus Keyword"
                            selectOnTab
                            multiple
                        >
                            <template v-slot:no-options>
                                <span></span>
                            </template>
                        </v-select>
                    </fieldset>
                    <div class="border-b border-base-20 my-4"></div>
                    <h6>Basic SEO</h6>
                    <ul>
                        <li class="seo-check-keywordInTitle test-fail">
                            <span>
                                Focus Keyword does not appear in the SEO title.
                            </span>
                        </li>
                        <li
                            class="seo-check-keywordInMetaDescription test-fail"
                        >
                            <span>
                                Focus Keyword not found in your SEO Meta
                                Description.
                            </span>
                        </li>
                        <li class="seo-check-keywordInPermalink test-fail">
                            <span>Focus Keyword not found in the URL.</span>
                        </li>
                        <li class="seo-check-keywordIn10Percent test-fail">
                            <span>
                                Focus Keyword doesn't appear at the beginning of
                                your content.
                            </span>
                        </li>
                        <li class="seo-check-keywordInContent test-ok">
                            <span>Focus Keyword found in the content.</span>
                        </li>
                        <li class="seo-check-lengthContent test-ok undefined">
                            <span>Content is 2811 words long. Good job!</span>
                        </li>
                    </ul>
                    <div class="border-b border-base-20 my-4"></div>
                    <h6>Additional</h6>
                    <ul>
                        <li class="seo-check-keywordInSubheadings test-ok">
                            <span>
                                Focus Keyword found in the subheading(s).
                            </span>
                        </li>
                        <li class="seo-check-keywordInImageAlt test-fail">
                            <span>
                                Add an image with your Focus Keyword as alt
                                text.
                            </span>
                        </li>
                        <li class="seo-check-keywordDensity test-fail">
                            <span>
                                Keyword Density is 0.04 which is low, the Focus
                                Keyword and combination appears 1 times.
                            </span>
                        </li>
                        <li class="seo-check-lengthPermalink test-ok">
                            <span>URL is 65 characters long. Kudos!</span>
                        </li>
                        <li class="seo-check-linksHasExternals test-ok">
                            <span>
                                Great! You are linking to external resources.
                            </span>
                        </li>
                        <li class="seo-check-linksNotAllExternals test-ok">
                            <span>
                                At least one external link with DoFollow found
                                in your content.
                            </span>
                        </li>
                        <li class="seo-check-linksHasInternal test-ok">
                            <span>
                                You are linking to other resources on your
                                website which is great.
                            </span>
                        </li>
                        <li class="seo-check-keywordNotUsed test-ok">
                            <span>
                                You haven't used this Focus Keyword before.
                            </span>
                        </li>
                    </ul>
                    <div class="border-b border-base-20 my-4"></div>
                    <h6>Title Readability</h6>
                    <ul>
                        <li class="seo-check-titleStartWithKeyword test-fail">
                            <span>
                                Focus Keyword doesn't appear at the beginning of
                                SEO title.
                            </span>
                        </li>
                        <li class="seo-check-titleSentiment test-ok">
                            <span>
                                Your title has a positive or a negative
                                sentiment.
                            </span>
                        </li>
                        <li class="seo-check-titleHasPowerWords test-ok">
                            <span>
                                Your title contains 2 power word(s). Booyah!
                            </span>
                        </li>
                        <li class="seo-check-titleHasNumber test-ok">
                            <span>
                                You are using a number in your SEO title.
                            </span>
                        </li>
                    </ul>
                    <div class="border-b border-base-20 my-4"></div>
                    <h6>Content Readability</h6>
                    <ul>
                        <li class="seo-check-contentHasTOC test-fail">
                            <span> You don't seem to be using a. </span>
                        </li>
                        <li
                            class="seo-check-contentHasShortParagraphs test-fail"
                        >
                            <span>
                                At least one paragraph is long. Consider using
                                short paragraphs.
                            </span>
                        </li>
                        <li
                            class="seo-check-contentHasAssets test-ok test-check-ok"
                        >
                            <span>
                                Your content contains images and/or video(s).
                            </span>
                        </li>
                    </ul>
                </div>
            </DropdownCard>
        </transition>
    </span>
</template>
