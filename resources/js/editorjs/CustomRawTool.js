import RawTool from "@editorjs/raw";

export default class CustomRawTool extends RawTool {
    constructor({ data, config, api, block, readOnly }) {
        super({ data, config, api, block, readOnly });
        this._textarea = null;
    }

    render() {
        const wrapper = super.render();
        this._textarea = wrapper.querySelector("textarea");
        if (this._textarea) {
            this._textarea.addEventListener("keydown", (event) => {
                event.stopPropagation();
            }, true);

            this._textarea.addEventListener("keyup", (event) => {
                event.stopPropagation();
            }, true);

            this._textarea.addEventListener("input", (event) => {
                event.stopPropagation();
            }, true);
        }
        return wrapper;
    }

    save(blockContent) {
        // Use the textarea reference to get the value
        return {
            html: this._textarea ? this._textarea.value : ''
        };
    }
} 