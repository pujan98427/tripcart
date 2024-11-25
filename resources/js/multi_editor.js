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
import Marker from "@editorjs/marker";
import Alert from "editorjs-alert";
import Iframe from "@hammaadhrasheedh/editorjs-iframe";

function initializeEditor(editorId, blocksId) {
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
            embed: Embed,
            alert: Alert,
            iframe: Iframe,
            Marker: {
                class: Marker,
                shortcut: 'CMD+SHIFT+M',
            },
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
