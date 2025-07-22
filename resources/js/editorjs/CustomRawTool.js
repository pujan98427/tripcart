import RawTool from "@editorjs/raw";

export default class CustomRawTool extends RawTool {
    constructor({ data, config, api, block, readOnly }) {
        super({ data, config, api, block, readOnly });
    }

    render() {
        const wrapper = super.render();
        
        // Find the textarea in the rendered element
        const textarea = wrapper.querySelector("textarea");
        if (textarea) {
            // Add event listeners to ensure backspace works
            textarea.addEventListener("keydown", (event) => {
                // Allow all keyboard events including backspace
                event.stopPropagation();
            }, true);
            
            textarea.addEventListener("keyup", (event) => {
                event.stopPropagation();
            }, true);
            
            textarea.addEventListener("input", (event) => {
                event.stopPropagation();
            }, true);
        }
        
        return wrapper;
    }
} 