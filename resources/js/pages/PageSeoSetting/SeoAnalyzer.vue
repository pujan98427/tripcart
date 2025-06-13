<script setup lang="ts">
import { ref, toRefs, onMounted, onUnmounted, watch, computed, nextTick } from "vue";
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
import ToolTip from "@/components/ToolTip.vue";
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
    width: {
        titleWidth: 0,
        maxTitleWidth: 580,
        descriptionWidth: 0,
        maxDescriptionWidth: 920,
    },
    preview: {
        title: "",
        description: "",
    },
});
const tripDetails = ref({});

const basicSEOValidator = ref([
    {
        title: "Focus Keyword not found in the SEO Title.",
        warning: "Don't forget to place the Focus Keyword in the SEO Title.",
        slug: "focus-keyword-to-seo-title",
        alt: "You're using the Focus Keyword in your SEO Title. Excellent!",
        status: "fail",
        tooltip:
            "An SEO Title is the main headline that appears in search results. Including the keyword in your SEO title helps your content rank higher and draw more clicks. Place it early and keep the title short and clear for best results.",
        centerMode: true,
    },
    {
        title: "Focus Keyword not found in the SEO Meta Description.",
        warning:
            "Don't forget to include the Focus Keyword in the SEO Meta Description.",
        slug: "focus-keyword-to-seo-meta-description",
        alt: "You've included the Focus Keyword in the Meta Description. Awesome!",
        status: "fail",
        tooltip:
            "SEO Meta Descriptions are short summaries that appear under the title in search engine results. Add your keyword in the SEO meta description to match user searches and grab attention. Keep it brief and informative to encourage clicks and improve your post's performance.",
        centerMode: true,
    },
    {
        title: "Make sure to include the Focus Keyword in the SEO URL.",
        warning: "Make sure to include the Focus Keyword in the SEO URL.",
        slug: "focus-keyword-in-url",
        alt: "Focus Keyword is used in the SEO URL. Fantastic!",
        status: "fail",
        tooltip:
            "An SEO URL is an optimized web address with keywords that help search engines understand the page's content. Include the keyword in your SEO URL to make it clear and relevant for both users and search engines. A keyword-rich URL helps improve rankings and click-through rates.",
        centerMode: true,
    },
    {
        title: "Focus Keyword should appear at the beginning of your content.",
        warning:
            "Focus Keyword should appear at the beginning of your content.",
        slug: "focus-keyword-at-beginning-of-content",
        alt: "Focus Keyword shows up in the first 10% of the content.",
        status: "fail",
    },
    {
        title: "Focus Keyword isn't used in the content. Try including it.",
        warning:
            "Include the Focus Keyword consistently throughout your content.",
        slug: "focus-keyword-in-content",
        alt: "The Focus Keyword is present throughout the content.",
        status: "fail",
    },
    {
        title: "Word Count: {word_count}. Make sure your content is at least 600 words long.",
        warning:
            "Content is {word_count} words long. Consider using at least 600 words.",
        slug: "content-word-count",
        alt: "Word Count: {word_count}. Congrats, your content is at least 600 words!",
        status: "fail",
    },
]);
const additionalSEOValidator = ref([
    {
        title: "You haven't used the Focus Keyword in any of the subheadings.",
        warning:
            "Make sure your subheadings (H2, H3, H4, etc.) include the Focus Keyword.",
        slug: "focus-keyword-in-subheadings",
        alt: "The Focus Keyword is present in the subheading/s.",
        status: "fail",
        tooltip:
            "Subheadings are smaller titles used to divide content into sections. They make reading easier and help show search engines what your content is about. Focus keywords in subheadings help search engines understand the content structure improving their relevance for searches.",
        rightMode: true,
    },
    {
        title: "Make sure to include the Focus Keyword in the image alt text.",
        warning:
            "Make sure to include the Focus Keyword in the image alt text.",
        slug: "focus-keyword-in-image-alt",
        alt: "Image alt text includes Focus Keyword. Good job!",
        status: "fail",
        tooltip:
            "Image alt text is a short description of an image on a webpage. It helps search engines understand the image and makes it more accessible for people who can't see the image. Adding the focus keyword to your image alt text helps search engines understand your images and rank your content better.",
        centerMode: true,
    },
    {
        title: "The Keyword Density is 0. Try to reach around 1%.",
        warning: "The Keyword Density is 0. Try to reach around 1%.",
        slug: "keyword-density",
        alt: "Keyword Density is {focus_keyword_density}. Perfect balance!",
        status: "fail",
        tooltip:
            "Keyword Density is the number of times the keyword appears in your content. Adjust your keyword usage to keep it balanced. Use the focus keyword enough to show relevance. But, don't overdo it. It can hurt readability and SEO.",
    },
    {
        title: "URL Length: {slug_character_count}. The URL is longer than recommended.",
        warning:
            "URL Length: {slug_character_count}. A longer URL is recommended. Consider lengthening it.",
        slug: "url-character-count",
        alt: "URL Length: {slug_character_count}. The URL is {slug_character_count} characters long. Perfect!",
        status: "fail",
        tooltip:
            "URL length refers to how many characters are in a webpage's address (URL). Keep your URL length optimal. A well-balanced URL is easier for users and search engines to read, improving both user experience and SEO.",
        centerMode: true,
    },
    {
        title: "Remember to add external links in the content.",
        warning: "Remember to add external links in the content.",
        slug: "link-out-to-external-resources",
        alt: "The content contains at least 1 external link.",
        status: "fail",
        tooltip:
            "External links are hyperlinks in your content that lead to pages on other websites. Including external links to your content adds credibility and context. ",
    },
    {
        title: "Your content contains at least 1 external link, but it is marked as nofollow. Change it to Dofollow.",
        warning: "Make sure to include DoFollow links to external resources.",
        slug: "dofollow-links-to-external-resources",
        alt: "Your content contains at least 1 external link that is DoFollow.",
        status: "fail",
        tooltip:
            "DoFollow links let search engines follow and pass ranking power to the linked page, improving its SEO. NoFollow links don't pass ranking power, signaling search engines not to index them. ",
        centerMode: true,
    },
    {
        title: "Remember to add internal links in the content.",
        warning: "Remember to add internal links in the content.",
        slug: "internal-links-in-content",
        alt: "You are linking to other resources on your website which is great.",
        status: "fail",
        tooltip:
            "Internal links are hyperlinks within your content that connect to other pages on the same website.  Add internal links to your content to connect related pages on your site—help search engines understand your site structure and improve user navigation. ",
    },
    {
        title: "Set a Focus Keyword for this content.",
        warning: "Your content needs a Focus Keyword. Add one.",
        slug: "set-focus-keyword",
        alt: "You've never used this Focus Keyword before. Bravo!",
        status: "fail",
        tooltip:
            "Ensure your content includes a keyword to define its main topic. Using unique keywords helps diversify your content. Repeated use of keywords signals consistency to search engines.",
    },
]);
const titleReadabilitySEOValidator = ref([
    {
        title: "The Focus Keyword does not appear at the beginning of the SEO Title.",
        warning:
            "Ensure the Focus Keyword is positioned at the beginning of the SEO Title.",
        slug: "focus-keyword-near-beginning-of-seo-title",
        alt: "The Focus Keyword is appropriately placed at the beginning of your SEO Title.",
        status: "fail",
    },
    {
        title: "Consider including a number in the SEO Title.",
        warning: "Consider including a number in the SEO Title.",
        slug: "seo-title-doesnt-contain-number",
        alt: "The SEO Title includes a number.",
        status: "fail",
    },
]);

// Create deep copies of the original validators
const basicSEO = ref(JSON.parse(JSON.stringify(basicSEOValidator.value)));
const additionalSEO = ref(
    JSON.parse(JSON.stringify(additionalSEOValidator.value)),
);
const titleReadabilitySEO = ref(
    JSON.parse(JSON.stringify(titleReadabilitySEOValidator.value)),
);

const reservedFocusKeywords = ref([]);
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
            typedKeyword.value = "";
            // Focus the input after adding keyword
            nextTick(() => {
                mySelect.value.search = '';
                mySelect.value.$refs.search.focus();
            });
        } else {
            errors.value.focusKeyword =
                "You may include up to five target keywords for optimal focus.";
        }
    }
    typedKeyword.value = "";
};

onMounted(async () => {
    onEvent("save-focus-keyword", () => {
        storeFocusKeyword(props.pageType, props.pageId, selectedKeywords.value);
    });
    onEvent("seo-synchronizer", (data) => {
        seoData.value.title = data.title;
        seoData.value.description = data.description;
        checkTextWidth(data.title, data.description);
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
// Function to measure text width with specified font properties
const canvas = document.createElement("canvas");
const context = canvas.getContext("2d");
const getTextWidth = (text, fontStyle) => {
    context.font = fontStyle;
    return Math.ceil(context.measureText(text).width);
};

// Function to check text width
const checkTextWidth = (title, description) => {
    const titleFontStyle = "normal 400 20px Arial, sans-serif";
    const descriptionFontStyle = "normal 400 14px Arial, sans-serif";

    seoData.value.width.titleWidth = getTextWidth(title, titleFontStyle);
    seoData.value.width.descriptionWidth = getTextWidth(
        description,
        descriptionFontStyle,
    );

    if (seoData.value.width.titleWidth > seoData.value.width.maxTitleWidth) {
        seoData.value.preview.title = truncateTextToFit(
            title,
            seoData.value.width.maxTitleWidth,
            titleFontStyle,
        );
    } else {
        seoData.value.preview.title = title;
    }

    if (
        seoData.value.width.descriptionWidth >
        seoData.value.width.maxDescriptionWidth
    ) {
        seoData.value.preview.description = truncateTextToFit(
            description,
            seoData.value.width.maxDescriptionWidth,
            descriptionFontStyle,
        );
    } else {
        seoData.value.preview.description = description;
    }
};

// Function to truncate text to fit within the maximum width
const truncateTextToFit = (text, maxWidth, fontStyle) => {
    let truncatedText = text;
    let width = getTextWidth(truncatedText, fontStyle);

    while (width > maxWidth && truncatedText.length > 0) {
        truncatedText = truncatedText.slice(0, -1); // Remove last character
        width = getTextWidth(truncatedText + " ...", fontStyle); // Measure with ellipsis
    }

    return truncatedText + (width > maxWidth ? "" : " ...");
};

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
            reservedFocusKeywords.value =
                response?.data?.data?.reserved_focus_keywords ?? [];
        }
        checkTextWidth(seoData.value.title, seoData.value.description);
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
              if (block === undefined) return;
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

function seoStatusCount(seoArray, status) {
    return computed(
        () => seoArray.value.filter((el) => el.status === status).length,
    );
}

// Usage:
const basicSeoWarningCount = seoStatusCount(basicSEO, "warning");
const additionalSeoWarningCount = seoStatusCount(additionalSEO, "warning");
const titleReadabilitySeoWarningCount = seoStatusCount(
    titleReadabilitySEO,
    "warning",
);
const basicSeoErrorCount = seoStatusCount(basicSEO, "fail");
const additionalSeoErrorCount = seoStatusCount(additionalSEO, "fail");
const titleReadabilitySeoErrorCount = seoStatusCount(
    titleReadabilitySEO,
    "fail",
);

const checkFocusKeyword = async (): void => {
    basicSEO.value = JSON.parse(JSON.stringify(basicSEOValidator.value));
    additionalSEO.value = JSON.parse(
        JSON.stringify(additionalSEOValidator.value),
    );
    titleReadabilitySEO.value = JSON.parse(
        JSON.stringify(titleReadabilitySEOValidator.value),
    );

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
        setSEOStatus("warning");
    }
    // Process focus keywords
    const focusKeywordsForOperation = selectedKeywords.value.map((keyword) =>
        keyword.trim().toLowerCase(),
    );

    // Find the index of the focus keyword to SEO title in basicSEO
    const focusKeywordToSeoTitleIndex = basicSEO.value.findIndex(
        (el) => el.slug === "focus-keyword-to-seo-title",
    );

    if (focusKeywordsForOperation.length) {
        if (focusKeywordToSeoTitleIndex !== -1) {
            const isKeywordInTitle = focusKeywordsForOperation?.some(
                (keyword) => seoTitle.includes(keyword),
            );
            // Update the status based on whether the keyword is in the title
            basicSEO.value[focusKeywordToSeoTitleIndex].status =
                isKeywordInTitle ? "correct" : "fail";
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
            const isKeywordInUrl = focusKeywordsForOperation?.some(
                (keyword) => {
                    const partialSlug = keyword
                        .trim()
                        .toLowerCase()
                        .replace(/\s+/g, "-")
                        .replace(/[^a-z0-9-]/g, "")
                        .replace(/-{2,}/g, "-");
                    return props.url.includes(partialSlug);
                },
            );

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
            const maxLength = focusKeywordsForOperation.length
                ? Math.max(
                      ...focusKeywordsForOperation.map(
                          (item) => item.split(" ").length,
                      ),
                  )
                : 0;
            const contentLength = pageContentText?.split(/\s+/)?.length ?? 0;
            let percentLengthOperand = 0.1;
            if (maxLength * 10 > contentLength) {
                percentLengthOperand = 100;
            }
            const tenPercentLength = Math.floor(
                pageContentText?.length * percentLengthOperand,
            ); // percentLengthOperand% of the content length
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
            const isStartWith = focusKeywordsForOperation?.some(
                (keyword) =>
                    pageContentText
                        ?.toLowerCase()
                        .startsWith(keyword.toLowerCase()), // case-insensitive check
            );
            // Set alt text if the focus keyword starts the content
            if (isStartWith) {
                basicSEO.value[focusKeywordAtBeginningOfContentIndex].alt =
                    "Focus Keyword is included at the start of your content";
            }
        }

        // Find the index of the focus keyword in content in basicSEO
        const focusKeywordInContentIndex = basicSEO.value.findIndex(
            (el) => el.slug === "focus-keyword-in-content",
        );

        if (focusKeywordInContentIndex !== -1) {
            // Check if any focus keywords are present in the page content
            const isKeywordInContent = focusKeywordsForOperation?.some(
                (keyword) => pageContentText?.includes(keyword),
            );

            // Update the status based on whether the keyword is in the content
            basicSEO.value[focusKeywordInContentIndex].status =
                isKeywordInContent ? "correct" : "fail";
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
            const isInHeaderContent = focusKeywordsForOperation?.some(
                (keyword) => headerContext?.includes(keyword),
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
                    .map((el) =>
                        el.data.alt?.replaceAll("-", " ").toLowerCase(),
                    )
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
            const combinationAppears = focusKeywordsForOperation.length
                ? pageContentText?.match(
                      new RegExp(focusKeywordsForOperation.join("|"), "gi"),
                  )?.length || 0 // Default to 0 if null
                : 0;
            const wordCount = pageContentText?.split(/\s+/)?.length;
            const keywordDensity = focusKeywordsForOperation.length
                ? ((combinationAppears / wordCount) * 100).toFixed(2)
                : "0.00";

            if (combinationAppears) {
                if (Number(keywordDensity) <= 0.5) {
                    additionalSEO.value[keywordDensityIndex].warning =
                        `Keyword Density is low at ${keywordDensity}; consider adding the Focus Keyword more frequently.`;
                    additionalSEO.value[keywordDensityIndex].status = "warning";
                } else if (Number(keywordDensity) > 2.5) {
                    additionalSEO.value[keywordDensityIndex].title =
                        `Your Keyword Density is too high at ${keywordDensity}; aim to bring it down to about 1%.`;
                    additionalSEO.value[keywordDensityIndex].status = "fail";
                } else {
                    additionalSEO.value[keywordDensityIndex].alt =
                        `Keyword Density is ${keywordDensity}. Perfect balance!`;
                    additionalSEO.value[keywordDensityIndex].status = "correct";
                }
            } else {
                additionalSEO.value[keywordDensityIndex].title =
                    additionalSEO.value[keywordDensityIndex].warning =
                        "The Keyword Density is 0. Try to reach around 1%.";
                additionalSEO.value[keywordDensityIndex].alt =
                    "Keyword Density is {focus_keyword_density}. Perfect balance!";
                additionalSEO.value[keywordDensityIndex].status = "fail";
            }
        }

        // Find the index of the set focus keyword in additionalSEO
        const setFocusKeywordIndex = additionalSEO.value.findIndex(
            (el) => el.slug === "set-focus-keyword",
        );

        if (setFocusKeywordIndex !== -1) {
            const isInContent = focusKeywordsForOperation?.some((keyword) =>
                pageContentText?.includes(keyword),
            );

            const isInReserved = focusKeywordsForOperation?.some((keyword) =>
                reservedFocusKeywords.value?.includes(keyword),
            );
            if (isInReserved) {
                additionalSEO.value[setFocusKeywordIndex].status = "fail";
                additionalSEO.value[setFocusKeywordIndex].title =
                    "You've already used this Focus Keyword in past content.";
            } else {
                additionalSEO.value[setFocusKeywordIndex].status = isInContent
                    ? "correct"
                    : "warning";
            }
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
    }

    // Find the index of the content word count in basicSEO
    const contentWordCountIndex = basicSEO.value.findIndex(
        (el) => el.slug === "content-word-count",
    );

    if (contentWordCountIndex !== -1) {
        const wordCount = pageContentText?.split(/\s+/)?.length;

        // Replace placeholders with the word count
        basicSEO.value[contentWordCountIndex].warning = basicSEO.value[
            contentWordCountIndex
        ].warning.replaceAll("{word_count}", wordCount);
        basicSEO.value[contentWordCountIndex].title = basicSEO.value[
            contentWordCountIndex
        ].title.replaceAll("{word_count}", wordCount);
        basicSEO.value[contentWordCountIndex].alt = basicSEO.value[
            contentWordCountIndex
        ].alt.replaceAll("{word_count}", wordCount);

        // Update the status based on word count
        basicSEO.value[contentWordCountIndex].status =
            wordCount >= 600 ? "correct" : "fail";
    }

    // Find the index of the URL character count in additionalSEO
    const urlCharacterCountIndex = additionalSEO.value.findIndex(
        (el) => el.slug === "url-character-count",
    );

    if (urlCharacterCountIndex !== -1) {
        const slugCharacterCount = props.url.length;
        // Replace placeholders in title and alt
        additionalSEO.value[urlCharacterCountIndex].title = additionalSEO.value[
            urlCharacterCountIndex
        ].title.replaceAll("{slug_character_count}", slugCharacterCount);
        additionalSEO.value[urlCharacterCountIndex].alt = additionalSEO.value[
            urlCharacterCountIndex
        ].alt.replaceAll("{slug_character_count}", slugCharacterCount);

        // Set status based on character count
        additionalSEO.value[urlCharacterCountIndex].status =
            slugCharacterCount <= 75 ? "correct" : "fail";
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
            isExternalLink ? "correct" : "warning";
        additionalSEO.value[dofollowLinksToExternalResourcesIndex].status =
            isExternalLink ? "correct" : "warning";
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

function getBadgeStatus(errorCount, warningCount) {
    if (errorCount === 0 && warningCount === 0) {
        return { label: "All Good", class: "text-alert-green bg-green-100" };
    } else if (errorCount > 0) {
        const errorLabel = `${errorCount} ${errorCount === 1 ? "Error" : "Errors"}`;
        return { label: errorLabel, class: "text-white bg-[#E84B4B]" };
    } else if (warningCount > 0) {
        const warningLabel = `${warningCount} ${warningCount === 1 ? "Warning" : "Warnings"}`;
        return { label: warningLabel, class: "text-white bg-alert-yellow" };
    }
    return null;
}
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
            class="fixed top-[76px] bottom-0 right-0 left-auto w-auto z-[99999]"
        >
            <div
                class="w-[357px] box-border overflow-y-auto small-scroll bg-white ml-auto h-full border-l border-base-20 pb-8"
            >
                <div class="flex items-center justify-between px-4 py-3">
                    <strong class="font-medium text-sm">SEO Analyzer </strong>
                    <span
                        class="w-4 h-4 inline-flex cursor-pointer text-base-100 hover:text-alert-red"
                        @click="closeSeoAnalyzer"
                    >
                        <CrossSvg />
                    </span>
                </div>
                <div class="border-b border-base-20 mb-4"></div>
                <div class="px-4">
                    <strong class="font-medium text-sm"> Preview </strong>
                    <a
                        href=""
                        class="text-[13px] truncate mt-3 block text-base-90 hover:text-primary-100"
                        target="_blank"
                    >
                        {{ url }}
                    </a>
                    <h3 class="text-primary-100 text-base mt-1">
                        {{ seoData?.preview?.title }}
                    </h3>
                    <p class="text-sm text-base-80 mt-1">
                        {{ seoData?.preview?.description }}
                    </p>

                    <Button
                        @click="handleSeoModal"
                        class="mt-4 px-6 py-2 !text-sm"
                    >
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
                                <span
                                    class="inline-block text-base-50 group relative cursor-pointer"
                                >
                                    <HelpToolSvg />
                                    <ToolTip
                                        :centerMode="true"
                                        class="!max-w-[200px]"
                                        >A focus keyword is the main word or
                                        phrase that helps search engines
                                        understand what your page is about.
                                        Using many focus keywords improves your
                                        page's visibility in search results.
                                    </ToolTip>
                                </span>
                            </span>
                        </label>
                        <v-select
                            ref="mySelect"
                            v-model="selectedKeywords"
                            :key="selectedKeywords.length"
                            class="w-full mt-2 text-sm focus-keyword-select"
                            placeholder="Focus Keyword"
                            select-on-tab
                            multiple
                            :dropdown-should-open="() => false"
                            :components="{
                                OpenIndicator: () => null,
                            }"
                            @search="onSearch"
                            @keyup.enter="addKeyword"
                        >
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
                                    v-if="
                                        getBadgeStatus(
                                            basicSeoErrorCount,
                                            basicSeoWarningCount,
                                        )
                                    "
                                    :class="`inline-block ml-1 text-xs align-text-bottom font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize ${getBadgeStatus(basicSeoErrorCount, basicSeoWarningCount).class}`"
                                >
                                    {{
                                        getBadgeStatus(
                                            basicSeoErrorCount,
                                            basicSeoWarningCount,
                                        ).label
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
                                    <span class="font-medium">
                                        {{
                                            seo.status == "fail"
                                                ? seo.title
                                                : seo.status == "warning"
                                                  ? seo.warning
                                                  : seo.alt
                                        }}
                                    </span>
                                    <span
                                        v-if="seo.tooltip"
                                        class="inline-block align-middle text-base-50 ml-1 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <span
                                            class="inline-block text-base-50 group relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                v-if="
                                                    seo.centerMode &&
                                                    !(
                                                        seoIndex == 0 &&
                                                        seo.status == 'fail'
                                                    )
                                                "
                                                :centerMode="true"
                                                class="!max-w-[200px]"
                                                >{{ seo.tooltip }}
                                            </ToolTip>
                                            <ToolTip
                                                v-if="seo.rightMode"
                                                :rightMode="true"
                                                class="!max-w-[200px]"
                                                >{{ seo.tooltip }}
                                            </ToolTip>
                                            <ToolTip
                                                v-if="
                                                    !seo.rightMode &&
                                                    !seo.centerMode
                                                "
                                                class="!max-w-[200px]"
                                                >{{ seo.tooltip }}
                                            </ToolTip>
                                            <ToolTip
                                                v-if="
                                                    seoIndex == 0 &&
                                                    seo.status == 'fail'
                                                "
                                                class="!max-w-[200px]"
                                                >{{ seo.tooltip }}
                                            </ToolTip>
                                        </span>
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
                                    v-if="
                                        getBadgeStatus(
                                            titleReadabilitySeoErrorCount,
                                            titleReadabilitySeoWarningCount,
                                        )
                                    "
                                    :class="`inline-block ml-1 text-xs align-text-bottom  font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize ${getBadgeStatus(titleReadabilitySeoErrorCount, titleReadabilitySeoWarningCount).class}`"
                                >
                                    {{
                                        getBadgeStatus(
                                            titleReadabilitySeoErrorCount,
                                            titleReadabilitySeoWarningCount,
                                        ).label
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
                                    <span class="font-medium">
                                        {{
                                            seo.status == "fail"
                                                ? seo.title
                                                : seo.status == "warning"
                                                  ? seo.warning
                                                  : seo.alt
                                        }}
                                    </span>
                                    <span
                                        v-if="seo.tooltip"
                                        class="inline-block align-middle text-base-50 ml-1 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <span
                                            class="inline-block text-base-50 group relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                :centerMode="true"
                                                class="!max-w-[200px]"
                                                >{{ seo.tooltip }}
                                            </ToolTip>
                                        </span>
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
                                Advanced SEO
                                <span
                                    v-if="
                                        getBadgeStatus(
                                            additionalSeoErrorCount,
                                            additionalSeoWarningCount,
                                        )
                                    "
                                    :class="`inline-block ml-1 text-xs align-text-bottom  font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize ${getBadgeStatus(additionalSeoErrorCount, additionalSeoWarningCount).class}`"
                                >
                                    {{
                                        getBadgeStatus(
                                            additionalSeoErrorCount,
                                            additionalSeoWarningCount,
                                        ).label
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
                                    <span class="font-medium">
                                        {{
                                            seo.status == "fail"
                                                ? seo.title
                                                : seo.status == "warning"
                                                  ? seo.warning
                                                  : seo.alt
                                        }}
                                    </span>
                                    <span
                                        v-if="seo.tooltip"
                                        class="inline-block align-middle text-base-50 ml-1 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <span
                                            class="inline-block text-base-50 group relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                v-if="seo.centerMode"
                                                :centerMode="true"
                                                class="!max-w-[200px]"
                                                >{{ seo.tooltip }}
                                            </ToolTip>
                                            <ToolTip
                                                v-if="
                                                    seo.rightMode &&
                                                    !(
                                                        seo.status ==
                                                            'correct' &&
                                                        additionalIndex == 0
                                                    )
                                                "
                                                :rightMode="true"
                                                class="!max-w-[200px]"
                                                >{{ seo.tooltip }}
                                            </ToolTip>
                                            <ToolTip
                                                v-if="
                                                    !seo.rightMode &&
                                                    !seo.centerMode
                                                "
                                                class="!max-w-[200px]"
                                                >{{ seo.tooltip }}
                                            </ToolTip>
                                            <ToolTip
                                                v-if="
                                                    seo.status == 'correct' &&
                                                    additionalIndex == 0
                                                "
                                                :centerMode="true"
                                                class="!max-w-[200px]"
                                                >{{ seo.tooltip }}
                                            </ToolTip>
                                        </span>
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
    background-color: #12b76a;
    -webkit-mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 20 20' fill='none'%3E%3Cmask id='mask0_6529_357' style='mask-type:alpha' maskUnits='userSpaceOnUse' x='0' y='0' width='20' height='20'%3E%3Crect width='20' height='20' fill='%23D9D9D9'/%3E%3C/mask%3E%3Cg mask='url(%23mask0_6529_357)'%3E%3Cpath d='M8.83335 13.8332L14.7084 7.95817L13.5417 6.7915L8.83335 11.4998L6.45835 9.12484L5.29169 10.2915L8.83335 13.8332ZM10 18.3332C8.84724 18.3332 7.76391 18.1144 6.75002 17.6769C5.73613 17.2394 4.85419 16.6457 4.10419 15.8957C3.35419 15.1457 2.76044 14.2637 2.32294 13.2498C1.88544 12.2359 1.66669 11.1526 1.66669 9.99984C1.66669 8.84706 1.88544 7.76373 2.32294 6.74984C2.76044 5.73595 3.35419 4.854 4.10419 4.104C4.85419 3.354 5.73613 2.76025 6.75002 2.32275C7.76391 1.88525 8.84724 1.6665 10 1.6665C11.1528 1.6665 12.2361 1.88525 13.25 2.32275C14.2639 2.76025 15.1459 3.354 15.8959 4.104C16.6459 4.854 17.2396 5.73595 17.6771 6.74984C18.1146 7.76373 18.3334 8.84706 18.3334 9.99984C18.3334 11.1526 18.1146 12.2359 17.6771 13.2498C17.2396 14.2637 16.6459 15.1457 15.8959 15.8957C15.1459 16.6457 14.2639 17.2394 13.25 17.6769C12.2361 18.1144 11.1528 18.3332 10 18.3332Z' fill='%2312B76A'/%3E%3C/g%3E%3C/svg%3E");
}
:is(ol, ul) li.test-fail::before {
    background-color: #f04438;
    -webkit-mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 20 20' fill='none'%3E%3Cmask id='mask0_6529_357' style='mask-type:alpha' maskUnits='userSpaceOnUse' x='0' y='0' width='20' height='20'%3E%3Crect width='20' height='20' fill='%23D9D9D9'/%3E%3C/mask%3E%3Cg mask='url(%23mask0_6529_357)'%3E%3Csvg width='20' height='20' viewBox='0 0 20 20' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cmask id='mask0_6672_449' style='mask-type:alpha' maskUnits='userSpaceOnUse' x='0' y='0' width='20' height='20'%3E%3Crect width='20' height='20' fill='%23D9D9D9'/%3E%3C/mask%3E%3Cg mask='url(%23mask0_6672_449)'%3E%3Cpath d='M6.99999 14.1667L9.99999 11.1667L13 14.1667L14.1667 13.0001L11.1667 10.0001L14.1667 7.00008L13 5.83341L9.99999 8.83342L6.99999 5.83341L5.83332 7.00008L8.83332 10.0001L5.83332 13.0001L6.99999 14.1667ZM9.99999 18.3334C8.84721 18.3334 7.76388 18.1147 6.74999 17.6772C5.7361 17.2397 4.85416 16.6459 4.10416 15.8959C3.35416 15.1459 2.76041 14.264 2.32291 13.2501C1.88541 12.2362 1.66666 11.1529 1.66666 10.0001C1.66666 8.8473 1.88541 7.76397 2.32291 6.75008C2.76041 5.73619 3.35416 4.85425 4.10416 4.10425C4.85416 3.35425 5.7361 2.7605 6.74999 2.323C7.76388 1.8855 8.84721 1.66675 9.99999 1.66675C11.1528 1.66675 12.2361 1.8855 13.25 2.323C14.2639 2.7605 15.1458 3.35425 15.8958 4.10425C16.6458 4.85425 17.2396 5.73619 17.6771 6.75008C18.1146 7.76397 18.3333 8.8473 18.3333 10.0001C18.3333 11.1529 18.1146 12.2362 17.6771 13.2501C17.2396 14.264 16.6458 15.1459 15.8958 15.8959C15.1458 16.6459 14.2639 17.2397 13.25 17.6772C12.2361 18.1147 11.1528 18.3334 9.99999 18.3334Z' fill='%23F04438'/%3E%3C/g%3E%3C/svg%3E%3C/g%3E%3C/svg%3E");
}

:is(ol, ul) li.test-warning::before {
    background-color: #f79009;
    -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cg clip-path='url(%23clip0_6529_382)'%3E%3Cpath d='M10 1.66675C5.39762 1.66675 1.66666 5.39771 1.66666 10.0001C1.66666 14.6025 5.39762 18.3334 9.99999 18.3334C14.6024 18.3334 18.3333 14.6025 18.3333 10.0001C18.3333 5.39771 14.6024 1.66675 10 1.66675ZM10 15.8334C9.53913 15.8334 9.16666 15.4609 9.16666 15.0001C9.16666 14.5392 9.53913 14.1667 10 14.1667C10.4609 14.1667 10.8333 14.5392 10.8333 15.0001C10.8333 15.4609 10.4609 15.8334 10 15.8334ZM10.8333 11.6667H9.16666V5.83341H10.8333V11.6667Z' fill='%23F79009'/%3E%3C/g%3E%3C/svg%3E");
    mask-image: url("data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cg clip-path='url(%23clip0_6529_382)'%3E%3Cpath d='M10 1.66675C5.39762 1.66675 1.66666 5.39771 1.66666 10.0001C1.66666 14.6025 5.39762 18.3334 9.99999 18.3334C14.6024 18.3334 18.3333 14.6025 18.3333 10.0001C18.3333 5.39771 14.6024 1.66675 10 1.66675ZM10 15.8334C9.53913 15.8334 9.16666 15.4609 9.16666 15.0001C9.16666 14.5392 9.53913 14.1667 10 14.1667C10.4609 14.1667 10.8333 14.5392 10.8333 15.0001C10.8333 15.4609 10.4609 15.8334 10 15.8334ZM10.8333 11.6667H9.16666V5.83341H10.8333V11.6667Z' fill='%23F79009'/%3E%3C/g%3E%3C/svg%3E");
}

:is(ol, ul) :is(.test-fail, .test-correct, .test-warning)::before {
    -webkit-mask-size: contain;
    mask-size: contain;
    width: 20px;
    height: 20px;
    content: "";
    position: absolute;
    top: 0;
    left: 0;
}
.focus-keyword-select input.vs__search {
    width: 100px;
}
</style>
