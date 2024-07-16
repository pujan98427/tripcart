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
    pascalCase,
} from "../Editor/helpers/builderBlockImporter";
import { FacebookLoader } from "vue-content-loader";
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
    },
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
import { ref, onMounted, reactive, watch } from "vue";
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
import { useEventBus } from '@/eventBus';
import TemplateLibrary from "./component/template-library/TemplateLibrary.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import EditorSelection from "@/pages/Editor/component/Selection/EditorSelection.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import { useAccountStore } from "@/store/account.store.ts";
import { useAuthStore } from "@/store/useAuthStore.ts";
const { emitEvent } = useEventBus();
const builderStore = useBuilderStore();
const accountStore = useAccountStore();
const authStore = useAuthStore();

onMounted(() => {
    getSetting();
});

const globalSettings = reactive<globalSetting>({
    color_setting: [],
    button_setting: [],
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
    emitEvent('sideBarToggler', toggleCustomizer.value );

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
        globalSettings.button_setting = response.data.button_setting;
        globalSettings.typography_setting = response.data.typography_setting;
        globalSettings.scroll_to_top_setting = response.data.scroll_to_top_setting;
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
    buttonSetting: {
        font_size: {
            type: string;
            value: string;
            unit: string;
        };
        button_type_settings: {
            normal: {
                title: {
                    type: string;
                    text: string;
                };
                isActive: {
                    type: string;
                    value: boolean;
                };
                text_color: {
                    type: string;
                    title: string;
                    color: string;
                    showColorPicker: boolean;
                };
                bg_color: {
                    type: string;
                    title: string;
                    color: string;
                    showColorPicker: boolean;
                };
                border_color: {
                    type: string;
                    title: string;
                    color: string;
                    showColorPicker: boolean;
                };
                border_radius: {
                    type: string;
                    unit: string;
                    title: string;
                    top: string;
                    right: string;
                    bottom: string;
                    left: string;
                };
            };
            hover: {
                title: {
                    type: string;
                    text: string;
                };
                isActive: {
                    type: string;
                    value: boolean;
                };
                text_color: {
                    type: string;
                    title: string;
                    color: string;
                    showColorPicker: boolean;
                };
                bg_color: {
                    type: string;
                    title: string;
                    color: string;
                    showColorPicker: boolean;
                };
                border_color: {
                    type: string;
                    title: string;
                    color: string;
                    showColorPicker: boolean;
                };
                border_radius: {
                    type: string;
                    unit: string;
                    title: string;
                    top: string;
                    right: string;
                    bottom: string;
                    left: string;
                };
            };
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
            color: "0,0,0",
            showColorPicker: false,
        },
        body_text: {
            title: "",
            color: "0,0,0",
            showColorPicker: false,
        },
    },
    buttonSetting: {
        font_size: {
            type: "range",
            value: "24",
            unit: "px",
        },
        button_type_settings: {
            normal: {
                title: {
                    type: "normal",
                    text: "Normal",
                },
                isActive: {
                    type: "boolean",
                    value: true,
                },
                text_color: {
                    type: "color_picker",
                    title: "Text Color",
                    color: "255, 255, 255",
                    showColorPicker: false,
                },
                bg_color: {
                    type: "color_picker",
                    title: "Background Color",
                    color: "42, 133, 255",
                    showColorPicker: false,
                },
                border_color: {
                    type: "color_picker",
                    title: "Border Color",
                    color: "42, 133, 255",
                    showColorPicker: false,
                },
                border_radius: {
                    type: "input_radius",
                    unit: "px",
                    title: "Border Radius",
                    top: "8",
                    right: "8",
                    bottom: "8",
                    left: "8",
                },
            },
            hover: {
                title: {
                    type: "hover",
                    text: "Hover",
                },
                isActive: {
                    type: "boolean",
                    value: true,
                },
                text_color: {
                    type: "color_picker",
                    title: "Text Color",
                    color: "42, 133, 255",
                    showColorPicker: false,
                },
                bg_color: {
                    type: "color_picker",
                    title: "Background Color",
                    color: "255, 255, 255",
                    showColorPicker: false,
                },
                border_color: {
                    type: "color_picker",
                    title: "Border Color",
                    color: "255, 255, 255",
                    showColorPicker: false,
                },
                border_radius: {
                    type: "input_radius",
                    unit: "px",
                    title: "Border Radius",
                    top: "8",
                    right: "8",
                    bottom: "8",
                    left: "8",
                },
            },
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
                value: 16,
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
                        value: 56,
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
                        value: 48,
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
                        value: 42,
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
                        value: 36,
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
                        value: 28,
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
                        value: 24,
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
            value: 20,
            unit: "px",
        },
    },
});

const convertHexToRgb = (color) => {
        color = color.replace('#', '');
        let r = parseInt(color.substring(0, 2), 16);
        let g = parseInt(color.substring(2, 4), 16);
        let b = parseInt(color.substring(4, 6), 16);
        let result = r + ',' + g + ',' + b ;
        return result;
};

const updateColorSettings = (colorSetting) => {
    globalSettings.color_setting = colorSetting;
};
const updateTypographySettings = (typographySetting) => {
    globalSettings.typography_setting = typographySetting;
};
const updateButtonSettings = (buttonSetting) => {
    globalSettings.button_setting = buttonSetting;
};
const updateScrollToTopSettings = (scrollToTopSetting) => {
    globalSettings.scroll_to_top_setting = scrollToTopSetting;
};

const getFormattedFontFamily = (font) => {
    let fontSplit = font.split(',')[0];
    fontSplit = fontSplit.replace(/ /g, '+');
    return fontSplit;
};

watch(globalSettings, (newData) => {
    if (newData) {
        styles.colorSettings.brand.color =
        globalSettings?.color_setting?.brand?.color.includes('#') ? convertHexToRgb(globalSettings?.color_setting?.brand?.color) :
            "42, 133, 255";
        styles.colorSettings.heading.color =
        globalSettings?.color_setting?.heading?.color.includes('#') ? convertHexToRgb(globalSettings?.color_setting?.heading?.color) : "0,0,0";
        styles.colorSettings.body_text.color =
        globalSettings?.color_setting?.body_text?.color.includes('#') ? convertHexToRgb(globalSettings?.color_setting?.body_text?.color) : "0,0,0";
        styles.buttonSetting.font_size.value =
            globalSettings?.button_setting?.font_size?.value ?? "48";
        styles.buttonSetting.font_size.unit =
            globalSettings?.button_setting?.font_size?.unit ?? "px";
        styles.buttonSetting.button_type_settings.normal.text_color.color =
        globalSettings?.button_setting?.button_type_settings?.normal?.text_color?.color.includes('#') ? convertHexToRgb(globalSettings?.button_setting?.button_type_settings?.normal?.text_color?.color) : "42, 133, 255";
        styles.buttonSetting.button_type_settings.normal.bg_color.color =
        globalSettings?.button_setting?.button_type_settings?.normal?.bg_color?.color.includes('#') ? convertHexToRgb(globalSettings?.button_setting?.button_type_settings?.normal?.bg_color?.color) : "255, 255, 255";
        styles.buttonSetting.button_type_settings.normal.border_color.color =
        globalSettings?.button_setting?.button_type_settings?.normal?.border_color?.color.includes('#') ? convertHexToRgb(globalSettings?.button_setting?.button_type_settings?.normal?.border_color?.color) : "42, 133, 255";
        styles.buttonSetting.button_type_settings.normal.border_radius.top =
            globalSettings?.button_setting?.button_type_settings?.normal
                ?.border_radius?.top ?? "8";
        styles.buttonSetting.button_type_settings.normal.border_radius.right =
            globalSettings?.button_setting?.button_type_settings?.normal
                ?.border_radius?.right ?? "8";
        styles.buttonSetting.button_type_settings.normal.border_radius.bottom =
            globalSettings?.button_setting?.button_type_settings?.normal
                ?.border_radius?.bottom ?? "8";
        styles.buttonSetting.button_type_settings.normal.border_radius.left =
            globalSettings?.button_setting?.button_type_settings?.normal
                ?.border_radius?.left ?? "8";
        styles.buttonSetting.button_type_settings.normal.border_radius.unit =
            globalSettings?.button_setting?.button_type_settings?.normal
                ?.border_radius?.unit ?? "px";
        styles.buttonSetting.button_type_settings.hover.text_color.color =
        globalSettings?.button_setting?.button_type_settings?.hover?.text_color?.color.includes('#') ? convertHexToRgb(globalSettings?.button_setting?.button_type_settings?.hover?.text_color?.color) : "42, 133, 255";
        styles.buttonSetting.button_type_settings.hover.bg_color.color =
        globalSettings?.button_setting?.button_type_settings?.hover?.bg_color?.color.includes('#') ? convertHexToRgb(globalSettings?.button_setting?.button_type_settings?.hover?.bg_color?.color) : "255, 255, 255";
        styles.buttonSetting.button_type_settings.hover.border_color.color =
        globalSettings?.button_setting?.button_type_settings?.hover?.border_color?.color.includes('#') ? convertHexToRgb(globalSettings?.button_setting?.button_type_settings?.hover?.border_color?.color) : "42, 133, 255";
        styles.buttonSetting.button_type_settings.hover.border_radius.top =
            globalSettings?.button_setting?.button_type_settings?.normal
                ?.border_radius?.top ?? "8";
        styles.buttonSetting.button_type_settings.hover.border_radius.right =
            globalSettings?.button_setting?.button_type_settings?.normal
                ?.border_radius?.right ?? "8";
        styles.buttonSetting.button_type_settings.hover.border_radius.bottom =
            globalSettings?.button_setting?.button_type_settings?.normal
                ?.border_radius?.bottom ?? "8";
        styles.buttonSetting.button_type_settings.hover.border_radius.left =
            globalSettings?.button_setting?.button_type_settings?.normal
                ?.border_radius?.left ?? "8";
        styles.scrollToTopSetting.enable_scroll_to_top.value =
            globalSettings?.scroll_to_top_setting?.enable_scroll_to_top
                ?.value ?? true;
        styles.scrollToTopSetting.bg_color.color =
        globalSettings?.scroll_to_top_setting?.bg_color?.color.includes('#') ? convertHexToRgb(globalSettings?.scroll_to_top_setting?.bg_color?.color) : "42, 133, 255";
        styles.scrollToTopSetting.enable_scroll_to_top.value = globalSettings?.scroll_to_top_setting?.enable_scroll_to_top?.value ?? true;
        styles.scrollToTopSetting.size.value =
            globalSettings?.scroll_to_top_setting?.size?.value ?? 20;
        styles.scrollToTopSetting.size.unit =
            globalSettings?.scroll_to_top_setting?.size?.unit ?? "px";
        styles.scrollToTopSetting.right_offset.value =
            globalSettings?.scroll_to_top_setting?.right_offset?.value ??
            20;
        styles.scrollToTopSetting.right_offset.unit =
            globalSettings?.scroll_to_top_setting?.right_offset?.unit ??
            "px";
        styles.scrollToTopSetting.bottom_offset.value =
            globalSettings?.scroll_to_top_setting?.bottom_offset
                ?.value ?? 20;
        styles.scrollToTopSetting.bottom_offset.unit =
            globalSettings?.scroll_to_top_setting?.bottom_offset?.unit ??
            "px";
        styles.typographySetting.base_font.font_family.value =
            globalSettings?.typography_setting?.base_font?.font_family
                ?.value ?? "Inter, sans-serif";
        styles.typographySetting.base_font.font_size.value =
            globalSettings?.typography_setting?.base_font?.font_size
                ?.value ?? 16;
        styles.typographySetting.base_font.font_size.unit =
            globalSettings?.typography_setting?.base_font?.font_size
                ?.unit ?? "px";
        styles.typographySetting.heading_font.font_family.value =
            globalSettings?.typography_setting?.heading_font?.font_family
                ?.value ?? "Inter, sans-serif";
        styles.typographySetting.heading_font.font.unit =
            globalSettings?.typography_setting?.heading_font?.font
                ?.unit ?? "px";
        styles.typographySetting.heading_font.heading_type.h1.font_size.value =
            globalSettings?.typography_setting?.heading_font
                ?.heading_type?.h1?.font_size?.value ?? 56;
        styles.typographySetting.heading_font.heading_type.h2.font_size.value =
            globalSettings?.typography_setting?.heading_font
                ?.heading_type?.h2?.font_size?.value ?? 48;
        styles.typographySetting.heading_font.heading_type.h3.font_size.value =
            globalSettings?.typography_setting?.heading_font
                ?.heading_type?.h3?.font_size?.value ?? 42;
        styles.typographySetting.heading_font.heading_type.h4.font_size.value =
            globalSettings?.typography_setting?.heading_font
                ?.heading_type?.h4?.font_size?.value ?? 36;
        styles.typographySetting.heading_font.heading_type.h5.font_size.value =
            globalSettings?.typography_setting?.heading_font
                ?.heading_type?.h5?.font_size?.value ?? 28;
        styles.typographySetting.heading_font.heading_type.h6.font_size.value =
            globalSettings?.typography_setting?.heading_font
                ?.heading_type?.h6?.font_size?.value ?? 24;
    }
    // Remove existing font links
    const existingFontLinks = document.querySelectorAll('link[data-font-link]');
        existingFontLinks.forEach(link => {
        document.head.removeChild(link);
    });

    // Add new font links
    const bodyFontLink = document.createElement("link");
    bodyFontLink.type = "text/css";
    bodyFontLink.rel = "stylesheet";
    bodyFontLink.href = `https://fonts.googleapis.com/css2?family=${getFormattedFontFamily(styles.typographySetting.base_font.font_family.value)}&display=swap`;
    bodyFontLink.setAttribute('data-font-link', 'body-font');
    document.head.appendChild(bodyFontLink);

    const headingFontLink = document.createElement("link");
    headingFontLink.type = "text/css";
    headingFontLink.rel = "stylesheet";
    headingFontLink.href = `https://fonts.googleapis.com/css2?family=${getFormattedFontFamily(styles.typographySetting.heading_font.font_family.value)}&display=swap`;
    headingFontLink.setAttribute('data-font-link', 'heading-font');
    document.head.appendChild(headingFontLink);
});

function selectThisImage(image) {
    if (repeatorImage.value == true) {
        if(isFieldSet.value == true){
            builderStore.activeTab.layout_settings[blockIndex.value].fields[1].features[repeatorIndex.value][0].value = image;
        }else{
            builderStore.activeTab.layout_settings[1].features[
                repeatorIndex.value
            ][0].value = image;
        }
    } else {
        builderStore.activeTab.layout_settings[imageIndex.value].options.image.value =
            image;
    }
}

const openAsideImageGallery = (repeator_image,image_index,secondary_image,repeator_index,block_index,is_fieldset) => {
    clickedImage.value = null;
    repeatorImage.value = repeator_image?repeator_image.value:false;
    imageIndex.value = image_index?image_index.value:0;
    secondaryImage.value = secondary_image?secondary_image.value:false;
    repeatorIndex.value = repeator_index?repeator_index.value:0;
    blockIndex.value = block_index?block_index:0;
    isFieldSet.value = is_fieldset?is_fieldset:false;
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
  slug: ""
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
const settingToggler=(blockLayout,index)=>{
    builderStore.openSettingTab = false;
    builderStore.changeSettingTab(blockLayout);
}
</script>

<template>
    <component :is="'style'">
        :root{ --primary-color-100:{{ styles.colorSettings.brand.color }};
        --base-color-100:{{ styles.colorSettings.heading.color }};
        --base-color-80:{{ styles.colorSettings.body_text.color }};
        --button-font-size:
        <!-- {{
            styles.buttonSetting.font_size.value +
            styles.buttonSetting.font_size.unit
        }} -->
         --button-font-color:--white-color;

        --button-bg-color:{{
            styles.colorSettings.brand.color
        }}; --button-border-color:{{
            styles.colorSettings.brand.color
        }};

         --button-hover-font-color:
        {{  styles.colorSettings.brand.color  }};
        --button-hover-bg-color:--white-color;
         --button-hover-border-color:{{
            styles.buttonSetting.button_type_settings.hover.border_color.color
        }};
        --button-border-radius:8px ;

        --text-base:{{
            styles.typographySetting.base_font.font_size.value +
            styles.typographySetting.base_font.font_size.unit
        }};
         <!-- --tripCart-heading-fontFamily:{{
            styles.typographySetting.heading_font.font_family.value
        }}; -->
         --heading-h1-size:{{
            styles.typographySetting.heading_font.heading_type.h1.font_size
                .value + styles.typographySetting.heading_font.font.unit
        }}; --heading-h2-size:{{
            styles.typographySetting.heading_font.heading_type.h2.font_size
                .value + styles.typographySetting.heading_font.font.unit
        }}; --heading-h3-size:{{
            styles.typographySetting.heading_font.heading_type.h3.font_size
                .value + styles.typographySetting.heading_font.font.unit
        }}; --heading-h4-size:{{
            styles.typographySetting.heading_font.heading_type.h4.font_size
                .value + styles.typographySetting.heading_font.font.unit
        }}; --heading-h5-size:{{
            styles.typographySetting.heading_font.heading_type.h5.font_size
                .value + styles.typographySetting.heading_font.font.unit
        }}; --heading-h6-size:{{
            styles.typographySetting.heading_font.heading_type.h6.font_size
                .value + styles.typographySetting.heading_font.font.unit
        }}; --scroll-to-top-bg: {{ styles.scrollToTopSetting.bg_color.color }};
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
        }}; }

        .builder-frontend{
            --tripCart-fontFamily: {{styles.typographySetting.base_font.font_family.value}};
            --tripCart-heading-fontFamily: {{styles.typographySetting.heading_font.font_family.value}};
            h1,h2,h3,h4,h5,h6{
                font-family: var(--tripCart-heading-fontFamily);
            }
        }
        .base-font-size{
            font-size: var(--text-base);
        }
        <!-- add unit of sizes here not in watch() in all -->
    </component>
    <div class="bg-[#F7F7F7] min-h-full ">
        <Header />
        <main class="">
            <aside
                :class="toggleCustomizer ? 'w-[320px]' : ''"
                class="fixed top-0 bg-white border-r border-base-30 bottom-0 left-0 z-[9998] transition-all duration-300 ease-in-out"
            >
                <transition
                    enter-active-class="transition ease-out duration-100"
                    enter-from-class="transform opacity-0 scale-95"
                    enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100"
                    leave-to-class="transform opacity-0 scale-95"
                >
                    <div
                        v-if="toggleCustomizer"
                        class="pt-[77px] pb-6 h-screen overflow-y-auto small-scroll"
                    >
                        <EditorAside
                            @updateColorSettings="updateColorSettings"
                            @updateTypographySettings="updateTypographySettings"
                            @updateButtonSettings="updateButtonSettings"
                            @updateScrollToTopSettings="updateScrollToTopSettings"
                            @openImageGallery="openAsideImageGallery"
                            @toggleSeoModal="toggleSeoModal"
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
            <section
                :class="
                    toggleCustomizer
                        ? 'pl-[320px]'
                        : 'pl-0 transition-all ease-in-out'
                "
                class="builder-frontend base-font-size [font-family:var(--tripCart-fontFamily)] "
            >
       
                <div
                    v-if="builderStore.userBlockLayouts"
                    :style="{ '--colorpicker-test': builderStore.color }"
                    class="max-w-[1386px] p-8 mx-auto"
                >
                    <div
                        class="max-w-[860px] mx-auto"
                        v-if="builderStore.loader"
                    >
                        <FacebookLoader />
                    </div>
                    <template
                        v-else
                        v-for="(
                            userBlockLayout, index
                        ) in builderStore.userBlockLayouts"
                        :key="index"
                    >
                        <section
                            class="relative outline-option-wrapper scroll-mt-28"
                            :id="`userBlockLayout-${index}`"
                            @click="settingToggler(builderStore.userBlockLayouts[index],index)"
                        >
                      
                            <transition name="slide-up" appear>
                                <editor-selection
                                    v-if="
                                        userBlockLayout.block_name !== 'Footer'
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
                            </transition>

                            <transition name="slide-up" appear>
                                <component
                                    :is="
                                        getBlockComponent(
                                            userBlockLayout.identifier,
                                        )
                                    "
                                    :id="'userBlockLayout-' + index"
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
                            </transition>
                        </section>
                    </template>
                    <ScrollToTop
                        v-if="
                            styles.scrollToTopSetting.enable_scroll_to_top.value
                        "
                    />
                </div>
            </section>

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
      <select-file ref="asideFeature" @file-selected="selectThisImage"/>
      <PageSeoSetting
        v-if="homeSeo"
        :description="seoData.description"
        :agency-id="accountStore.companyProfile.id"
        :seo-selected-image="seoSelectedImage"
        :slug="seoData.slug"
        :title="seoData.name || 'Home'"
        :url="`${authStore.user.agency_domain}/`"
        page-type="home"
        @close-modal="closeSeoModal"
        @open-seo-gallery="toggleSeoImageDialog"
        @remove-seo-selected-image="removeSeoSelectedImage"
        @select-seo-image="seoSelectThisImage"
      />
      <select-file
        ref="seoImage"
        title="Featured Image"
        @file-selected="seoSelectThisImage"
      />
    </div>

</template>
<style lang="scss">
@import "../../../scss/frontend.scss";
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
// .fade-enter-active,
// .face-leave-active {
//     transition: opacity 200ms ease-out;
// }
// .fade-enter-from,
// .fade-leave-to {
//     @apply opacity-0 scale-95;
// }

.outline-option-wrapper {
    &:hover,
    &:focus-visible,
    &:target {
        .outline-option {
            @apply block;
        }
    }
}
</style>
