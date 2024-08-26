export type features = {
    is_redirection_enabled: boolean,
    is_custom_script_enabled: boolean,
    is_custom_css_enabled: boolean,
    redirection: {
        from: string,
        to: string,
        redirectionType: string,
    },
    custom_script: {
        header: string,
        body: string,
        footer: string,
        is_enabled: boolean,
    },
    custom_css: {
        css: string,
        is_enabled: boolean,
    }
};