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
    button_setting: {
        font_size: {
            type: string,
            value: string,
            unit: string,
        },
        button_type_settings: {
            normal: {
                title: {
                    type: string,
                    text: string
                },
                isActive: {
                    type: string,
                    value: boolean,
                },
                text_color: {
                    type: string,
                    title: string,
                    color: string,
                    showColorPicker: boolean,
                },
                bg_color: {
                    type: string,
                    title: string,
                    color: string,
                    showColorPicker: boolean,
                },
                border_color: {
                    type: string,
                    title: string,
                    color: string,
                    showColorPicker: boolean,
                },
                border_radius: {
                    type: string,
                    unit: string,
                    title: string,
                    top: string,
                    right: string,
                    bottom: string,
                    left: string,
                }
            },
            hover: {
                title: {
                    type: string,
                    text: string
                },
                isActive: {
                    type: string,
                    value: boolean,
                },
                text_color: {
                    type: string,
                    title: string,
                    color: string,
                    showColorPicker: boolean,
                },
                bg_color: {
                    type: string,
                    title: string,
                    color: string,
                    showColorPicker: boolean,
                },
                border_color: {
                    type: string,
                    title: string,
                    color: string,
                    showColorPicker: boolean,
                },
                border_radius: {
                    type: string,
                    unit: string,
                    title: string,
                    top: string,
                    right: string,
                    bottom: string,
                    left: string,
                }
            }
        }
    };
    typographySetting: Array<string>;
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
            value: 20,
            unit: "px",
        },
    };
}
