import RawTool from "@editorjs/raw";

export default class CustomRawTool extends RawTool {
    render() {
        const wrapper = super.render();
        const textarea = wrapper.querySelector("textarea");
        
        if (textarea) {
            textarea.addEventListener("keydown", (event) => {
                event.stopPropagation();
            }, true);
        }
        
        return wrapper;
    }
} 