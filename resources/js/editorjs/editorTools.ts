import Header from "@editorjs/header";
import Delimiter from "@editorjs/delimiter";
import RawTool from "@editorjs/raw";
import CustomRawTool from "./CustomRawTool";
import Quote from "@editorjs/quote";
import Table from "@editorjs/table";
import Checklist from "@editorjs/checklist";
import Embed from "@editorjs/embed";
import Marker from "@editorjs/marker";
import Alert from "editorjs-alert";
import Iframe from "@hammaadhrasheedh/editorjs-iframe";
import EditorJsCustomList from "../editorjs/CustomEditorList";
import FAQsBlock from "./FAQsBlock";
import Underline from "@editorjs/underline";

export const editorTools = {
    header: {
        class: Header,
        inlineToolbar: ["link"]
    },
    nestedList: {
        class: EditorJsCustomList,
        inlineToolbar: true,
        config: {
            defaultStyle: "unordered",
        },
    },
    list: {
        class: EditorJsCustomList,
        inlineToolbar: true,
        config: {
            defaultStyle: "unordered",
        },
    },
    RawTool: {
        class: CustomRawTool,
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
        shortcut: "CMD+SHIFT+A",
        config: {
            alertTypes: ["primary", "secondary", "info", "success", "warning", "danger", "light", "dark"],
            defaultType: "primary",
            messagePlaceholder: "Enter something",
        },
    },
    iframe: Iframe,
    underline: Underline,
    faqsBlock: {
        class: FAQsBlock,
        inlineToolbar: true,
    },
};

export const getAllTools = (filterArr = ["list"]) => {
    const filteredTools = { ...editorTools };
    filterArr.forEach((key: keyof typeof editorTools) => {
        delete filteredTools[key];
    });
    return filteredTools;
};

export const getSelectedTools = (tools: (keyof typeof editorTools)[]) => {
    return tools.reduce((selectedTools, tool) => {
        selectedTools[tool] = editorTools[tool];
        return selectedTools;
    }, {});
};
