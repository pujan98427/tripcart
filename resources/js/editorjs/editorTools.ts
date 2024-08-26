import Header from "@editorjs/header";
import Delimiter from "@editorjs/delimiter";
import LinkTool from "@editorjs/link";
import RawTool from "@editorjs/raw";
import Quote from "@editorjs/quote";
import Table from "@editorjs/table";
import Checklist from "@editorjs/checklist";
import NestedList from "@editorjs/nested-list";
import Embed from "@editorjs/embed";
import Marker from "@editorjs/marker";

export const editorTools = {
    header: {
        class: Header,
        inlineToolbar: ["link"]
    },
    nestedList: NestedList,
    // list: {
    //     class: NestedList,
    //     inlineToolbar: true,
    //     config: {
    //         defaultStyle: "unordered",
    //     },
    // },
    // LinkTool: {
    //     class: LinkTool,
    //     inlineToolbar: true,
    //     config: {
    //         endpoint: null,
    //     }
    // },
    RawTool: {
        class: RawTool,
        inlineToolbar: true
    },
    quote: {
        class: Quote,
        inlineToolbar: true,
        shortcut: "CMD+SHIFT+O",
        config: {
            quotePlaceholder: "Enter a quote",
            captionPlaceholder: "Quote's author"
        }
    },
    checklist: {
        class: Checklist,
        inlineToolbar: true
    },
    delimiter: {
        class: Delimiter,
        inlineToolbar: true
    },
    table: {
        class: Table,
        inlineToolbar: true
    },
    embed: {
        class: Embed,
        inlineToolbar: true,
        config: {
            services: {
                youtube: true,
                codepen: {
                    regex: /https?:\/\/codepen.io\/([^\/\?\&]*)\/pen\/([^\/\?\&]*)/,
                    embedUrl:
            "https://codepen.io/<%= remote_id %>?height=300&theme-id=0&default-tab=css,result&embed-version=2",
                    html: "<iframe height='300' scrolling='no' frameborder='no' allowtransparency='true' allowfullscreen='true' style='width: 100%;'></iframe>",
                    height: 300,
                    width: 600,
                    id: (groups) => groups.join("/embed/")
                }
            }
        }
    },
    Marker: {
        class: Marker,
        shortcut: "CMD+SHIFT+M",
    },
};

export const getAllTools = () => {
    return editorTools;
};

export const getSelectedTools = (tools: (keyof typeof editorTools)[]) => {
    return tools.reduce((selectedTools, tool) => {
        selectedTools[tool] = editorTools[tool];
        return selectedTools;
    }, {});
}
