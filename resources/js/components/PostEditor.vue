<script setup lang="ts">
import EditorJS from "@editorjs/editorjs";
import Header from "@editorjs/header";
import List from "@editorjs/list";
import LinkTool from "@editorjs/link";
import RawTool from "@editorjs/raw";
import Quote from "@editorjs/quote";
import Table from "@editorjs/table";
import Checklist from "@editorjs/checklist";
import ImageTool from "@editorjs/image";
import NestedList from "@editorjs/nested-list";
import Embed from "@editorjs/embed";
import { ref } from "vue";

interface PropsInterface {
    note?: object;
    placeholder?: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    placeholder: "Type text or paste a link",
});

const notes = ref(props.note);
const editorId = props?.note?.time
    ? props.note.time
    : Math.floor(Math.random() * 10000);

const editor = new EditorJS({
    holder: "editorjs" + editorId,
    placeholder: props.placeholder,
    config: {
        minHeight: 100,
    },
    tools: {
        header: {
            class: Header,
            inlineToolbar: ["link"],
        },
        // list: {
        //     class: List,
        //     inlineToolbar: true,
        // },
        list: {
            class: NestedList,
            inlineToolbar: true,
            config: {
                defaultStyle: "unordered",
            },
        },
        LinkTool: {
            class: LinkTool,
            inlineToolbar: true,
        },
        RawTool: {
            class: RawTool,
            inlineToolbar: true,
        },
        quote: {
            class: Quote,
            inlineToolbar: true,
            shortcut: "CMD+SHIFT+O",
            config: {
                quotePlaceholder: "Enter a quote",
                captionPlaceholder: "Quote's author",
            },
        },
        checklist: {
            class: Checklist,
            inlineToolbar: true,
        },
        table: {
            class: Table,
            inlineToolbar: true,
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
                        id: (groups) => groups.join("/embed/"),
                    },
                },
            },
        },

        image: {
            class: ImageTool,
            config: {
                endpoints: {
                    byFile: "http://localhost:8008/uploadFile", // Your backend file uploader endpoint
                    byUrl: "http://localhost:8008/fetchUrl", // Your endpoint that provides uploading by Url
                },
            },
        },
    },
    onChange: () => {
        autoSave();
    },
    data: notes.value,
});

const emit = defineEmits<{
    (event: "saveNote", value: object): object;
}>();

const getTrimmedText = (text) => {
    text = text.replace(/&nbsp;/g, "");
    return text.trim();
};

function autoSave(): void {
    editor.save().then((savedData) => {
        savedData.blocks.forEach((block) => {
            if (typeof block.data === "string") {
                block.data = JSON.parse(block.data);
            }
            if (block.type === "list") {
                block.data.items.forEach((item, index) => {
                    block.data.items[index] = getTrimmedText(item);
                });
            } else {
                block.data.text = getTrimmedText(block.data.text);
            }
        });

        notes.value = savedData;
        emit("saveNote", notes.value);
    });
}
</script>

<template>
    <div v-if="editorId" class="editorx_body">
        <div :id="'editorjs' + editorId" class />
    </div>
    <!--    <editorjs-render v-if="notes" :blocks="notes.blocks" />-->
</template>
<style scoped>
.editorjs {
    width: 60%;
    margin-left: 20%;
    border: 2px solid #f1f3f5;
    box-sizing: border-box;
}
</style>
