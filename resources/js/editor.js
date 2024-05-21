import EditorJS from "@editorjs/editorjs";
import Header from "@editorjs/header";
import Delimiter from "@editorjs/delimiter";
import LinkTool from "@editorjs/link";
import RawTool from "@editorjs/raw";
import Quote from "@editorjs/quote";
import Table from "@editorjs/table";
import Checklist from "@editorjs/checklist";
import ImageTool from "@editorjs/image";
import NestedList from "@editorjs/nested-list";
import Embed from "@editorjs/embed";
import List from "@editorjs/list";

window.addEventListener("DOMContentLoaded", (event) => {
    const data = JSON.parse(document.getElementById("blocks").value.replace("&quot;", "") || "{}");

    const editor = new EditorJS({
        holder: "editorjs",

        // onChange: async function () {
        //     const data = await editor.save();
        //
        //     document.getElementById("blocks").value = JSON.stringify(data);
        // },
        readOnly: true,
        data: data,
        tools : {
            header: Header,
            delimiter: Delimiter,
            link: LinkTool,
            raw: RawTool,
            quote: Quote,
            table: Table,
            checklist: Checklist,
            image: ImageTool,
            nestedList: NestedList,
            list: List,
            embed: Embed
        }
    });

    window.editor = editor;
});
