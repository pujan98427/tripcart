<script setup lang="ts">
import EditorJS, { OutputData } from "@editorjs/editorjs";
import Header from "@editorjs/header";
import List from "@editorjs/list";
import { onMounted, ref } from "vue";
import GalleryImage from "../editorjs/GalleryImage";
import Marker from "@editorjs/marker";

interface PropsInterface {
    note?: OutputData;
    placeholder?: string;
    tools?: object;
    defaultBlock?: string;
    autofocus?: boolean;
    galleryImageTool?: boolean;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    placeholder: "Type text or paste a link",
    tools: {
        header: {
            class: Header,
            inlineToolbar: ["link"],
        },
        list: {
            class: List,
            inlineToolbar: true,
        },
        Marker: {
            class: Marker,
            shortcut: "CMD+SHIFT+M",
        },
        defaultBlock: "paragraph",
        autofocus: false,
        galleryImageTool: false,
    },
});

onMounted(() => {
    if (props.galleryImageTool) {
        props.tools["image"] = {
            class: GalleryImage,
            config: {
                onToggleImageModal: (data) => emit("toggleImageModal", data),
            },
            inlineToolbar: true,
        };
    }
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
    tools: props.tools,
    onChange: () => {
        autoSave();
    },
    data: notes.value,
    defaultBlock: props.defaultBlock,
    autofocus: props.autofocus,
});

const emit = defineEmits<{
    (event: "saveNote", value: object): object;
    (event: "toggleImageModal", data: object);
}>();

const getTrimmedText = (text) => {
    if (typeof text !== "string") {
        return text;
    }
    // text = text.replace(/&nbsp;/g, "");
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
            }
            if (block.data !== undefined) {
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
