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
import List from "@editorjs/list";

function initializeEditor(editorId, blocksId) {
    console.log(blocksId);
    const data = JSON.parse(document.getElementById(blocksId).value.replace("&quot;", "") || "{}");

    return new EditorJS({
        holder: editorId,
        readOnly: true,
        data: data,
        tools: {
            header: Header,
            delimiter: Delimiter,
            link: LinkTool,
            raw: RawTool,
            quote: Quote,
            table: {
                class: Table,
                inlineToolbar: true,
            },
            checklist: Checklist,
            image: { class: GalleryImage, config: { readOnly: true } },
            nestedList: NestedList,
            list: {
                class: List,
                inlineToolbar: true,
                config: {
                    defaultStyle: "unordered",
                },
            },
            unorderedList: {class: List,inlineToolbar: true},
            embed: Embed
        }
    });
}

function initializeEditors(editors) {
    const editorInstances = {};

    editors.forEach((editor, index) => {
        if (document.getElementById(editor.editorId) != null) {
            editorInstances[`editor${index + 1}`] = initializeEditor(editor.editorId, editor.blocksId);
        }
    });

    return editorInstances;
}

window.addEventListener("DOMContentLoaded", () => {
    const editors = window.editors || [];
    window.editorInstances = initializeEditors(editors);
});

//if you want to use the editor instances in your code, you can access them like this:
// @push("scripts")
// <script>
// window.editors = [
//     { editorId: "editorjs", blocksId: "blocks" },
// ];
// </script>
// @endpush