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
    buttonSetting: {
        font_size: {
            type: string,
            value: number,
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
                    value: booelan,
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
                    top: number,
                    right: number,
                    bottom: number,
                    left: number,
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
                    top: number,
                    right: number,
                    bottom: number,
                    left: number,
                }
            }
        }
    };
    typographySetting: Array<string>;
    scrollToTopSetting: Array<string>;
}
