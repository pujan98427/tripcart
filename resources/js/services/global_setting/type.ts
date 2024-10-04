export type globalSetting = {
    color_setting: {
        brand: {
            title: string,
            color: string,
            showColorPicker: boolean,
        },
        heading: {
            title: string,
            color: string,
            showColorPicker: boolean,
        },
        body_text: {
            title: string,
            color: string,
            showColorPicker: boolean,
        }
    };
    typography_setting: {
        base_font: {
            title: {
                type: "text",
                value: "Base Font",
            },
            font_family: {
                type: "select",
                text: "Font Family",
                value: "Inter, sans-serif, 100,200,300,regular,500,600,700,800,900,100italic,200italic,300italic,italic,500italic,600italic,700italic,800italic,900italic",
            },
            font_size: {
                type: "slider",
                text: "Font Size",
                unit: "px",
                value: 18,
            },
        },
        heading_font: {
            title: {
                type: "text",
                value: "Heading Font",
            },
            font_family: {
                type: "select",
                text: "Font Family",
                value: "Inter, sans-serif, 100,200,300,regular,500,600,700,800,900,100italic,200italic,300italic,italic,500italic,600italic,700italic,800italic,900italic",
            },
            font: {
                type: "text",
                text: "Font Size",
                unit: "px",
            },
            heading_type: {
                h1: {
                    title: {
                        type: "text",
                        value: "H1",
                        isActive: true,
                    },
                    font_size: {
                        type: "slider",
                        text: "Font Size",
                        unit: "px",
                        value: 18,
                    },
                },
                h2: {
                    title: {
                        type: "text",
                        value: "H2",
                        isActive: false,
                    },
                    font_size: {
                        type: "slider",
                        text: "Font Size",
                        unit: "px",
                        value: 18,
                    },
                },
                h3: {
                    title: {
                        type: "text",
                        value: "H3",
                        isActive: false,
                    },
                    font_size: {
                        type: "slider",
                        text: "Font Size",
                        unit: "px",
                        value: 18,
                    },
                },
                h4: {
                    title: {
                        type: "text",
                        value: "H4",
                        isActive: false,
                    },
                    font_size: {
                        type: "slider",
                        text: "Font Size",
                        unit: "px",
                        value: 18,
                    },
                },
                h5: {
                    title: {
                        type: "text",
                        value: "H5",
                        isActive: false,
                    },
                    font_size: {
                        type: "slider",
                        text: "Font Size",
                        unit: "px",
                        value: 18,
                    },
                },
                h6: {
                    title: {
                        type: "text",
                        value: "H6",
                        isActive: false,
                    },
                    font_size: {
                        type: "slider",
                        text: "Font Size",
                        unit: "px",
                        value: 18,
                    },
                },
            },
        },
    };
    scroll_to_top_setting: {
        enable_scroll_to_top: {
            type: "toggle",
            text: "Enable Scroll To Top",
            value: true,
        },
        bg_color: {
            type: "color_picker",
            text: "Background Color",
            color: "#2A85FF",
            showColorPicker: false,
        },
        size: {
            type: "slider",
            text: "Size",
            value: 20,
            unit: "px",
        },
        right_offset: {
            type: "slider",
            text: "Right Offset",
            value: 40,
            unit: "px",
        },
        bottom_offset: {
            type: "slider",
            text: "Bottom Offset",
            value: 70,
            unit: "px",
        },
    };
}
