<script setup lang="ts">
import EditorJS, { OutputData } from "@editorjs/editorjs";
import { onMounted, ref } from "vue";
import Marker from "@editorjs/marker";
import GalleryImage from "../editorjs/GalleryImage";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import { Image } from "@/services/gallery/types.ts";
const isLoading = ref(true); // Loading state
const editorInstance = ref(null);
interface PropsInterface {
    note?: OutputData;
    placeholder?: string;
    tools?: object;
    defaultBlock?: string;
    autofocus?: boolean;
    galleryImageTool?: boolean;
    pasteWithoutFormatting?: boolean;
    readonly ?: boolean;
}
const props = withDefaults(defineProps<PropsInterface>(), {
    placeholder: "Type text or paste a link",
    tools: {},
    defaultBlock: "paragraph",
    autofocus: false,
    galleryImageTool: false,
    pasteWithoutFormatting: false,
    readonly: false,
});
const notes = ref(props.note);
const editorId = props?.note?.time
    ? props.note.time
    : Math.floor(Math.random() * 10000);
onMounted(() => {
    if (props.galleryImageTool) {
        props.tools["image"] = {
            class: GalleryImage,
            config: {
                onToggleImageModal: (data) => toggleImageModal(data),
                readOnly: false,
            },
            inlineToolbar: true,
        };
    }
    props.tools["Marker"] = {
        class: Marker,
        shortcut: "CMD+SHIFT+M",
    };
    try {
        const editor = new EditorJS({
            holder: "editorjs" + editorId,
            placeholder: props.placeholder,
            tools: props.tools,
            data: notes.value,
            defaultBlock: props.defaultBlock,
            autofocus: props.autofocus,
            readOnly: props.readonly,
            onReady: () => {
                isLoading.value = false; // Update loading state
                editorInstance.value = editor;

                // Add paste event listener
                if (props.pasteWithoutFormatting) {
                    editorInstance.value.blocks.getBlockByIndex(0).holder.addEventListener('paste', (event) => {
                        event.preventDefault();
                        const text = event.clipboardData.getData('text');
                        document.execCommand('insertText', false, text);
                    });
                }
            },
            onChange: () => {
                if (props.pasteWithoutFormatting) {
                    const blocks = editorInstance.value.blocks.getBlocksCount();
                    // if there is more than one block, delete the last block
                    if (blocks > 1) {
                        editorInstance.value.blocks.delete(blocks - 1);
                    }
                }
                autoSave();
            },
        });
    } catch (error) {
        console.error("Editor.js initialization failed:", error);
    }
});
// const editor = new EditorJS({
//   holder: `editorjs${editorId}`,
//   placeholder: props.placeholder,
//   config: {
//     minHeight: 100,
//   },
//   tools: props.tools,
//   onChange: () => {
//     autoSave();
//   },
//   data: notes.value,
//   defaultBlock: props.defaultBlock,
//   autofocus: props.autofocus,
// });
const emit = defineEmits<{
    (event: "saveNote", value: object): object;
}>();
const getTrimmedText = (text) => {
    if (typeof text !== "string") {
        return text;
    }
    // replace all &nbsp; with empty string only at start of string
    text = text.replace(/^&nbsp;/g, "");
    // text = text.replace(/&nbsp;/g, "");
    return text.trim();
};
function autoSave(): void {
    if (!editorInstance.value) return;
    editorInstance.value.save().then((savedData) => {
        savedData.blocks = savedData.blocks
            .map((block) => {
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
                return block;
            })
            .filter(function(block) {
                if (block.type === "customForm" && block.data.customFormId === "") {
                    return false;
                }
                if (block.type === "customerReview" && block.data.customerReviewIds.length === 0) {
                    return false;
                }
                if (block.type === "image" && block.data === undefined) {
                    return false;
                }
                return true;
            });
        notes.value = savedData;
        emit("saveNote", notes.value);
    });
}
let editorImage = ref(null);
const imageModal = ref(null);
const toggleImageModal = (args = null): void => {
    editorImage = args;
    imageModal.value.openDialog();
};
function selectThisImage(image: Image, socialType = null) {
    editorImage.showImage(image);
}
</script>
<template>
    <div v-if="editorId" class="editorx_body">
        <div :id="'editorjs' + editorId" class />
    </div>
    <Teleport to="body">
        <select-file ref="imageModal" @file-selected="selectThisImage" />
    </Teleport>
    <!--    <editorjs-render v-if="notes" :blocks="notes.blocks" />-->
</template>
<style scoped>
.editorjs {
    width: 60%;
    margin-left: 20%;
    border: 2px solid #F1F3F5;
    box-sizing: border-box;
}
</style>
