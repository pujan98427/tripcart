import EditorJS from "@editorjs/editorjs";
import Header from "@editorjs/header";
import Delimiter from "@editorjs/delimiter";
import LinkTool from "@editorjs/link";
import RawTool from "@editorjs/raw";
import Quote from "@editorjs/quote";
import Table from "@editorjs/table";
import Checklist from "@editorjs/checklist";
import NestedList from "@editorjs/nested-list";
import Embed from "@editorjs/embed";
import GalleryImage from "./editorjs/GalleryImage";
import CustomForm from "./editorjs/CustomForm";
import Marker from "@editorjs/marker";
import Alert from "editorjs-alert";
import Iframe from "@hammaadhrasheedh/editorjs-iframe";

class CustomEditorJSEmbed extends Embed {
    render() {
        this.element = Embed.prototype.render.call(this);

        if (!this.data.caption) {
            this.element.removeChild(this.element.lastChild);
        }

        return this.element;
    }
}
window.addEventListener("DOMContentLoaded", (event) => {
    const data = JSON.parse(document.getElementById("blocks").value.replace("&quot;", "") || "{}");

    window.editor = new EditorJS({
        holder: "editorjs",

        // onChange: async function () {
        //     const data = await editor.save();
        //
        //     document.getElementById("blocks").value = JSON.stringify(data);
        // },
        readOnly: true,
        data: data,
        tools: {
            header: Header,
            delimiter: Delimiter,
            link: LinkTool,
            RawTool: RawTool,
            quote: Quote,
            table: {
                class: Table,
                inlineToolbar: true,
            },
            checklist: Checklist,
            image: { class: GalleryImage, config: { readOnly: true } },
            nestedList: NestedList,
            list: {
                class: NestedList,
                inlineToolbar: true,
                config: {
                    defaultStyle: "unordered",
                },
            },
            embed: CustomEditorJSEmbed,
            customForm: { class: CustomForm, config: { readOnly: true } },
            Marker: {
                class: Marker,
                shortcut: 'CMD+SHIFT+M',
            },
            alert: Alert,
            iframe: Iframe,

        },
        // onReady: () => {
        //     const forms = document.querySelectorAll(".custom_form");
        //     forms.forEach((form) => {
        //         const submitButton = document.createElement("button");
        //         submitButton.type = "submit";
        //         submitButton.innerText = "Submit";
        //         form.appendChild(submitButton);
        //     });
        // }
    });
});
