<script setup lang="ts">
import EditorJS from "@editorjs/editorjs";
import Header from "@editorjs/header";
import List from "@editorjs/list";
import LinkTool from '@editorjs/link';
import RawTool from '@editorjs/raw';
import SimpleImage from "@editorjs/simple-image";
import Embed from '@editorjs/embed';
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
        list: {
            class: List,
            inlineToolbar: true,
        },
        LinkTool: {
            class: LinkTool,
            inlineToolbar: true,
        },
        RawTool: {
            class: RawTool,
            inlineToolbar: true,
        },
        SimpleImage: {
            class: SimpleImage,
            inlineToolbar: true,
        },
        Embed: {
            class: Embed,
            inlineToolbar: true,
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
    text = text.replace(/&nbsp;/g, '');
    return text.trim();
}

function autoSave(): void {
    editor.save().then((savedData) => {
        savedData.blocks.forEach((block) => {
            if(typeof block.data === 'string'){
                block.data = JSON.parse(block.data);
            }
                if(block.type === "list"){
                    block.data.items.forEach((item, index) => {
                        block.data.items[index] =  getTrimmedText(item);
                    })
                } else{
                   block.data.text = getTrimmedText(block.data.text);
                }

        })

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
