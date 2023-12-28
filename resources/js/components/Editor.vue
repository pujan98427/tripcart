<script setup lang="ts">
import EditorJS from '@editorjs/editorjs';
import Header from '@editorjs/header';
import List from '@editorjs/list';
import EditorjsRender from '@/editorjs/EditorjsRender.vue';
import { ref } from 'vue';

const props = defineProps({
    note: {
        required: false,
    },
});
const notes = ref(props.note);
const editorId = notes.value.hasOwnProperty('time')
    ? notes.value.time
    : Math.floor(Math.random() * 10000);
const editor = new EditorJS({
    holder: 'editorjs' + editorId,
    placeholder: 'Type text or paste a link',
    // autofocus:true,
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
const autoSave = () => {
    editor.save().then((savedData) => {
        notes.value = savedData;
    });
    emits('save-note', notes);
};
const emits = defineEmits(['save-note']);
</script>
<template>
    <div class="editorx_body" v-if="editorId">
        <!--editorjs id-->
        <div :id="'editorjs' + editorId" ref="editor" class />
    </div>
    <!-- <button
        style="margin-left: 30%"
        type="button"
        name="button"
        @click="save()"
    >
        Save
    </button> -->
    <div class="editorx_body">
        <pre>{{ notes }}</pre>
    </div>
    <div v-if="notes">
        <template v-for="block in notes.blocks">
            <h1
                v-if="block.type === 'header' && block.data.level === 1"
                :key="block.id"
            >
                {{ block.data.text }}
            </h1>

            <h2
                v-if="block.type === 'header' && block.data.level === 2"
                :key="block.id"
            >
                {{ block.data.text }}
            </h2>
            <h3
                v-if="block.type === 'header' && block.data.level === 3"
                :key="block.id"
            >
                {{ block.data.text }}
            </h3>

            <p v-if="block.type === 'paragraph'" :key="block.id">
                {{ block.data.text }}
            </p>
            <ol v-if="block.type === 'list'" :key="block.id">
                <li v-for="(item, index) in block.data.items" :key="index">
                    <p v-html="item"></p>
                </li>
            </ol>
        </template>
    </div>
    <editorjs-render :blocks="notes.blocks" />
</template>
<style scoped>
.editorjs {
    width: 60%;
    margin-left: 20%;
    border: 2px solid #f1f3f5;
    box-sizing: border-box;
}
</style>
