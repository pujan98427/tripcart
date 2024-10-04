<script setup lang="ts">
import { ref, toRefs, onMounted, onUnmounted, watch, computed } from "vue";
import Accordion from "@/components/Accordion.vue";
import Button from "@/components/Button.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import VSelect from "vue-select";
import { useAuthStore } from "@/store/useAuthStore.js";
import ValidationError from "@/components/ValidationError.vue";
import {
    getSeoSetting,
    fetchTripDetails,
    storeFocusKeyword,
} from "@/services/seo";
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
const authStore = useAuthStore();
const props = defineProps({
    mode: {
        type: Boolean,
        default: false,
    },
    agencyId: {
        type: Number,
        required: false,
        default: 0,
    },
    pageId: {
        type: Number,
        required: false,
        default: 0,
    },
    pageType: {
        type: String,
        required: true,
    },
    title: {
        type: String,
        default: null,
    },
    content: {
        type: Object,
        default: null,
    },
    focusKeywords: {
        type: Array,
        default: null,
    },
    url: {
        type: String,
        default: null,
    },
});
const errors = ref({
    focusKeyword: "",
});
const seoData = ref({
    title: "",
    description: "",
});
const tripDetails = ref({});
const basicSEO = ref([
    {
        title: "Add Focus Keyword to the SEO title.",
        slug: "focus-keyword-to-seo-title",
        alt: "Hurray! You're using Focus Keyword in the SEO Title.",
        status: "fail",
    },
    {
        title: "Add Focus Keyword to your SEO Meta Description.",
        slug: "focus-keyword-to-seo-meta-description",
        alt: "Focus Keyword used inside SEO Meta Description.",
        status: "fail",
    },
    {
        title: "Use Focus Keyword in the URL.",
        slug: "focus-keyword-in-url",
        alt: "Focus Keyword used in the URL.",
        status: "fail",
    },
    {
        title: "Use Focus Keyword at the beginning of your content.",
        slug: "focus-keyword-at-beginning-of-content",
        alt: "Focus Keyword appears in the first 10% of the content.",
        status: "fail",
    },
    {
        title: "Use Focus Keyword in the content.",
        slug: "focus-keyword-in-content",
        alt: "Focus Keyword found in the content.",
        status: "fail",
    },
    {
        title: "Content is {word_count} words long. Consider using at least 600 words.",
        slug: "content-word-count",
        alt: "Content is {word_count} words long.",
        status: "fail",
    },
]);

const additionalSEO = ref([
    {
        title: "Use Focus Keyword in subheading(s) like H2, H3, H4, etc..",
        slug: "focus-keyword-in-subheadings",
        alt: "Focus Keyword found in the subheading(s).",
        status: "fail",
    },
    {
        title: "Add an image with your Focus Keyword as alt text.",
        slug: "focus-keyword-in-image-alt",
        alt: "Focus Keyword found in image alt attribute(s).",
        status: "fail",
    },
    {
        title: "Keyword Density is {focus_keyword_density}. Aim for around 1% Keyword Density.",
        slug: "keyword-density",
        alt: "Keyword Density is {focus_keyword_density}, the Focus Keyword and combination appears {combination_appears} times.",
        status: "fail",
    },
    {
        title: "URL is {slug_character_count} characters long. Consider shortening it.",
        slug: "url-character-count",
        alt: "URL is {slug_character_count} characters long.",
        status: "fail",
    },
    {
        title: "Link out to external resources.",
        slug: "link-out-to-external-resources",
        alt: "Great! You are linking to external resources.",
        status: "fail",
    },
    {
        title: "Add DoFollow links pointing to external resources.",
        slug: "dofollow-links-to-external-resources",
        alt: "At least one external link with DoFollow found in your content.",
        status: "fail",
    },
    {
        title: "Add internal links in your content.",
        slug: "internal-links-in-content",
        alt: "You are linking to other resources on your website which is great.",
        status: "fail",
    },
    {
        title: "Set a Focus Keyword for this content.",
        slug: "set-focus-keyword",
        alt: "You haven't used this Focus Keyword before.",
        status: "fail",
    },
]);

const titleReadabilitySEO = ref([
    {
        title: "Use the Focus Keyword near the beginning of SEO title.",
        slug: "focus-keyword-near-beginning-of-seo-title",
        alt: "Focus Keyword used at the beginning of SEO title.",
        status: "fail",
    },
    {
        title: "Your SEO title doesn't contain a number.",
        slug: "seo-title-doesnt-contain-number",
        alt: "You are using a number in your SEO title.",
        status: "fail",
    },
]);

const selectedKeywords = ref(props.focusKeywords);
const typedKeyword = ref("");
const mySelect = ref(null);
const onSearch = (search) => {
    typedKeyword.value = search;
};

const addKeyword = () => {
    if (
        typedKeyword.value &&
        !selectedKeywords.value.includes(typedKeyword.value)
    ) {
        if (selectedKeywords.value.length < 5) {
            selectedKeywords.value.push(typedKeyword.value);
        } else {
            errors.value.focusKeyword =
                "You may include up to five target keywords for optimal focus.";
        }
    }
    typedKeyword.value = "";

    // mySelect.value?.setSearch("");
};

onMounted(async () => {
    onEvent("save-focus-keyword", () => {
        storeFocusKeyword(props.pageType, props.pageId, selectedKeywords.value);
    });
    onEvent("seo-synchronizer", (data) => {
        seoData.value.title = data.title;
        seoData.value.description = data.description;
        checkFocusKeyword();
    });
    onEvent("trip-detail-event-handler", (data) => {
        mapTripDetails(data);
    });
    await fetchTourDetails();
    await fetchSeoSetting();
    await checkFocusKeyword();
});
onUnmounted(() => {
    offEvent("save-focus-keyword");
    offEvent("seo-synchronizer");
});

const fetchSeoSetting = async (): void => {
    try {
        const response = await getSeoSetting(
            props.pageId,
            props.pageType,
            props.agencyId,
        );

        if (!response.data.data) {
            seoData.value.title = props.title;
        } else {
            seoData.value.title = response.data.data.title;
            seoData.value.description = response.data.data.description;
        }
    } catch (error) {
        console.log("Seo Analyzer Error:", error.response.data.message);
    }
};

const fetchTourDetails = async (): void => {
    try {
        if (props.pageType == "trip") {
            const response = await fetchTripDetails(props.pageId);
            if (response.data.data) {
                tripDetails.value = response.data.data;
            } else {
                tripDetails.value = {};
            }
        }
    } catch (error) {
        console.log("Seo Analyzer Error:", error);
    }
};

const mapTripDetails = (data) => {
    if (Object.keys(tripDetails.value).length) {
        switch (data.type) {
            case "general":
                tripDetails.value.description = mapBlocks(data.blocks);
                break;
            case "others":
                tripDetails.value.other_info = mapBlocks(data.blocks);
                break;
            case "itinerary":
                tripDetails.value.itineraries = mapBlocks(data.blocks);
                break;
            case "includes_list":
                tripDetails.value.includes = mapBlocks(data.blocks);
                break;
            case "excludes_list":
                tripDetails.value.excludes = mapBlocks(data.blocks);
                break;
            case "faqs":
                tripDetails.value.faqs = mapBlocks(data.blocks);
                break;
            case "tour-gallery":
                tripDetails.value.galleries.tour = mapGallery(data.images);
                break;
            case "itinerary-gallery":
                tripDetails.value.galleries.itinerary = mapGallery(data.images);
                break;
            case "map-gallery":
                tripDetails.value.galleries.map = mapGallery(data.images);
                break;
            default:
                break;
        }
    }
};

const mapBlocks = (blocks) => {
    return blocks
        ? blocks.map((block) => {
              if (block.type === "nestedList") {
                  return {
                      id: "list-" + Math.floor(Math.random() * 10000),
                      type: "paragraph",
                      data: {
                          text: block.data.items
                              .map((item) => item.content)
                              .join(", "),
                      },
                  };
              } else if (block.type === "unorderedList") {
                  return {
                      id: block.id,
                      type: "paragraph",
                      data: {
                          text: block.data.items.join(", "),
                      },
                  };
              } else if (block.type === "checklist") {
                  return {
                      id: block.id,
                      type: "paragraph",
                      data: {
                          text: block.data.items
                              .map((item) => item.text)
                              .join(", "),
                      },
                  };
              } else if (block.type === "quote") {
                  return {
                      id: block.id,
                      type: "paragraph",
                      data: {
                          text: block.data.text,
                      },
                  };
              }
              return block;
          })
        : [];
};

const mapGallery = (images) => {
    return images
        ? images.map((image) => {
              return {
                  id: "img-" + Math.floor(Math.random() * 10000),
                  type: "image",
                  data: {
                      url: image.path,
                      caption: image.caption,
                      alt: image.alt_text,
                      width: image.width,
                      height: image.height,
                  },
              };
          })
        : [];
};

const pageContent = computed(() => {
    if (props.pageType == "trip") {
        let blocks = [];
        if (Object.keys(tripDetails.value)?.length) {
            if (Array.isArray(tripDetails.value.description)) {
                blocks.push(...tripDetails.value.description);
            } else {
                blocks.push(tripDetails.value.description);
            }

            if (Array.isArray(tripDetails.value.itineraries)) {
                blocks.push(...tripDetails.value.itineraries);
            } else {
                blocks.push(tripDetails.value.itineraries);
            }

            if (Array.isArray(tripDetails.value.includes)) {
                blocks.push(...tripDetails.value.includes);
            } else {
                blocks.push(tripDetails.value.includes);
            }

            if (Array.isArray(tripDetails.value.excludes)) {
                blocks.push(...tripDetails.value.excludes);
            } else {
                blocks.push(tripDetails.value.excludes);
            }

            if (Array.isArray(tripDetails.value.faqs)) {
                blocks.push(...tripDetails.value.faqs);
            } else {
                blocks.push(tripDetails.value.faqs);
            }

            if (Array.isArray(tripDetails.value.other_info)) {
                blocks.push(...tripDetails.value.other_info);
            } else {
                blocks.push(tripDetails.value.other_info);
            }
            if (tripDetails.value?.galleries) {
                if (tripDetails.value.galleries?.tour) {
                    if (Array.isArray(tripDetails.value.galleries.tour)) {
                        blocks.push(...tripDetails.value.galleries.tour);
                    } else {
                        blocks.push(tripDetails.value.galleries.tour);
                    }
                }
                if (tripDetails.value.galleries?.itinerary) {
                    if (Array.isArray(tripDetails.value.galleries.itinerary)) {
                        blocks.push(...tripDetails.value.galleries.itinerary);
                    } else {
                        blocks.push(tripDetails.value.galleries.itinerary);
                    }
                }
                if (tripDetails.value.galleries?.map) {
                    if (Array.isArray(tripDetails.value.galleries.map)) {
                        blocks.push(...tripDetails.value.galleries.map);
                    } else {
                        blocks.push(tripDetails.value.galleries.map);
                    }
                }
            }
            return {
                time: Date.now(),
                blocks: Array.isArray(blocks) ? blocks : Array.from(blocks),
                version: "2.30.2",
            };
        }
        return {
            time: Date.now(),
            blocks: blocks,
            version: "2.30.2",
        };
    }

    if (typeof props.content == "string") {
        return JSON.parse(props.content);
    }
    return props.content;
});

const basicSeoErrorCount = computed(() => {
    return basicSEO.value.filter((el) => el.status === "fail").length;
});
const additionalSeoErrorCount = computed(() => {
    return additionalSEO.value.filter((el) => el.status === "fail").length;
});
const titleReadabilitySeoErrorCount = computed(() => {
    return titleReadabilitySEO.value.filter((el) => el.status === "fail")
        .length;
});

const checkFocusKeyword = async (): void => {
    if (
        pageContent.value?.blocks &&
        pageContent.value.blocks.some((block) => block === undefined)
    ) {
        return;
    }
    const pageContentText = pageContent.value?.blocks
        ?.map((el) => el?.data?.text)
        ?.join(" ")
        ?.trim()
        ?.toLowerCase();

    const seoTitle = seoData.value?.title?.trim()?.toLowerCase();
    const seoDescription = seoData.value?.description?.trim()?.toLowerCase();
    // Check if selectedKeywords is empty
    if (!selectedKeywords.value || selectedKeywords.value.length === 0) {
        setSEOStatus("fail");
    }
    // Process focus keywords
    const focusKeywordsForOperation = selectedKeywords.value.map((keyword) =>
        keyword.trim().toLowerCase(),
    );

    // Find the index of the focus keyword to SEO title in basicSEO
    const focusKeywordToSeoTitleIndex = basicSEO.value.findIndex(
        (el) => el.slug === "focus-keyword-to-seo-title",
    );

    if (focusKeywordToSeoTitleIndex !== -1) {
        const isKeywordInTitle = focusKeywordsForOperation?.some((keyword) =>
            seoTitle.includes(keyword),
        );
        // Update the status based on whether the keyword is in the title
        basicSEO.value[focusKeywordToSeoTitleIndex].status = isKeywordInTitle
            ? "correct"
            : "fail";
    }

    // Find the index of the focus keyword to SEO title in basicSEO
    const focusKeywordToSeoMetaDescriptionIndex = basicSEO.value.findIndex(
        (el) => el.slug === "focus-keyword-to-seo-meta-description",
    );

    if (focusKeywordToSeoMetaDescriptionIndex !== -1) {
        const isKeywordInDescription = focusKeywordsForOperation?.some(
            (keyword) => seoDescription.includes(keyword),
        );
        // Update the status based on whether the keyword is in the meta description
        basicSEO.value[focusKeywordToSeoMetaDescriptionIndex].status =
            isKeywordInDescription ? "correct" : "fail";
    }

    // Find the index of the focus keyword in URL in basicSEO
    const focusKeywordInUrlIndex = basicSEO.value.findIndex(
        (el) => el.slug === "focus-keyword-in-url",
    );

    if (focusKeywordInUrlIndex !== -1) {
        const isKeywordInUrl = focusKeywordsForOperation?.some((keyword) => {
            const partialSlug = keyword
                .trim()
                .toLowerCase()
                .replace(/\s+/g, "-")
                .replace(/[^a-z0-9-]/g, "")
                .replace(/-{2,}/g, "-");
            return props.url.includes(partialSlug);
        });

        // Update the status based on whether the keyword is in the URL
        basicSEO.value[focusKeywordInUrlIndex].status = isKeywordInUrl
            ? "correct"
            : "fail";
    }

    // Find the index of the focus keyword at the beginning of content in basicSEO
    const focusKeywordAtBeginningOfContentIndex = basicSEO.value.findIndex(
        (el) => el.slug === "focus-keyword-at-beginning-of-content",
    );

    if (focusKeywordAtBeginningOfContentIndex !== -1) {
        const tenPercentLength = Math.floor(pageContentText?.length * 0.1); // 10% of the content length
        const firstTenPercentContent = pageContentText?.slice(
            0,
            tenPercentLength,
        ); // Extract the first 10% of the content

        // Check if any focus keywords are present in the first 10% of the content
        const isKeywordAtBeginning = focusKeywordsForOperation?.some(
            (keyword) => firstTenPercentContent?.includes(keyword),
        );

        // Update the status based on whether the keyword is at the beginning of the content
        basicSEO.value[focusKeywordAtBeginningOfContentIndex].status =
            isKeywordAtBeginning ? "correct" : "fail";
    }

    // Find the index of the focus keyword in content in basicSEO
    const focusKeywordInContentIndex = basicSEO.value.findIndex(
        (el) => el.slug === "focus-keyword-in-content",
    );

    if (focusKeywordInContentIndex !== -1) {
        // Check if any focus keywords are present in the page content
        const isKeywordInContent = focusKeywordsForOperation?.some((keyword) =>
            pageContentText?.includes(keyword),
        );

        // Update the status based on whether the keyword is in the content
        basicSEO.value[focusKeywordInContentIndex].status = isKeywordInContent
            ? "correct"
            : "fail";
    }

    // Find the index of the content word count in basicSEO
    const contentWordCountIndex = basicSEO.value.findIndex(
        (el) => el.slug === "content-word-count",
    );

    if (contentWordCountIndex !== -1) {
        const wordCount = pageContentText?.split(/\s+/)?.length;

        // Update alt and title with the word count
        const seoItem = basicSEO.value[contentWordCountIndex];

        // Check if originalAlt and originalTitle are already set, if not, set them
        if (!seoItem.originalAlt) {
            seoItem.originalAlt = seoItem.alt;
        }
        if (!seoItem.originalTitle) {
            seoItem.originalTitle = seoItem.title;
        }

        // Replace placeholders with the word count
        seoItem.alt = seoItem.originalAlt.replace("{word_count}", wordCount);
        seoItem.title = seoItem.originalTitle.replace("{word_count}", wordCount);

        // Update the status based on word count
        seoItem.status = wordCount >= 600 ? "correct" : "fail";
    }

    // Find the index of the focus keyword in subheadings in additionalSEO
    const focusKeywordInSubheadingsIndex = additionalSEO.value.findIndex(
        (el) => el.slug === "focus-keyword-in-subheadings",
    );

    if (focusKeywordInSubheadingsIndex !== -1) {
        const headerContext = pageContent.value?.blocks
            ?.filter(
                (el) =>
                    el.type === "header" &&
                    el.data.level >= 2 &&
                    el.data.level <= 4,
            )
            ?.map((el) => el.data.text)
            ?.join(" ")
            ?.toLowerCase();

        // Check if any focus keyword is in the header content
        const isInHeaderContent = focusKeywordsForOperation?.some((keyword) =>
            headerContext?.includes(keyword),
        );

        // Update the status based on the presence of focus keywords in headers
        additionalSEO.value[focusKeywordInSubheadingsIndex].status =
            isInHeaderContent ? "correct" : "fail";
    }

    // Find the index of the focus keyword in image alt in additionalSEO
    const focusKeywordInImageAltIndex = additionalSEO.value.findIndex(
        (el) => el.slug === "focus-keyword-in-image-alt",
    );

    if (focusKeywordInImageAltIndex !== -1) {
        const images = pageContent.value?.blocks?.filter(
            (el) => el.type === "image",
        );
        if (images) {
            // Extract alt texts from images, normalize them, and join into a single string
            const altTexts = images
                .map((el) => el.data.alt?.replaceAll("-", " ").toLowerCase())
                .join(" ");

            // Check if any focus keyword is in the image alt texts
            const isInAltText = focusKeywordsForOperation?.some((keyword) =>
                altTexts.includes(keyword),
            );

            // Update the status based on the presence of focus keywords in image alt texts
            additionalSEO.value[focusKeywordInImageAltIndex].status =
                isInAltText ? "correct" : "fail";
        }
    }

    // Find the index of the keyword density in additionalSEO
    const keywordDensityIndex = additionalSEO.value.findIndex(
        (el) => el.slug === "keyword-density",
    );

    if (keywordDensityIndex !== -1) {
        // Appearance of the focus keyword
        const combinationAppears = focusKeywordsForOperation.length ?
            pageContentText?.match(
                new RegExp(focusKeywordsForOperation.join("|"), "gi"),
            )?.length || 0  // Default to 0 if null
            : 0;
        console.log(combinationAppears);
        const wordCount = pageContentText?.split(/\s+/)?.length;
        const keywordDensity = focusKeywordsForOperation.length
            ? ((combinationAppears / wordCount) * 100).toFixed(2)
            : "0.00";
        const seoItem = additionalSEO.value[keywordDensityIndex];

        if (combinationAppears) {
            if (Number(keywordDensity) > 2.5) {
                seoItem.title = seoItem.alt = `Keyword Density is ${keywordDensity} which is high. Focus keyword and combination appears ${combinationAppears} times.`;
                seoItem.status = "fail";
            }else{
                seoItem.title = seoItem.alt = `Keyword Density is ${keywordDensity}. Focus keyword and combination appears ${combinationAppears} times.`;
                seoItem.status = Number(keywordDensity) <= 0.5 ? "warning" : "correct";
            }
        } else {
            seoItem.title = seoItem.alt = "Keyword Density is 0.00 which is low. Focus keyword and combination appears 0 times.";
            seoItem.status = "fail";
        }
    }

    // Find the index of the URL character count in additionalSEO
    const urlCharacterCountIndex = additionalSEO.value.findIndex(
        (el) => el.slug === "url-character-count",
    );

    if (urlCharacterCountIndex !== -1) {
        const slugCharacterCount = props.url.length;
        const seoItem = additionalSEO.value[urlCharacterCountIndex];

        // set original title and alt if not already set
        if (!seoItem.originalAlt) {
            seoItem.originalAlt = seoItem.alt;
        }
        if (!seoItem.originalTitle) {
            seoItem.originalTitle = seoItem.title;
        }

        // Replace placeholders in title and alt
        seoItem.title = seoItem.originalTitle.replace(
            "{slug_character_count}",
            slugCharacterCount,
        );
        seoItem.alt = seoItem.originalAlt.replace(
            "{slug_character_count}",
            slugCharacterCount,
        );

        // Set status based on character count
        seoItem.status = slugCharacterCount <= 75 ? "correct" : "fail";
    }

    // Find the index of the DoFollow links to external resources in additionalSEO
    const dofollowLinksToExternalResourcesIndex = additionalSEO.value.findIndex(
        (el) => el.slug === "dofollow-links-to-external-resources",
    );

    // Find the index of the link out to external resources in additionalSEO
    const linkOutToExternalResourcesIndex = additionalSEO.value.findIndex(
        (el) => el.slug === "link-out-to-external-resources",
    );

    if (linkOutToExternalResourcesIndex !== -1) {
        // Use a regular expression to find all href attributes
        const hrefs = [...pageContentText?.matchAll(/href="(.*?)"/g)].map(
            (match) => match[1],
        );

        const { agency_domain } = authStore.user;
        const isExternalLink = hrefs.some(
            (href) => !href.startsWith(agency_domain),
        );

        // Set statuses based on the presence of external links
        additionalSEO.value[linkOutToExternalResourcesIndex].status =
            isExternalLink ? "correct" : "fail";
        additionalSEO.value[dofollowLinksToExternalResourcesIndex].status =
            isExternalLink ? "correct" : "fail";
    }

    // Find the index of the internal links in content in additionalSEO
    const internalLinksInContentIndex = additionalSEO.value.findIndex(
        (el) => el.slug === "internal-links-in-content",
    );

    if (internalLinksInContentIndex !== -1) {
        // Use a regular expression to find all href attributes
        const hrefs = [...pageContentText?.matchAll(/href="(.*?)"/g)].map(
            (match) => match[1],
        );

        const { agency_domain } = authStore.user;
        const isInternalLink = hrefs.some((href) =>
            href.startsWith(agency_domain),
        );

        // Set status based on the presence of internal links
        additionalSEO.value[internalLinksInContentIndex].status = isInternalLink
            ? "correct"
            : "fail";
    }

    // Find the index of the set focus keyword in additionalSEO
    const setFocusKeywordIndex = additionalSEO.value.findIndex(
        (el) => el.slug === "set-focus-keyword",
    );

    if (setFocusKeywordIndex !== -1) {
        const isInContent = focusKeywordsForOperation?.some((keyword) =>
            pageContentText?.includes(keyword),
        );

        // Set status based on the presence of focus keywords in content
        additionalSEO.value[setFocusKeywordIndex].status = isInContent
            ? "correct"
            : "fail";
    }

    // Find the index of the focus keyword near the beginning of SEO title in titleReadabilitySEO
    const focusKeywordNearBeginningOfSeoTitleIndex =
        titleReadabilitySEO.value.findIndex(
            (el) => el.slug === "focus-keyword-near-beginning-of-seo-title",
        );

    if (focusKeywordNearBeginningOfSeoTitleIndex !== -1) {
        const tenPercentLength = Math.floor(seoTitle.length * 0.9);
        const firstHalfTitle = seoTitle.slice(0, tenPercentLength);
        const isKeywordNearBeginning = focusKeywordsForOperation?.some(
            (keyword) => firstHalfTitle.includes(keyword),
        );

        // Set status based on the presence of focus keywords in the first half of the title
        titleReadabilitySEO.value[
            focusKeywordNearBeginningOfSeoTitleIndex
        ].status = isKeywordNearBeginning ? "correct" : "fail";
    }

    // Find the index of the SEO title that doesn't contain a number in titleReadabilitySEO
    const seoTitleDoesntContainNumberIndex =
        titleReadabilitySEO.value.findIndex(
            (el) => el.slug === "seo-title-doesnt-contain-number",
        );

    if (seoTitleDoesntContainNumberIndex !== -1) {
        // Check if the SEO title contains a number
        const containsNumber = seoTitle.match(/\d+/);

        // Set status based on the presence of a number in the title
        titleReadabilitySEO.value[seoTitleDoesntContainNumberIndex].status =
            containsNumber ? "correct" : "fail";
    }
};

// Helper function to set SEO status
const setSEOStatus = (status: string): void => {
    [
        ...basicSEO.value,
        ...additionalSEO.value,
        ...titleReadabilitySEO.value,
    ].forEach((el) => {
        el.status = status;
    });
};

watch(
    selectedKeywords,
    () => {
        errors.value.focusKeyword = "";
        checkFocusKeyword();
    },
    { deep: true },
);

watch(
    pageContent,
    () => {
        checkFocusKeyword();
    },
    { deep: true },
);
</script>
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
                class="w-[280px] overflow-y-auto small-scroll bg-white ml-auto h-full border-l border-base-30 pb-8"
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
                                <a> <HelpToolSvg /></a>
                            </span>
                        </label>
                        <v-select
                            ref="mySelect"
                            v-model="selectedKeywords"
                            :options="selectedKeywords"
                            :key="selectedKeywords.length"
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
                        <ValidationError :error="errors?.focusKeyword" />
                    </fieldset>
                </div>
                <div class="border-b border-base-20 my-4"></div>
                <div class="px-4">
                    <Accordion class="relative" :is-active="!expandFaq">
                        <template #AccodionTitle>
                            <strong class="font-medium text-sm">
                                Basic SEO

                                <span
                                    v-if="!basicSeoErrorCount"
                                    class="inline-block ml-1 text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-green bg-green-100"
                                >
                                    All Good
                                </span>
                                <span
                                    v-else
                                    class="inline-block ml-1 text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-red bg-red-100"
                                >
                                    {{ basicSeoErrorCount }}
                                    {{
                                        basicSeoErrorCount == 1
                                            ? "Error"
                                            : "Errors"
                                    }}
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
                                    <span>
                                        {{
                                            seo.status == "fail"
                                                ? seo.title
                                                : seo.alt
                                        }}
                                    </span>
                                    <span
                                        class="ml-0.5 inline-block align-middle text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <a> <HelpToolSvg /></a>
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
                                    v-if="!additionalSeoErrorCount"
                                    class="inline-block text-xs ml-1 font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-green bg-green-100"
                                >
                                    All Good
                                </span>
                                <span
                                    v-else
                                    class="inline-block text-xs ml-1 font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-red bg-red-100"
                                >
                                    {{ additionalSeoErrorCount }}
                                    {{
                                        additionalSeoErrorCount == 1
                                            ? "Error"
                                            : "Errors"
                                    }}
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
                                        {{
                                            seo.status == "fail"
                                                ? seo.title
                                                : seo.alt
                                        }}
                                    </span>
                                    <span
                                        class="inline-block align-middle text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <a> <HelpToolSvg /></a>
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
                                    v-if="!titleReadabilitySeoErrorCount"
                                    class="inline-block text-xs ml-1 font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-green bg-green-100"
                                >
                                    All Good
                                </span>
                                <span
                                    v-else
                                    class="inline-block text-xs ml-1 font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-red bg-red-100"
                                >
                                    {{ titleReadabilitySeoErrorCount }}
                                    {{
                                        titleReadabilitySeoErrorCount == 1
                                            ? "Error"
                                            : "Errors"
                                    }}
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
                                        {{
                                            seo.status == "fail"
                                                ? seo.title
                                                : seo.alt
                                        }}
                                    </span>
                                    <span
                                        class="inline-block align-middle text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <a> <HelpToolSvg /></a>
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
    -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='24' height='24' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M15 9L9 15M9 9L15 15M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z' stroke='%23E84B4B' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
    mask-image: url("data:image/svg+xml,%3Csvg width='24' height='24' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M15 9L9 15M9 9L15 15M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z' stroke='%23E84B4B' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E ");
}
:is(ol, ul) li.test-warning::before {
    background-color: #f0ad4e;
    -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='24' height='24' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12 8V12' stroke='%23F0AD4E' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M12 16H12.01' stroke='%23F0AD4E' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M2 22H22L12 2L2 22Z' stroke='%23F0AD4E' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
    mask-image: url("data:image/svg+xml,%3Csvg width='24' height='24' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12 8V12' stroke='%23F0AD4E' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M12 16H12.01' stroke='%23F0AD4E' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M2 22H22L12 2L2 22Z' stroke='%23F0AD4E' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
}
:is(ol, ul) :is(.test-fail, .test-correct, .test-warning)::before {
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
