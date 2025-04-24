<!-- This script tag is used without 'setup' attribute to import components. -->
<!--This code block will not work in script with 'setup' attribute below this code.-->
<script lang="ts">
import {
    HeaderDefaultComponent,
    HeaderOneComponent,
    HeaderTwoComponent,
    HeaderThreeComponent,
    HeaderFourComponent,
    FooterDefaultComponent,
    ActivitiesDefaultComponent,
    ActivitiesOneComponent,
    DestinationsDefaultComponent,
    DestinationsOneComponent,
    DestinationsTwoComponent,
    FeatureSectionDefaultComponent,
    HeroDefaultComponent,
    CallToActionDefaultComponent,
    TourPackagesThreeComponent,
    TourPackagesDefaultComponent,
    TripGalleryDefaultComponent,
    AboutDefaultComponent,
    AboutOneComponent,
    AboutTwoComponent,
    BlogDefaultComponent,
    BlogOneComponent,
    ClientsAndPartnersDefaultComponent,
    TourPackagesOneComponent,
    TourPackagesTwoComponent,
    TopFooterDefaultComponent,
    TopFooterOneComponent,
    TopFooterTwoComponent,
    MidFooterDefaultComponent,
    MidFooterOneComponent,
    MidFooterTwoComponent,
    HtmlBlockDefaultComponent,
    pascalCase,
} from "../Editor/helpers/builderBlockImporter";
import { FacebookLoader } from "vue-content-loader";
import { set } from "vue/types/umd";
export default {
    components: {
        HeaderDefaultComponent,
        HeaderOneComponent,
        HeaderTwoComponent,
        HeaderThreeComponent,
        HeaderFourComponent,
        FooterDefaultComponent,
        ActivitiesDefaultComponent,
        ActivitiesOneComponent,
        DestinationsDefaultComponent,
        DestinationsOneComponent,
        DestinationsTwoComponent,
        FeatureSectionDefaultComponent,
        HeroDefaultComponent,
        CallToActionDefaultComponent,
        TourPackagesThreeComponent,
        TourPackagesDefaultComponent,
        TripGalleryDefaultComponent,
        AboutDefaultComponent,
        AboutOneComponent,
        AboutTwoComponent,
        BlogDefaultComponent,
        ClientsAndPartnersDefaultComponent,
        BlogOneComponent,
        TourPackagesOneComponent,
        TourPackagesTwoComponent,
        TopFooterDefaultComponent,
        TopFooterOneComponent,
        TopFooterTwoComponent,
        MidFooterDefaultComponent,
        MidFooterOneComponent,
        MidFooterTwoComponent,
        HtmlBlockDefaultComponent,
    },
    inheritAttrs: false,
    methods: {
        getBlockComponent(blockCode) {
            if (blockCode) {
                return pascalCase(blockCode) + "Component";
            }
        },
    },
};
</script>

<script lang="ts" setup>
import {
    ref,
    onMounted,
    onUnmounted,
    reactive,
    watch,
    watchEffect,
    useAttrs,
    nextTick,
} from "vue";
import Layout from "@/layouts/Layout.vue";
import Header from "./component/Header/Header.vue";
import EditorAside from "./component/asideNav/EditorAside.vue";
import { useBuilderStore } from "@/store/useBuilderStore.js";
import { fetchGlobalSettings } from "@/services/global_setting/index.ts";
import { globalSetting } from "@/services/global_setting/type.ts";
import DeleteModal from "@/components/DeleteModal.vue";
import Modal from "@/components/Modal.vue";
import ScrollToTop from "./component/ScrollToTop/Index.vue";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import { Image } from "@/services/gallery/types.ts";
import { useEventBus } from "@/eventBus";
import TemplateLibrary from "./component/template-library/TemplateLibrary.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import EditorSelection from "@/pages/Editor/component/Selection/EditorSelection.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import { useAccountStore } from "@/store/account.store.ts";
import { useAuthStore } from "@/store/useAuthStore.ts";
import Iframe from "@/components/Iframe/Iframe.vue";
import { useRoute } from "vue-router";

const route = useRoute();
const { emitEvent, onEvent, offEvent } = useEventBus();
const builderStore = useBuilderStore();
const accountStore = useAccountStore();
const authStore = useAuthStore();
const responsiveSize = ref("desktop");
const attrs = useAttrs();
let iframeMutationObserver: MutationObserver | null = null;

onMounted(() => {
    onEvent("removeSeoSelectedImage", (data) => {
        removeSeoSelectedImage(data?.socialType);
    });
    onEvent("responsiveToggler", (data) => {
        if (data == "desktop") {
            responsiveSize.value = "desktop";
        } else if (data == "tablet") {
            responsiveSize.value = "tablet";
        } else if (data == "mobile") {
            responsiveSize.value = "mobile";
        }
    });

    getSetting();

    // Initial scroll if hash exists
    if (route.hash) {
        const id = route.hash.substring(1);
        // Add slight delay to ensure iframe content is loaded
        setTimeout(() => scrollToElement(id), 500);
        setTimeout(() => initializeScrollAnimations(), 500);
    } else {
        // Initialize animations even without a hash
        setTimeout(() => initializeScrollAnimations(), 500);
    }

    // Setup MutationObserver for iframe content changes
    setupIframeObserver();
});

onUnmounted(() => {
    offEvent("removeSeoSelectedImage");
    // Disconnect the observer when the component is unmounted
    if (iframeMutationObserver) {
        iframeMutationObserver.disconnect();
    }
});
const globalSettings = reactive<globalSetting>({
    color_setting: [],
    typography_setting: [],
    scroll_to_top_setting: [],
});
const showDeleteModal = ref(false);
const toggleCustomizer = ref(true);
const previousBlockLayoutIndexForSettings = ref(null);
const imageModal = ref(false);
const asideFeature = ref(null);
const clickedImage = ref(null);
const repeatorImage = ref(false);
const imageIndex = ref(0);
const secondaryImage = ref(false);
const repeatorIndex = ref(0);
const blockIndex = ref(0);
const isFieldSet = ref(false);

function handleCustomizer() {
    toggleCustomizer.value = !toggleCustomizer.value;
    emitEvent("sideBarToggler", toggleCustomizer.value);
}

function handleCustomizerForBlockLayout(blockLayout, index) {
    if (
        builderStore.openSettingTab === true &&
        index === previousBlockLayoutIndexForSettings.value
    ) {
        toggleCustomizer.value = false;
        builderStore.openSettingTab = false;
        return;
    }

    if (toggleCustomizer.value === false) {
        toggleCustomizer.value = true;
    }

    builderStore.openSettingTab = false;
    builderStore.changeSettingTab(blockLayout);
    previousBlockLayoutIndexForSettings.value = index;
}

const confirmDelete = (): void => {
    const index = builderStore.deleteBlockReference[0][0];
    const id = builderStore.deleteBlockReference[0][1];
    builderStore.removeContentBlock(index, id);
    builderStore.resetDeleteBlock();
    builderStore.deleteBlock = false;
    document.body.style.overflow = "auto";

    // index = builderStore.deleteBlockReference[0];
    // id = builderStore.deleteBlockReference[1];
    //
};
const galleryDirective = reactive({
    attachmentDetail: false,
    selectedOption: "library",
});

function handleTabChange(event) {
    galleryDirective.selectedOption = event.target.value;
}
function closeModal() {
    imageModal.value = false;
}

async function getSetting() {
    try {
        const response = await fetchGlobalSettings();
        globalSettings.color_setting = response.data.color_setting;
        globalSettings.typography_setting = response.data.typography_setting;
        globalSettings.scroll_to_top_setting =
            response.data.scroll_to_top_setting;
        builderStore.agencyGlobalSettings = globalSettings;
    } catch (error) {}
}

interface Styles {
    colorSettings: {
        brand: {
            title: string;
            color: string;
            showColorPicker: boolean;
        };
        heading: {
            title: string;
            color: string;
            showColorPicker: boolean;
        };
        body_text: {
            title: string;
            color: string;
            showColorPicker: boolean;
        };
    };
    typographySetting: {
        base_font: {
            title: {
                type: string;
                value: string;
            };
            font_family: {
                type: string;
                text: string;
                value: string;
            };
            font_size: {
                type: string;
                text: string;
                unit: string;
                value: number;
            };
        };
        heading_font: {
            title: {
                type: string;
                value: string;
            };
            font_family: {
                type: string;
                text: string;
                value: string;
            };
            font: {
                type: string;
                text: string;
                unit: string;
            };
            heading_type: {
                h1: {
                    title: {
                        type: string;
                        value: "H1";
                        isActive: true;
                    };
                    font_size: {
                        type: string;
                        text: string;
                        unit: string;
                        value: number;
                    };
                };
                h2: {
                    title: {
                        type: "text";
                        value: "H2";
                        isActive: false;
                    };
                    font_size: {
                        type: string;
                        text: string;
                        unit: string;
                        value: number;
                    };
                };
                h3: {
                    title: {
                        type: "text";
                        value: "H3";
                        isActive: false;
                    };
                    font_size: {
                        type: string;
                        text: string;
                        unit: string;
                        value: number;
                    };
                };
                h4: {
                    title: {
                        type: "text";
                        value: "H4";
                        isActive: false;
                    };
                    font_size: {
                        type: string;
                        text: string;
                        unit: string;
                        value: number;
                    };
                };
                h5: {
                    title: {
                        type: "text";
                        value: "H5";
                        isActive: false;
                    };
                    font_size: {
                        type: string;
                        text: string;
                        unit: string;
                        value: number;
                    };
                };
                h6: {
                    title: {
                        type: "text";
                        value: "H6";
                        isActive: false;
                    };
                    font_size: {
                        type: string;
                        text: string;
                        unit: string;
                        value: number;
                    };
                };
            };
        };
    };
    scrollToTopSetting: {
        enable_scroll_to_top: {
            type: string;
            text: string;
            value: true;
        };
        bg_color: {
            type: string;
            text: string;
            color: string;
            showColorPicker: false;
        };
        size: {
            type: string;
            text: string;
            value: number;
            unit: string;
        };
        right_offset: {
            type: string;
            text: string;
            value: number;
            unit: string;
        };
        bottom_offset: {
            type: string;
            text: string;
            value: number;
            unit: string;
        };
    };
}

const styles = reactive<Styles>({
    colorSettings: {
        brand: {
            title: "",
            color: "42, 133, 255",
            showColorPicker: false,
        },
        heading: {
            title: "",
            color: "17, 19, 34",
            showColorPicker: false,
        },
        body_text: {
            title: "",
            color: "64, 73, 104",
            showColorPicker: false,
        },
    },
    typographySetting: {
        base_font: {
            title: {
                type: "",
                value: "",
            },
            font_family: {
                type: "",
                text: "",
                value: "Inter, sans-serif",
            },
            font_size: {
                type: "",
                text: "",
                unit: "px",
                value: 18,
            },
        },
        heading_font: {
            title: {
                type: "",
                value: "",
            },
            font_family: {
                type: "",
                text: "",
                value: "Inter, sans-serif",
            },
            font: {
                type: "",
                text: "",
                unit: "px",
            },
            heading_type: {
                h1: {
                    title: {
                        type: "",
                        value: "H1",
                        isActive: true,
                    },
                    font_size: {
                        type: "",
                        text: "",
                        unit: "px",
                        value: 48,
                    },
                },
                h2: {
                    title: {
                        type: "text",
                        value: "H2",
                        isActive: false,
                    },
                    font_size: {
                        type: "",
                        text: "",
                        unit: "px",
                        value: 40,
                    },
                },
                h3: {
                    title: {
                        type: "text",
                        value: "H3",
                        isActive: false,
                    },
                    font_size: {
                        type: "",
                        text: "",
                        unit: "px",
                        value: 32,
                    },
                },
                h4: {
                    title: {
                        type: "text",
                        value: "H4",
                        isActive: false,
                    },
                    font_size: {
                        type: "",
                        text: "",
                        unit: "px",
                        value: 24,
                    },
                },
                h5: {
                    title: {
                        type: "text",
                        value: "H5",
                        isActive: false,
                    },
                    font_size: {
                        type: "",
                        text: "",
                        unit: "px",
                        value: 20,
                    },
                },
                h6: {
                    title: {
                        type: "text",
                        value: "H6",
                        isActive: false,
                    },
                    font_size: {
                        type: "",
                        text: "",
                        unit: "px",
                        value: 18,
                    },
                },
            },
        },
    },
    scrollToTopSetting: {
        enable_scroll_to_top: {
            type: "",
            text: "",
            value: true,
        },
        bg_color: {
            type: "",
            text: "",
            color: "42, 133, 255",
            showColorPicker: false,
        },
        size: {
            type: "",
            text: "",
            value: 20,
            unit: "px",
        },
        right_offset: {
            type: "",
            text: "",
            value: 40,
            unit: "px",
        },
        bottom_offset: {
            type: "",
            text: "",
            value: 40,
            unit: "px",
        },
    },
});

const convertHexToRgb = (color) => {
    color = color.replace("#", "");
    let r = parseInt(color.substring(0, 2), 16);
    let g = parseInt(color.substring(2, 4), 16);
    let b = parseInt(color.substring(4, 6), 16);
    let result = r + "," + g + "," + b;
    return result;
};

const updateColorSettings = (colorSetting) => {
    globalSettings.color_setting = colorSetting;
};
const updateTypographySettings = (typographySetting) => {
    globalSettings.typography_setting = typographySetting;
};
const updateScrollToTopSettings = (scrollToTopSetting) => {
    globalSettings.scroll_to_top_setting = scrollToTopSetting;
};

const getFormattedFontFamily = (font) => {
    let fontComponents = font.split(",");
    let fontSplit = fontComponents[0];
    fontSplit = fontSplit.replace(/ /g, "+");
    let fontVariants = "";
    if (fontComponents.length > 2) {
        for (let i = 2; i < fontComponents.length; i++) {
            fontVariants += fontComponents[i].trim();
            if (i < fontComponents.length - 1) {
                fontVariants += ",";
            }
        }
    }
    if (fontVariants) {
        fontSplit += ":" + fontVariants;
    }

    return fontSplit;
};

watch(globalSettings, (newData) => {
    if (newData) {
        builderStore.agencyGlobalSettings = globalSettings;
        styles.colorSettings.brand.color =
            globalSettings?.color_setting?.brand?.color.includes("#")
                ? convertHexToRgb(globalSettings?.color_setting?.brand?.color)
                : "42, 133, 255";
        styles.colorSettings.heading.color =
            globalSettings?.color_setting?.heading?.color.includes("#")
                ? convertHexToRgb(globalSettings?.color_setting?.heading?.color)
                : "17, 19, 34";
        styles.colorSettings.body_text.color =
            globalSettings?.color_setting?.body_text?.color.includes("#")
                ? convertHexToRgb(
                      globalSettings?.color_setting?.body_text?.color,
                  )
                : "64, 73, 104";
        styles.scrollToTopSetting.enable_scroll_to_top.value =
            globalSettings?.scroll_to_top_setting?.enable_scroll_to_top
                ?.value ?? true;
        styles.scrollToTopSetting.bg_color.color =
            globalSettings?.scroll_to_top_setting?.bg_color?.color.includes("#")
                ? convertHexToRgb(
                      globalSettings?.scroll_to_top_setting?.bg_color?.color,
                  )
                : "42, 133, 255";
        styles.scrollToTopSetting.enable_scroll_to_top.value =
            globalSettings?.scroll_to_top_setting?.enable_scroll_to_top
                ?.value ?? true;
        styles.scrollToTopSetting.size.value =
            globalSettings?.scroll_to_top_setting?.size?.value ?? 20;
        styles.scrollToTopSetting.size.unit =
            globalSettings?.scroll_to_top_setting?.size?.unit ?? "px";
        styles.scrollToTopSetting.right_offset.value =
            globalSettings?.scroll_to_top_setting?.right_offset?.value ?? 40;
        styles.scrollToTopSetting.right_offset.unit =
            globalSettings?.scroll_to_top_setting?.right_offset?.unit ?? "px";
        styles.scrollToTopSetting.bottom_offset.value =
            globalSettings?.scroll_to_top_setting?.bottom_offset?.value ?? 40;
        styles.scrollToTopSetting.bottom_offset.unit =
            globalSettings?.scroll_to_top_setting?.bottom_offset?.unit ?? "px";
        styles.typographySetting.base_font.font_family.value =
            globalSettings?.typography_setting?.base_font?.font_family?.value.split(
                ", ",
            )[0] ?? "Inter, sans-serif";
        styles.typographySetting.base_font.font_size.value =
            globalSettings?.typography_setting?.base_font?.font_size?.value ??
            18;
        styles.typographySetting.base_font.font_size.unit =
            globalSettings?.typography_setting?.base_font?.font_size?.unit ??
            "px";
        styles.typographySetting.heading_font.font_family.value =
            globalSettings?.typography_setting?.heading_font?.font_family?.value.split(
                ", ",
            )[0] ?? "Inter, sans-serif";
        styles.typographySetting.heading_font.font.unit =
            globalSettings?.typography_setting?.heading_font?.font?.unit ??
            "px";
        styles.typographySetting.heading_font.heading_type.h1.font_size.value =
            globalSettings?.typography_setting?.heading_font?.heading_type?.h1
                ?.font_size?.value ?? 48;
        styles.typographySetting.heading_font.heading_type.h2.font_size.value =
            globalSettings?.typography_setting?.heading_font?.heading_type?.h2
                ?.font_size?.value ?? 40;
        styles.typographySetting.heading_font.heading_type.h3.font_size.value =
            globalSettings?.typography_setting?.heading_font?.heading_type?.h3
                ?.font_size?.value ?? 32;
        styles.typographySetting.heading_font.heading_type.h4.font_size.value =
            globalSettings?.typography_setting?.heading_font?.heading_type?.h4
                ?.font_size?.value ?? 24;
        styles.typographySetting.heading_font.heading_type.h5.font_size.value =
            globalSettings?.typography_setting?.heading_font?.heading_type?.h5
                ?.font_size?.value ?? 20;
        styles.typographySetting.heading_font.heading_type.h6.font_size.value =
            globalSettings?.typography_setting?.heading_font?.heading_type?.h6
                ?.font_size?.value ?? 18;
    }
    // Remove existing font links
    const iframe = document.querySelector(".tripcart-iframe__body");
    const iframeDocument =
        iframe.contentDocument || iframe.contentWindow.document;

    const existingFontLinks = iframeDocument.querySelectorAll(
        "link[data-font-link]",
    );
    existingFontLinks.forEach((link) => {
        iframeDocument.head.removeChild(link);
    });

    // Add new font links

    const bodyFontLink = document.createElement("link");
    bodyFontLink.type = "text/css";
    bodyFontLink.rel = "stylesheet";
    bodyFontLink.href = `https://fonts.googleapis.com/css?family=${getFormattedFontFamily(styles.typographySetting.base_font.font_family.value)}&display=swap`;
    bodyFontLink.setAttribute("data-font-link", "body-font");
    iframeDocument.head.appendChild(bodyFontLink);

    const headingFontLink = document.createElement("link");
    headingFontLink.type = "text/css";
    headingFontLink.rel = "stylesheet";
    headingFontLink.href = `https://fonts.googleapis.com/css?family=${getFormattedFontFamily(styles.typographySetting.heading_font.font_family.value)}&display=swap`;
    headingFontLink.setAttribute("data-font-link", "heading-font");
    iframeDocument.head.appendChild(headingFontLink);
});

function selectThisImage(image) {
    if (repeatorImage.value == true) {
        if (isFieldSet.value == true) {
            builderStore.activeTab.layout_settings[
                blockIndex.value
            ].fields[1].features[repeatorIndex.value][0].value = image;
        } else {
            builderStore.activeTab.layout_settings[1].features[
                repeatorIndex.value
            ][0].value = image;
        }
    } else {
        builderStore.activeTab.layout_settings[
            imageIndex.value
        ].options.image.value = image;
    }
}

const openAsideImageGallery = (
    repeator_image,
    image_index,
    secondary_image,
    repeator_index,
    block_index,
    is_fieldset,
) => {
    clickedImage.value = null;
    repeatorImage.value = repeator_image ? repeator_image.value : false;
    imageIndex.value = image_index ? image_index.value : 0;
    secondaryImage.value = secondary_image ? secondary_image.value : false;
    repeatorIndex.value = repeator_index ? repeator_index.value : 0;
    blockIndex.value = block_index ? block_index : 0;
    isFieldSet.value = is_fieldset ? is_fieldset : false;
    asideFeature.value.openDialog();
};

const homeSeo = ref(false);
let seoSocialType = ref(null);
let seoSelectedImage = ref({ facebook: null, twitter: null });
const seoImage = ref(null);
const selectedImage = ref(null);
const galleryFormData = ref({});
let seoData = ref({
    name: "",
    description: "",
    slug: "",
});

function toggleSeoModal() {
    homeSeo.value = !homeSeo.value;
}

function closeSeoModal() {
    document.body.classList.remove("overflow-hidden");
    homeSeo.value = false;
    seoSocialType.value = null;
}

function toggleSeoImageDialog(socialType) {
    seoImage.value.openDialog(socialType);
}

const removeSeoSelectedImage = (socialType) => {
    seoSelectedImage.value[socialType] = null;
};

function seoSelectThisImage(image: Image, socialType = null) {
    seoSocialType = socialType;
    if (seoSocialType) {
        seoSelectedImage.value[seoSocialType] = image;
    } else {
        selectedImage.value = image;
        galleryFormData.value = <Image>{};
    }
}
const settingToggler = (blockLayout, index) => {
    builderStore.openSettingTab = false;
    builderStore.changeSettingTab(blockLayout);
};
const scrollableDiv = ref(null);
const scrollAside = () => {
    if (scrollableDiv.value) {
        scrollableDiv.value.scrollTo({ top: 0, behavior: "smooth" });
    }
};

//iframe scroll to element
const scrollToElement = (id) => {
    const iframe = document.querySelector(
        ".tripcart-iframe__body",
    ) as HTMLIFrameElement | null;
    if (!iframe) return;

    const processIframeContent = () => {
        const iframeDocument =
            iframe.contentDocument || iframe.contentWindow.document;
        if (!iframeDocument) {
            console.warn("Unable to access iframe content.");
            return;
        }

        const element = iframeDocument.getElementById(id);
        if (element) {
            element.scrollIntoView({ behavior: "smooth" });
        }
    };

    // Wait until the iframe is fully loaded before trying to access its content
    if (iframe.contentDocument?.readyState === "complete") {
        processIframeContent();
    } else {
        iframe.onload = processIframeContent;
    }
};

const initializeScrollAnimations = () => {
    const iframe = document.querySelector(
        ".tripcart-iframe__body",
    ) as HTMLIFrameElement | null;
    if (!iframe) return;

    const processIframeContent = () => {
        const iframeDocument = iframe.contentDocument || iframe.contentWindow.document;
        if (!iframeDocument) {
            console.warn("Unable to access iframe content.");
            return;
        }
        
        const animationClasses = ['[class*="animation"]', ".clipIn"];

        function scrollTrigger(selector: string[], options: IntersectionObserverInit = {}) {
            const elements: Element[] = [];
            selector.forEach((selector) => {
                const els = iframeDocument.querySelectorAll(selector);
                console.debug(els);
                if (els) {
                    elements.push(...Array.from(els));
                }
            });

            elements.forEach((el) => {
                addObserver(el, options);
            });
        }

        function addObserver(el: Element, options: IntersectionObserverInit) {
            if (!("IntersectionObserver" in window)) {
                el.classList.add("animate-visible");
                return;
            }
            let observer = new IntersectionObserver((entries, observer) => {
                    entries.forEach((entry) => {
                    if (entry.isIntersecting && !entry.target.classList.contains("animate-visible")) {
                        entry.target.classList.add("animate-visible");
                        observer.unobserve(entry.target);
                    }
                });
            }, options);
            observer.observe(el);
        }

        scrollTrigger(animationClasses, {
        });
    }

    
    // Wait until the iframe is fully loaded before trying to access its content
    if (iframe.contentDocument?.readyState === "complete") {
    processIframeContent();
    } else {
        iframe.onload = processIframeContent;
    }
};

// Watch for changes in the route's hash
watch(
    () => route.hash,
    (newHash) => {
        if (newHash) {
            const id = newHash.substring(1);
            // Add slight delay to ensure iframe content is loaded and animations can re-run
            setTimeout(() => scrollToElement(id), 500);
            setTimeout(() => initializeScrollAnimations(), 500);
        }
    },
    { immediate: false } // Don't run immediately, onMounted handles initial load
);

// Function to setup the MutationObserver for the iframe
const setupIframeObserver = () => {
    const iframe = document.querySelector(
        ".tripcart-iframe__body",
    ) as HTMLIFrameElement | null;
    if (!iframe) return;

    const setupObserver = () => {
        const iframeDocument = iframe.contentDocument || iframe.contentWindow?.document;
        if (!iframeDocument?.body) {
            console.warn("Unable to access iframe body for observer.");
            // Retry after a short delay if the body isn't ready yet
            setTimeout(setupObserver, 300);
            return;
        }

        // Disconnect previous observer if it exists
        if (iframeMutationObserver) {
            iframeMutationObserver.disconnect();
        }

        // Options for the observer (watch for additions/removals of nodes, attribute changes in the subtree)
        const config = { childList: true, subtree: true, attributes: true };

        // Callback function to execute when mutations are observed
        const callback = (mutationsList: MutationRecord[], observer: MutationObserver) => {
            // We only need to know that *something* changed, so we re-initialize.
            // Debounce or throttle this if it causes performance issues
            initializeScrollAnimations();
        };

        // Create an observer instance linked to the callback function
        iframeMutationObserver = new MutationObserver(callback);

        // Start observing the target node for configured mutations
        iframeMutationObserver.observe(iframeDocument.body, config);
    };

    // Wait for the iframe to load before setting up the observer
    if (iframe.contentDocument?.readyState === "complete") {
        setupObserver();
    } else {
        iframe.onload = setupObserver;
    }
};

// Trigger scroll/animation on initial load if there is a hash in the URL
// Note: Moved the initial call logic to the main onMounted section
</script>

<template>
    <main
        class="fixed top-[79px] bottom-0 right-0 left-0 h-calc(100%_-_79px) transition-all duration-300 ease-in-out overflow-visible z-[9999]"
        v-bind="attrs"
        :class="toggleCustomizer ? 'ml-[320px]' : 'ml-0'"
    >
        <Header />
        <aside
            :class="toggleCustomizer ? '' : '-ml-[320px]'"
            class="fixed min-w-[320px] max-w-[320px] left-0 top-[79px] bottom-0 w-full h-calc(100%_-_79px) bg-white border-r border-base-30 z-[9998]"
        >
            <transition
                enter-active-class="transition ease-out duration-300"
                enter-from-class="transform opacity-0 scale-95"
                enter-to-class="transform opacity-100 scale-300"
                leave-active-class="transition ease-in duration-75"
                leave-from-class="transform opacity-100 scale-300"
                leave-to-class="transform opacity-0 scale-95"
            >
                <div
                    v-if="toggleCustomizer"
                    class="pb-6 h-full overflow-y-auto small-scroll"
                    ref="scrollableDiv"
                >
                    <EditorAside
                        @updateColorSettings="updateColorSettings"
                        @updateTypographySettings="updateTypographySettings"
                        @updateScrollToTopSettings="updateScrollToTopSettings"
                        @openImageGallery="openAsideImageGallery"
                        @toggleSeoModal="toggleSeoModal"
                        @scrollAside="scrollAside"
                    />
                </div>
            </transition>

            <div
                class="absolute right-0 translate-x-full -translate-y-2/4 top-2/4"
            >
                <button
                    class="admin w-11 h-11 flex items-center justify-center text-white bg-primary-100 rounded-r-lg"
                    @click="handleCustomizer"
                >
                    <SettingSvg />
                </button>
            </div>
        </aside>

        <div
            class="builder-content tripcart-iframe absolute right-auto left-0 w-full top-0 bottom-0"
        >
            <Iframe
                :class="responsiveSize"
                :styles="['body{white-space: pre-wrap;margin:0}']"
            >
                <component :is="'style'">
                    :root{ --primary-color-100:{{
                        styles.colorSettings.brand.color
                    }}; --base-color-100:{{
                        styles.colorSettings.heading.color
                    }}; --base-color-80:{{
                        styles.colorSettings.body_text.color
                    }}; --button-font-size:
                    <!-- {{
            styles.buttonSetting.font_size.value +
            styles.buttonSetting.font_size.unit
        }} -->
                    --button-font-color:--white-color; --button-bg-color:{{
                        styles.colorSettings.brand.color
                    }}; --button-border-color:{{
                        styles.colorSettings.brand.color
                    }}; --button-hover-font-color:
                    {{ styles.colorSettings.brand.color }};
                    --button-hover-bg-color:--white-color;
                    --button-border-radius:8px ; --text-base:{{
                        styles.typographySetting.base_font.font_size.value +
                        styles.typographySetting.base_font.font_size.unit
                    }}; --tripCart-heading-fontFamily:{{
                        styles.typographySetting.heading_font.font_family.value
                    }}; --heading-h1-size:{{
                        styles.typographySetting.heading_font.heading_type.h1
                            .font_size.value +
                        styles.typographySetting.heading_font.font.unit
                    }}; --heading-h2-size:{{
                        styles.typographySetting.heading_font.heading_type.h2
                            .font_size.value +
                        styles.typographySetting.heading_font.font.unit
                    }}; --heading-h3-size:{{
                        styles.typographySetting.heading_font.heading_type.h3
                            .font_size.value +
                        styles.typographySetting.heading_font.font.unit
                    }}; --heading-h4-size:{{
                        styles.typographySetting.heading_font.heading_type.h4
                            .font_size.value +
                        styles.typographySetting.heading_font.font.unit
                    }}; --heading-h5-size:{{
                        styles.typographySetting.heading_font.heading_type.h5
                            .font_size.value +
                        styles.typographySetting.heading_font.font.unit
                    }}; --heading-h6-size:{{
                        styles.typographySetting.heading_font.heading_type.h6
                            .font_size.value +
                        styles.typographySetting.heading_font.font.unit
                    }}; --scroll-to-top-bg:
                    {{ styles.scrollToTopSetting.bg_color.color }};
                    --scroll-to-top-size:
                    {{
                        styles.scrollToTopSetting.size.value +
                        styles.scrollToTopSetting.size.unit
                    }}; --scroll-to-top-right-offset:
                    {{
                        styles.scrollToTopSetting.right_offset.value +
                        styles.scrollToTopSetting.right_offset.unit
                    }}; --scroll-to-top-bottom-offset:
                    {{
                        styles.scrollToTopSetting.bottom_offset.value +
                        styles.scrollToTopSetting.bottom_offset.unit
                    }}; } .builder-frontend{ --tripCart-fontFamily:
                    {{ styles.typographySetting.base_font.font_family.value }};
                    --tripCart-heading-fontFamily:
                    {{
                        styles.typographySetting.heading_font.font_family.value
                    }}; } h1,h2,h3,h4,h5,h6{
                    font-family:var(--tripCart-heading-fontFamily); color:
                    rgb({{ styles.colorSettings.heading.color }}); }
                    .base-font-size{ font-size: var(--text-base); }

                    <!-- add unit of sizes here not in watch() in all -->
                </component>
                <div
                    class="max-w-[860px] mx-auto my-6"
                    v-if="builderStore.loader"
                >
                    <FacebookLoader />
                </div>
                <section
                    v-else
                    class="builder-frontend base-font-size [font-family:var(--tripCart-fontFamily)]"
                >
                    <div
                        v-if="builderStore.userBlockLayouts"
                        :style="{
                            '--colorpicker-test': builderStore.color,
                        }"
                        class="max-w-[1386px] mx-auto"
                    >
                        <template
                            v-for="(
                                userBlockLayout, index
                            ) in builderStore.userBlockLayouts"
                            :key="index"
                        >
                            <section
                                class="relative outline-option-wrapper scroll-mt-28"
                                :id="`userBlockLayout-${index}`"
                                @click="
                                    settingToggler(
                                        builderStore.userBlockLayouts[index],
                                        index,
                                    )
                                "
                            >
                                <transition name="slide-up" appear>
                                    <div>
                                        <editor-selection
                                            v-if="
                                                userBlockLayout.block_name !==
                                                'Bottom Footer'
                                            "
                                            :block-layout-count="
                                                userBlockLayout.block_layout_count
                                            "
                                            :index="index"
                                            :key="index"
                                            :user-block-id="userBlockLayout.id"
                                            :user-block-type="
                                                userBlockLayout.block_type
                                            "
                                            @handle-customizer-for-block-layout="
                                                handleCustomizerForBlockLayout
                                            "
                                        >
                                            {{ userBlockLayout.name }}
                                        </editor-selection>
                                    </div>
                                </transition>

                                <transition name="slide-up" appear>
                                    <div>
                                        <component
                                            :is="
                                                getBlockComponent(
                                                    userBlockLayout.identifier,
                                                )
                                            "
                                            :index="index"
                                            :layout_settings="
                                                userBlockLayout.layout_settings
                                            "
                                            :name="userBlockLayout.name"
                                            :style_settings="
                                                userBlockLayout.style_settings
                                            "
                                            :user-block-id="userBlockLayout.id"
                                        />
                                    </div>
                                </transition>
                            </section>
                        </template>
                        <ScrollToTop
                            v-if="
                                styles.scrollToTopSetting.enable_scroll_to_top
                                    .value
                            "
                        />
                    </div>
                </section>
            </Iframe>
        </div>
        <TemplateLibrary />
    </main>
    <!-- @cancelDelete="showDeleteModal = false" -->
    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
    >
        <DeleteModal
            v-if="builderStore.deleteBlock"
            @confirmDelete="confirmDelete"
            @cancelDelete="builderStore.deleteBlock = false"
        />
    </transition>
    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
    >
    </transition>
    <select-file ref="asideFeature" @file-selected="selectThisImage" />
    <PageSeoSetting
        v-if="homeSeo"
        :description="seoData.description"
        :agency-id="accountStore.companyProfile.id"
        :seo-selected-image="seoSelectedImage"
        :slug="seoData.slug"
        :title="seoData.name || 'Home - {site_name}'"
        :url="`${authStore.user.agency_domain}/`"
        page-type="home"
        @close-modal="closeSeoModal"
        @open-seo-gallery="toggleSeoImageDialog"
        @select-seo-image="seoSelectThisImage"
    />
    <select-file
        ref="seoImage"
        title="Featured Image"
        @file-selected="seoSelectThisImage"
    />
</template>
<style lang="scss" scoped>
@use "../../../scss/frontend.scss";
</style>
<style lang="scss">
:root {
    --section-spacing: 40px 0 0 0;
}
@media screen and (min-width: 767px) {
    :root {
        --section-spacing: 96px 0 0 0;
    }
}

[draggable="true"] {
    @apply shadow-9 bg-white hover:bg-white;
}

.outline-option-wrapper {
    &:hover,
    &:focus-visible,
    &:target {
        .outline-option {
            @apply block;
        }
    }
}
body:has(.builder-content) {
    overflow: hidden;
}
.desktop {
    max-width: 100%;
}
.mobile {
    max-width: 420px;
}
.tablet {
    max-width: 767px;
}
.pointed-clip {
    clip-path: polygon(
        0 0,
        100% 0,
        100% calc(100% - 8px),
        50% 100%,
        0 calc(100% - 8px)
    );
}
[class*="-animation"]:not(.clip_in-animation) {
    --ease: cubic-bezier(0.25,0.1,0,1);
    --ease-in-out: cubic-bezier(0.175, 0.885, 0.32, 1.275);
    transition-property: opacity, transform, filter;
    transition-duration: var(--animation-duration, 1s);
    animation-duration: var(--animation-duration, 1s);
    animation-delay: 0s;
    animation-iteration-count: 1;
    animation-fill-mode: forwards;
    opacity: 0;
}

@media screen and (min-width: 420px) {
    [class*="-animation"]:not(.clip_in-animation) {
        animation-delay: var(--animation-delay, 0.2s);
    }
}

.animation-duration-slow {
    --animation-duration: 1.5s;
}

.animation-duration-fast {
    --animation-duration: 0.3s;
}

.animation-duration-medium {
    --animation-duration: 0.6s;
}

.slide_up_fade_in-animation.animate-visible {
    transform-origin: 50% 50%;
    animation-timing-function: var(--ease);
    animation-name: slide-up-fade-in;
}

.slide_down_fade_in-animation.animate-visible {
    transform-origin: 50% 50%;
    animation-timing-function: var(--ease);
    animation-name: slide-down-fade-in;
}


.slide_left_fade_in-animation.animate-visible {
    transform-origin: 50% 50%;
    animation-timing-function: var(--ease);
    animation-name: slide-left-fade-in;
}

.slide_right_fade_in-animation.animate-visible {
    transform-origin: 50% 50%;
    animation-timing-function: var(--ease);
    animation-name: slide-right-fade-in;
}

.clip_in-animation {
    clip-path: ellipse(0% 100% at 0 0);
    -webkit-clip-path: ellipse(0% 100% at 0 0);
    transition-property: clip-path, -webkit-clip-path;
    transform: translateZ(0);
}

.clip_in-animation.animate-visible {
    animation: clipIn;
    transition-timing-function: var(--ease);
    animation-iteration-count: 1;
    animation-fill-mode: forwards;
    transition-duration: var(--animation-duration, 1s);
    animation-duration: var(--animation-duration, 1s);
    animation-delay: var(--animation-delay, 0.2s);
}

@keyframes slide-up-fade-in {
    0% {
        opacity: 0;
        filter: blur(5px);
        transform: translate(0px, 6.25rem);
    }
    100% {
        opacity: 1;
        filter: blur(0);
        transform: translate(0px, 0px);
    }
}

@keyframes slide-down-fade-in {
    0% {
        opacity: 0;
        transform: translate(0px, -6.25rem);
    }
    100% {
        opacity: 1;
        transform: translate(0px, 0px);
    }
}

@keyframes slide-left-fade-in {
    0% {
        opacity: 0;
        filter: blur(5px);
        transform: translate(-6.25rem, 0px);
    }
    100% {
        opacity: 1;
        filter: blur(0);
        transform: translate(0px, 0px);
    }
}

@keyframes slide-right-fade-in {
    0% {
        opacity: 0;
        filter: blur(5px);
        transform: translate(6.25rem, 0px);
    }
    100% {
        opacity: 1;
        filter: blur(0);
        transform: translate(0px, 0px);
    }
}

@keyframes clipIn {
    0% {
        filter: blur(5px);
        clip-path: polygon(0 0, 10% 0, 0% 100%, 0% 100%);
    }
    100% {
        filter: blur(0);
        clip-path: polygon(0 0, 100% 0, 100% 100%, 0% 100%);
    }
}


.zoom_in-animation.animate-visible {
    animation-timing-function: var(--ease-in-out);
    animation-name: zoom-in;
}

.zoom_out-animation.animate-visible {
    animation-timing-function: var(--ease-in-out);
    animation-name: zoom-out;
}

.zoom_in_up-animation.animate-visible {
    animation-timing-function: var(--ease-in-out);
    animation-name: zoom-in-up;
}

.zoom_in_down-animation.animate-visible {
    animation-timing-function: var(--ease-in-out);
    animation-name: zoom-in-down;
}

.zoom_in_right-animation.animate-visible {
    animation-timing-function: var(--ease-in-out);
    animation-name: zoom-in-right;
}

.zoom_in_left-animation.animate-visible {
    animation-timing-function: var(--ease-in-out);
    animation-name: zoom-in-left;
}

.zoom_out_up-animation.animate-visible {
    animation-timing-function: var(--ease-in-out);
    animation-name: zoom-out-up;
}

.zoom_out_down-animation.animate-visible {
    animation-timing-function: var(--ease-in-out);
    animation-name: zoom-out-down;
}

.zoom_out_right-animation.animate-visible {
    animation-timing-function: var(--ease-in-out);
    animation-name: zoom-out-right;
}

.zoom_out_left-animation.animate-visible {
    animation-timing-function: var(--ease-in-out);
    animation-name: zoom-out-left;
}

@keyframes zoom-in {
    from {
        opacity: 0;
        filter: blur(5px);
        transform: scale(0.6);
    }
    to {
        opacity: 1;
        filter: blur(0px);
        transform: translateZ(0) scale(1);
    }
}

@keyframes zoom-out {
    from {
        opacity: 0;
        filter: blur(5px);
        transform: scale(1.2);
    }
    to {
        opacity: 1;
        filter: blur(0px);
        transform: translateZ(0) scale(1);
    }
}

@keyframes zoom-in-up {
    from {
        opacity: 0;
        filter: blur(5px);
        transform: translate3d(0, 100px, 0) scale(0.6);
    }
    to {
        opacity: 1;
        filter: blur(0px);
        transform: translateZ(0) scale(1);
    }
}

@keyframes zoom-in-down {
    from {
        opacity: 0;
        filter: blur(5px);
        transform: translate3d(0, -100px, 0) scale(0.6);
    }
    to {
        opacity: 1;
        filter: blur(0px);
        transform: translateZ(0) scale(1);
    }
}

@keyframes zoom-in-left {
    from {
        opacity: 0;
        filter: blur(5px);
        transform: translate3d(100px, 0, 0) scale(0.6);
    }
    to {
        opacity: 1;
        filter: blur(0);
        transform: translateZ(0) scale(1);
    }
}

@keyframes zoom-in-right {
    from {
        opacity: 0;
        filter: blur(5px);
        transform: translate3d(-100px, 0, 0) scale(0.6);
    }
    to {
        opacity: 1;
        filter: blur(0px);
        transform: translateZ(0) scale(1);
    }
}

/* zoom out */
@keyframes zoom-out-up {
    from {
        opacity: 0;
        filter: blur(5px);
        transform: translate3d(0, 100px, 0) scale(1.2);
    }
    to {
        opacity: 1;
        filter: blur(0px);
        transform: translateZ(0) scale(1);
    }
}

@keyframes zoom-out-down {
    from {
        opacity: 0;
        filter: blur(5px);
        transform: translate3d(0, -100px, 0) scale(1.2);
    }
    to {
        opacity: 1;
        filter: blur(0px);
        transform: translateZ(0) scale(1);
    }
}

@keyframes zoom-out-left {
    from {
        opacity: 0;
        filter: blur(5px);
        transform: translate3d(100px, 0, 0) scale(1.2);
    }
    to {
        opacity: 1;
        filter: blur(0px);
        transform: translateZ(0) scale(1);
    }
}

@keyframes zoom-out-right {
    from {
        opacity: 0;
        filter: blur(5px);
        transform: translate3d(-100px, 0, 0) scale(1.2);
    }
    to {
        opacity: 1;
        filter: blur(0px);
        transform: translateZ(0) scale(1);
    }
}

.flip_left-animation.animate-visible {
    transform: perspective(2500px) rotate(0);
    backface-visibility: hidden;
    animation-timing-function: var(--ease-in-out);
    animation-name: flip-left;
}

.flip_right-animation.animate-visible {
    transform: perspective(2500px) rotate(0);
    backface-visibility: hidden;
    animation-timing-function: var(--ease-in-out);
    animation-name: flip-right;
}

.flip_up-animation.animate-visible {
    transform: perspective(2500px) rotate(0);
    backface-visibility: hidden;
    animation-timing-function: var(--ease-in-out);
    animation-name: flip-up;
}

.flip_down-animation.animate-visible {
    transform: perspective(2500px) rotate(0);
    backface-visibility: hidden;
    animation-timing-function: var(--ease-in-out);
    animation-name: flip-down;
}

@keyframes flip-left {
    from {
        opacity: 0;
        filter: blur(5px);
        transform: perspective(2500px) rotateY(-100deg);
    }
    to {
        opacity: 1;
        filter: blur(0);
        transform: perspective(2500px) rotateY(0);
    }
}

@keyframes flip-right {
    from {
        opacity: 0;
        filter: blur(5px);
        transform: perspective(2500px) rotateY(100deg);
    }
    to {
        opacity: 1;
        filter: blur(0px);
        transform: perspective(2500px) rotateY(0);
    }
}

@keyframes flip-up {
    from {
        opacity: 0;
        filter: blur(5px);
        transform: perspective(2500px) rotateX(-100deg);
    }
    to {
        opacity: 1;
        filter: blur(0px);
        transform: perspective(2500px) rotateX(0);
    }
}

@keyframes flip-down {
    from {
        opacity: 0;
        filter: blur(5px);
        transform: perspective(2500px) rotateX(100deg);
    }
    to {
        opacity: 1;
        filter: blur(0px);
        transform: perspective(2500px) rotateX(0);
    }
}

</style>
