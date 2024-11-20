import Header from "@editorjs/header";
import Delimiter from "@editorjs/delimiter";
import RawTool from "@editorjs/raw";
import Quote from "@editorjs/quote";
import Table from "@editorjs/table";
import Checklist from "@editorjs/checklist";
import NestedList from "@editorjs/nested-list";
import Embed from "@editorjs/embed";
import Marker from "@editorjs/marker";
import Alert from "editorjs-alert";
import Iframe from "@hammaadhrasheedh/editorjs-iframe";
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
    },
    Marker: {
        class: Marker,
        shortcut: "CMD+SHIFT+M",
    },
    alert: {
        class: Alert,
        inlineToolbar: true,
        shortcut: 'CMD+SHIFT+A',
        config: {
            alertTypes: ['primary', 'secondary', 'info', 'success', 'warning', 'danger', 'light', 'dark'],
            defaultType: 'primary',
            messagePlaceholder: 'Enter something',
        },
    },
    iframe: Iframe,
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
