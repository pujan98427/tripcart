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

import TemplateLibrary from "./component/template-library/TemplateLibrary.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import EditorSelection from "@/pages/Editor/component/Selection/EditorSelection.vue";

const builderStore = useBuilderStore();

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

function handleCustomizer() {
    toggleCustomizer.value = !toggleCustomizer.value;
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
console.log(builderStore.deleteBlockReference);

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
        globalSettings.value = response.data ?? null;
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
                value: 24,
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
            value: 56,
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
    globalSettings.value.color_setting = colorSetting;
};
const updateTypographySettings = (typographySetting) => {
    console.log("index");
    globalSettings.value.typography_setting = typographySetting;
};
const updateButtonSettings = (buttonSetting) => {
    globalSettings.value.button_setting = buttonSetting;
};
const updateScrollToTopSettings = (scrollToTopSetting) => {
    globalSettings.value.scroll_to_top_setting = scrollToTopSetting;
};
watch(globalSettings, (newData) => {
    if (newData) {
        styles.colorSettings.brand.color =
        globalSettings?.value?.color_setting?.brand?.color.includes('#') ? convertHexToRgb(globalSettings?.value?.color_setting?.brand?.color) :
            "42, 133, 255";
        styles.colorSettings.heading.color =
        globalSettings?.value?.color_setting?.heading?.color.includes('#') ? convertHexToRgb(globalSettings?.value?.color_setting?.heading?.color) : "0,0,0";
        styles.colorSettings.body_text.color =
        globalSettings?.value?.color_setting?.body_text?.color.includes('#') ? convertHexToRgb(globalSettings?.value?.color_setting?.body_text?.color) : "0,0,0";
        styles.buttonSetting.font_size.value =
            globalSettings?.value?.button_setting?.font_size?.value ?? "48";
        styles.buttonSetting.font_size.unit =
            globalSettings?.value?.button_setting?.font_size?.unit ?? "px";
        styles.buttonSetting.button_type_settings.normal.text_color.color =
        globalSettings?.value?.button_setting?.button_type_settings?.normal?.text_color?.color.includes('#') ? convertHexToRgb(globalSettings?.value?.button_setting?.button_type_settings?.normal?.text_color?.color) : "42, 133, 255";
        styles.buttonSetting.button_type_settings.normal.bg_color.color =
        globalSettings?.value?.button_setting?.button_type_settings?.normal?.bg_color?.color.includes('#') ? convertHexToRgb(globalSettings?.value?.button_setting?.button_type_settings?.normal?.bg_color?.color) : "255, 255, 255";
        styles.buttonSetting.button_type_settings.normal.border_color.color =
        globalSettings?.value?.button_setting?.button_type_settings?.normal?.border_color?.color.includes('#') ? convertHexToRgb(globalSettings?.value?.button_setting?.button_type_settings?.normal?.border_color?.color) : "42, 133, 255";
        styles.buttonSetting.button_type_settings.normal.border_radius.top =
            globalSettings?.value?.button_setting?.button_type_settings?.normal
                ?.border_radius?.top ?? "8";
        styles.buttonSetting.button_type_settings.normal.border_radius.right =
            globalSettings?.value?.button_setting?.button_type_settings?.normal
                ?.border_radius?.right ?? "8";
        styles.buttonSetting.button_type_settings.normal.border_radius.bottom =
            globalSettings?.value?.button_setting?.button_type_settings?.normal
                ?.border_radius?.bottom ?? "8";
        styles.buttonSetting.button_type_settings.normal.border_radius.left =
            globalSettings?.value?.button_setting?.button_type_settings?.normal
                ?.border_radius?.left ?? "8";
        styles.buttonSetting.button_type_settings.normal.border_radius.unit =
            globalSettings?.value?.button_setting?.button_type_settings?.normal
                ?.border_radius?.unit ?? "px";
        styles.buttonSetting.button_type_settings.hover.text_color.color =
        globalSettings?.value?.button_setting?.button_type_settings?.hover?.text_color?.color.includes('#') ? convertHexToRgb(globalSettings?.value?.button_setting?.button_type_settings?.hover?.text_color?.color) : "42, 133, 255";
        styles.buttonSetting.button_type_settings.hover.bg_color.color =
        globalSettings?.value?.button_setting?.button_type_settings?.hover?.bg_color?.color.includes('#') ? convertHexToRgb(globalSettings?.value?.button_setting?.button_type_settings?.hover?.bg_color?.color) : "255, 255, 255";
        styles.buttonSetting.button_type_settings.hover.border_color.color =
        globalSettings?.value?.button_setting?.button_type_settings?.hover?.border_color?.color.includes('#') ? convertHexToRgb(globalSettings?.value?.button_setting?.button_type_settings?.hover?.border_color?.color) : "42, 133, 255";
        styles.buttonSetting.button_type_settings.hover.border_radius.top =
            globalSettings?.value?.button_setting?.button_type_settings?.normal
                ?.border_radius?.top ?? "8";
        styles.buttonSetting.button_type_settings.hover.border_radius.right =
            globalSettings?.value?.button_setting?.button_type_settings?.normal
                ?.border_radius?.right ?? "8";
        styles.buttonSetting.button_type_settings.hover.border_radius.bottom =
            globalSettings?.value?.button_setting?.button_type_settings?.normal
                ?.border_radius?.bottom ?? "8";
        styles.buttonSetting.button_type_settings.hover.border_radius.left =
            globalSettings?.value?.button_setting?.button_type_settings?.normal
                ?.border_radius?.left ?? "8";
        styles.scrollToTopSetting.enable_scroll_to_top.value =
            globalSettings?.value?.scroll_to_top_setting?.enable_scroll_to_top
                ?.value ?? true;
        styles.scrollToTopSetting.bg_color.color =
        globalSettings?.value?.scroll_to_top_setting?.bg_color?.color.includes('#') ? convertHexToRgb(globalSettings?.value?.scroll_to_top_setting?.bg_color?.color) : "42, 133, 255";
        styles.scrollToTopSetting.enable_scroll_to_top.value = globalSettings?.value?.scroll_to_top_setting?.enable_scroll_to_top?.value ?? true;
        styles.scrollToTopSetting.size.value =
            globalSettings?.value?.scroll_to_top_setting?.size?.value ?? 48;
        styles.scrollToTopSetting.size.unit =
            globalSettings?.value?.scroll_to_top_setting?.size?.unit ?? "px";
        styles.scrollToTopSetting.right_offset.value =
            globalSettings?.value?.scroll_to_top_setting?.right_offset?.value ??
            20;
        styles.scrollToTopSetting.right_offset.unit =
            globalSettings?.value?.scroll_to_top_setting?.right_offset?.unit ??
            "px";
        styles.scrollToTopSetting.bottom_offset.value =
            globalSettings?.value?.scroll_to_top_setting?.bottom_offset
                ?.value ?? 20;
        styles.scrollToTopSetting.bottom_offset.unit =
            globalSettings?.value?.scroll_to_top_setting?.bottom_offset?.unit ??
            "px";
        styles.typographySetting.base_font.font_family.value =
            globalSettings?.value?.typography_setting?.base_font?.font_family
                ?.value ?? "Inter, sans-serif";
        styles.typographySetting.base_font.font_size.value =
            globalSettings?.value?.typography_setting?.base_font?.font_size
                ?.value ?? 18;
        styles.typographySetting.base_font.font_size.unit =
            globalSettings?.value?.typography_setting?.base_font?.font_size
                ?.unit ?? "px";
        styles.typographySetting.heading_font.font_family.value =
            globalSettings?.value?.typography_setting?.heading_font?.font_family
                ?.value ?? "Inter, sans-serif";
        styles.typographySetting.heading_font.font.unit =
            globalSettings?.value?.typography_setting?.heading_font?.font
                ?.unit ?? "px";
        styles.typographySetting.heading_font.heading_type.h1.font_size.value =
            globalSettings?.value?.typography_setting?.heading_font
                ?.heading_type?.h1?.font_size?.value ?? 56;
        styles.typographySetting.heading_font.heading_type.h2.font_size.value =
            globalSettings?.value?.typography_setting?.heading_font
                ?.heading_type?.h2?.font_size?.value ?? 48;
        styles.typographySetting.heading_font.heading_type.h3.font_size.value =
            globalSettings?.value?.typography_setting?.heading_font
                ?.heading_type?.h3?.font_size?.value ?? 42;
        styles.typographySetting.heading_font.heading_type.h4.font_size.value =
            globalSettings?.value?.typography_setting?.heading_font
                ?.heading_type?.h4?.font_size?.value ?? 36;
        styles.typographySetting.heading_font.heading_type.h5.font_size.value =
            globalSettings?.value?.typography_setting?.heading_font
                ?.heading_type?.h5?.font_size?.value ?? 28;
        styles.typographySetting.heading_font.heading_type.h6.font_size.value =
            globalSettings?.value?.typography_setting?.heading_font
                ?.heading_type?.h6?.font_size?.value ?? 24;
    }
});
</script>

<template>
    <component :is="'style'">
        :root{ --primary-color-100:{{ styles.colorSettings.brand.color }};
        --base-color-100:{{ styles.colorSettings.heading.color }};
        --base-color-80:{{ styles.colorSettings.body_text.color }};
        --button-font-size:
        {{
            styles.buttonSetting.font_size.value +
            styles.buttonSetting.font_size.unit
        }}; --button-font-color:
        {{ styles.buttonSetting.button_type_settings.normal.text_color.color }};
        --button-bg-color:{{
            styles.buttonSetting.button_type_settings.normal.bg_color.color
        }}; --button-border-color:{{
            styles.buttonSetting.button_type_settings.normal.border_color.color
        }}; --button-border-radius-top:{{
            styles.buttonSetting.button_type_settings.normal.border_radius.top +
            styles.buttonSetting.button_type_settings.normal.border_radius.unit
        }}; --button-border-radius-right:{{
            styles.buttonSetting.button_type_settings.normal.border_radius
                .right +
            styles.buttonSetting.button_type_settings.normal.border_radius.unit
        }}; --button-border-radius-bottom:{{
            styles.buttonSetting.button_type_settings.normal.border_radius
                .bottom +
            styles.buttonSetting.button_type_settings.normal.border_radius.unit
        }}; --button-border-radius-left:{{
            styles.buttonSetting.button_type_settings.normal.border_radius
                .left +
            styles.buttonSetting.button_type_settings.normal.border_radius.unit
        }}; --button-hover-font-color:
        {{ styles.buttonSetting.button_type_settings.hover.text_color.color }};
        --button-hover-bg-color:{{
            styles.buttonSetting.button_type_settings.hover.bg_color.color
        }}; --button-hover-border-color:{{
            styles.buttonSetting.button_type_settings.hover.border_color.color
        }}; --button-hover-border-radius-top:{{
            styles.buttonSetting.button_type_settings.normal.border_radius.top +
            styles.buttonSetting.button_type_settings.normal.border_radius.unit
        }}; --button-hover-border-radius-right:{{
            styles.buttonSetting.button_type_settings.normal.border_radius
                .right +
            styles.buttonSetting.button_type_settings.normal.border_radius.unit
        }}; --button-hover-border-radius-bottom:{{
            styles.buttonSetting.button_type_settings.normal.border_radius
                .bottom +
            styles.buttonSetting.button_type_settings.normal.border_radius.unit
        }}; --button-hover-border-radius-left:{{
            styles.buttonSetting.button_type_settings.normal.border_radius
                .left +
            styles.buttonSetting.button_type_settings.normal.border_radius.unit
        }}; 
        <!-- --tripCart-fontFamily:{{
            styles.typographySetting.base_font.font_family.value
        }}; -->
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
        <!-- add unit of sizes here not in watch() in all -->
    </component>
    <Layout class="root">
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
                            @updateScrollToTopSettings="
                                updateScrollToTopSettings
                            "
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
                        ? 'pl-[353px]'
                        : 'pl-0 transition-all ease-in-out'
                "
                class="builder-frontend [font-family:var(--tripCart-fontFamily)]"
            >
                <div
                    v-if="builderStore.userBlockLayouts"
                    :style="{ '--colorpicker-test': builderStore.color }"
                    class="max-w-[1386px] p-8 bg-[var(--colorpicker-test)] ml-auto 2xl:mx-auto"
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
                        >
                            <transition name="slide-up" appear>
                                <editor-selection
                                    v-if="
                                        userBlockLayout.block_type !== 'footer'
                                    "
                                    :block-layout-count="
                                        userBlockLayout.block_layout_count
                                    "
                                    :index="index"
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
            <Modal
                v-if="imageModal"
                title="Featured Image"
                :max-width="'max-w-screen relative bg-white rounded-2xl'"
                :max-height="'!static pb-24'"
                :fullHeight="true"
                @closeModal="closeModal"
            >
                <div class="flex mt-6">
                    <span class="">
                        <input
                            id="galleryLibrary"
                            v-model="galleryDirective.selectedOption"
                            class="hidden peer"
                            name=""
                            type="radio"
                            value="library"
                            @change="handleTabChange"
                        />
                        <label
                            class="block pb-3.5 cursor-pointer text-sm font-semibold border-b-2 text-base-50 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-100 transition-all duration-300 w-full text-center ease-in-out px-1"
                            for="galleryLibrary"
                        >
                            Media Library
                        </label>
                    </span>
                    <span class="">
                        <input
                            id="galleryUpload"
                            v-model="galleryDirective.selectedOption"
                            class="hidden peer"
                            name=""
                            type="radio"
                            value="upload"
                            @change="handleTabChange"
                        />
                        <label
                            class="block pb-3.5 cursor-pointer text-sm font-semibold text-base-50 border-b-2 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-100 transition-all duration-300 w-full text-center ease-in-out px-6"
                            for="galleryUpload"
                        >
                            Upload Files
                        </label>
                    </span>
                </div>
                <div class="border-b border-base-30 mb-6"></div>
                <div
                    class=""
                    v-if="galleryDirective.selectedOption === 'library'"
                >
                    <template>
                        <div class="flex gap-6">
                            <div class="flex-1">
                                <ul class="flex flex-wrap gap-4">
                                    <li
                                        v-for="(image, key) in 7"
                                        :key="key"
                                        class="h-full w-full cursor-pointer rounded-xl"
                                        :class="
                                            galleryDirective.attachmentDetail &&
                                            imageModal
                                                ? 'flex-[1_0_calc(100%_/_8)] max-w-[calc(100%_/_7)]'
                                                : 'flex-[1_0_calc(100%_/_10)] max-w-[calc(100%_/_10)]'
                                        "
                                    >
                                        <div class="relative rounded-lg">
                                            <div
                                                class="absolute top-0 right-0 left-0 bottom-0 z-10"
                                            >
                                                <input
                                                    :id="image.id"
                                                    :value="image"
                                                    class="hidden peer"
                                                    type="checkbox"
                                                />
                                                <label
                                                    :for="image.id"
                                                    class="rounded-lg peer-checked:border-primary-100 peer-checked:border-[5px] cursor-pointer absolute top-0 left-0 right-0 bottom-0"
                                                ></label>
                                            </div>
                                            <div
                                                class="before:content-[''] before:block before:pt-[70%] rounded-lg"
                                            >
                                                <div
                                                    class="absolute top-0 left-0 bottom-0 right-0 rounded-lg overflow-hidden"
                                                >
                                                    <div
                                                        class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4"
                                                    >
                                                        <img
                                                            :src="image.path"
                                                            class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>

                            <transition
                                enter-active-class="transition ease-out duration-100"
                                enter-from-class="transform opacity-0 scale-95"
                                enter-to-class="transform opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-75"
                                leave-from-class="transform opacity-100 scale-100"
                                leave-to-class="transform opacity-0 scale-95"
                            >
                                <div
                                    class="bg-primary-10 max-w-[352px] w-full rounded-lg p-6"
                                    v-if="
                                        galleryDirective.attachmentDetail &&
                                        imageModal
                                    "
                                >
                                    <div
                                        class="flex items-center justify-between"
                                    >
                                        <h4 class="text-lg text-base-90">
                                            Details
                                        </h4>
                                        <button
                                            class="text-alert-red hover:opacity-70"
                                            @click="
                                                galleryDirective.attachmentDetail = false
                                            "
                                        >
                                            <CrossSvg />
                                        </button>
                                    </div>
                                    <div
                                        class="my-4 border-base-30 border-b"
                                    ></div>
                                    <div class="space-y-3">
                                        <div
                                            class="flex text-sm justify-between gap-3"
                                        >
                                            <label class="basis-[102px]"
                                                >File name:</label
                                            >
                                            <strong class="flex-1 text-right">
                                                <!-- {{
                                                    galleryFormData.title
                                                }} -->
                                            </strong>
                                        </div>
                                        <div
                                            class="flex text-sm justify-between gap-3"
                                        >
                                            <label class="basis-[102px]"
                                                >File size:</label
                                            >
                                            <strong class="flex-1 text-right">
                                                <!-- {{ galleryFormData.size }} -->
                                            </strong>
                                        </div>
                                        <div
                                            class="flex text-sm justify-between gap-3"
                                        >
                                            <label class="basis-[102px]"
                                                >Uploaded on:</label
                                            >
                                            <strong class="flex-1 text-right">
                                                <!-- {{
                                                    galleryFormData.created_at
                                                }} -->
                                            </strong>
                                        </div>
                                        <div
                                            class="flex text-sm justify-between gap-3"
                                        >
                                            <label class="basis-[102px]"
                                                >Dimensions:</label
                                            >
                                            <strong class="flex-1 text-right">
                                                <!-- {{ galleryFormData.width }} x
                                                {{ galleryFormData.height }} -->
                                            </strong>
                                        </div>
                                    </div>
                                    <div
                                        class="my-6 border-base-30 border-b"
                                    ></div>
                                    <form>
                                        <div class="">
                                            <div class="space-y-4">
                                                <div class="">
                                                    <label
                                                        for="title"
                                                        class="text-sm font-medium text-base-100"
                                                        >File Name</label
                                                    >
                                                    <Input
                                                        type="text"
                                                        placeholder="Enter Image Alt Text"
                                                        class="w-full mt-1.5"
                                                    />
                                                    <!-- <ValidationError
                                                            :errors="
                                                                ValidationErrors.title
                                                            "
                                                        /> -->
                                                </div>
                                                <div class="">
                                                    <label
                                                        for="title"
                                                        class="text-sm font-medium text-base-100"
                                                        >Alternative Text</label
                                                    >
                                                    <Input
                                                        type="text"
                                                        placeholder="Enter Image Alt Text"
                                                        class="w-full mt-1.5"
                                                    />
                                                    <!-- <ValidationError
                                                            :errors="
                                                                ValidationErrors.title
                                                            "
                                                        /> -->
                                                </div>
                                                <div class="">
                                                    <label
                                                        for="title"
                                                        class="text-sm font-medium text-base-100"
                                                        >Caption</label
                                                    >

                                                    <textarea
                                                        class="mt-1.5 w-full border border-base-30 rounded shadow-1 py-2.5 px-4 resize-none min-h-[68px]"
                                                        cols="50"
                                                        placeholder="Enter Image Caption"
                                                        v-autoResize
                                                    ></textarea>
                                                    <!-- <ValidationError
                                                            :errors="
                                                                ValidationErrors.caption
                                                            "
                                                        /> -->
                                                </div>
                                                <div class="text-right">
                                                    <Button
                                                        classes="py-[7px] px-6 inline-flex"
                                                        type="submit"
                                                        >Update</Button
                                                    >
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </transition>
                        </div>
                    </template>
                </div>
                <div
                    class=""
                    v-if="galleryDirective.selectedOption === 'upload'"
                >
                    <form>
                        <div class="">
                            <div class="">
                                <div class="mt-4">
                                    <input
                                        id="gallery-upload"
                                        ref="fileInput"
                                        accept="image/*"
                                        multiple
                                        name="gallery-upload"
                                        style="display: none"
                                        type="file"
                                    />

                                    <label for="gallery-upload">
                                        <div
                                            class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
                                        >
                                            <span
                                                class="inline-block text-center text-primary-100"
                                            >
                                                <UploadSvg />
                                            </span>
                                            <p class="text-sm mt-3">
                                                <span
                                                    class="font-semibold text-primary-100"
                                                    >Click to upload</span
                                                >
                                                or drag and drop
                                            </p>
                                            <p class="text-xs mt-1">
                                                PNG, JPG, Max upload size 2MB.
                                            </p>
                                        </div>
                                    </label>
                                </div>
                                <template>
                                    <ul class="flex flex-wrap gap-4 mt-4">
                                        <li
                                            v-for="(url, index) in 6"
                                            :key="url"
                                            class="flex-[0_0_165px] h-full w-full cursor-pointer rounded-xl"
                                        >
                                            <div class="relative rounded-lg">
                                                <button
                                                    class="bg-white absolute top-2/4 z-10 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-alert-red hover:text-alert-red/90"
                                                    type="button"
                                                >
                                                    <DeleteSvg />
                                                </button>
                                                <div
                                                    class="before:content-[''] before:block before:pt-[70%] rounded-lg"
                                                >
                                                    <div
                                                        class="absolute top-0 left-0 bottom-0 right-0 rounded-lg overflow-hidden"
                                                    >
                                                        <div
                                                            class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4"
                                                        >
                                                            <img
                                                                :src="url"
                                                                alt="Preview"
                                                                class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"
                                                            />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </template>
                            </div>
                        </div>
                    </form>
                </div>
                <div
                    class="fixed w-full z-10 left-[25px] bottom-4 max-w-[calc(100%_-_43px)] mx-auto bg-white rounded-b-2xl py-6 text-right border-t border-base-30 pr-16"
                    v-if="galleryDirective.selectedOption === 'library'"
                >
                    <Button classes="py-[7px] px-6 inline-flex" >Insert </Button>
                </div>
            </Modal>
        </transition>
    </Layout>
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
