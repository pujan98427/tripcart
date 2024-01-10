<script setup lang="ts">
import EditorJS from '@editorjs/editorjs';
import Header from '@editorjs/header';
import List from '@editorjs/list';
import EditorjsRender from '@/editorjs/EditorjsRender.vue';
import { ref } from 'vue';

interface PropsInterface {
    note?: object;
    placeholder: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    placeholder: 'Type text or paste a link',
});

const notes = ref(props.note);
const editorId = props?.note?.time
    ? props.note.time
    : Math.floor(Math.random() * 10000);

const editor = new EditorJS({
    holder: 'editorjs' + editorId,
    placeholder: props.placeholder,
    config: {
        minHeight: 100,
    },
    tools: {
        header: {
            class: Header,
            inlineToolbar: ['link'],
        },
        list: {
            class: List,
            inlineToolbar: true,
        },
    },
    onChange: () => {
        autoSave();
    },
    data: notes.value,
});

const emit = defineEmits<{
    (event: 'saveNote', value: object): object;
}>();

function autoSave(): void {
    editor.save().then((savedData) => {
        notes.value = savedData;
        emit('saveNote', notes.value);
    });
}
</script>

<template>
    <div v-if="editorId" class="editorx_body">
        <!--editorjs id-->
        <div :id="'editorjs' + editorId" class />
    </div>
    <!-- <div class="editorx_body">
        <pre>{{ notes }}</pre>
    </div> -->
    <editorjs-render v-if="notes" :blocks="notes.blocks" />
</template>
<style scoped>
.editorjs {
    width: 60%;
    margin-left: 20%;
    border: 2px solid #f1f3f5;
    box-sizing: border-box;
}
</style>
