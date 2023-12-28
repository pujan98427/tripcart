<script setup>
import Editor from '@/components/Editor.vue';
import Header from '@/components/Header.vue';
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import { ref } from 'vue';
const text = ref({
    time: 1550476186479,
    blocks: [
        {
            id: 'oUq2g_tl8y',
            type: 'header',
            data: {
                text: 'Editor.js',
                level: 2,
            },
        },
        {
            id: 'zbGZFPM-iI',
            type: 'paragraph',
            data: {
                text: 'Hey. Meet the new Editor. On this page you can see it in action — try to edit this text. Source code of the page contains the example of connection and configuration.',
            },
        },
        {
            id: 'qYIGsjS5rt',
            type: 'header',
            data: {
                text: 'Key features',
                level: 3,
            },
        },
        {
            id: 'XV87kJS_H1',
            type: 'list',
            data: {
                style: 'unordered',
                items: [
                    'It is a block-styled editor',
                    'It returns clean data output in JSON',
                    'Designed to be extendable and pluggable with a simple API',
                ],
            },
        },
        {
            id: 'AOulAjL8XM',
            type: 'header',
            data: {
                text: 'What does it mean «block-styled editor»',
                level: 3,
            },
        },
        {
            id: 'cyZjplMOZ0',
            type: 'paragraph',
            data: {
                text: 'Workspace in classic editors is made of a single contenteditable element, used to create different HTML markups. Editor.js <mark class="cdx-marker">workspace consists of separate Blocks: paragraphs, headings, images, lists, quotes, etc</mark>. Each of them is an independent contenteditable element (or more complex structure) provided by Plugin and united by Editor\'s Core.',
            },
        },
    ],
    version: '2.8.1',
});
const saveNote = (note) => {
    text.value = note;
};
</script>

<template>
    <Layout>
        <main class="flex h-full relative">
            <AsideMenu />
            <div class="flex-1 h-full">
                <Header class="border-l border-[#f4f4f4] justify-end" />
                <section class="pl-8  relative p-8 overflow-hidden">
                    <div class="max-w-[1200px] ml-auto mr-auto">
                        <div
                            class="text-left shadow-3 bg-white p-8 rounded-2xl"
                        >
                            <h1 class="text-48">Dashboard</h1>
                            <h1 class="text-6xl">Dashboard</h1>
                            <h2 class="text-5xl">Dashboard</h2>
                            <h3 class="text-4xl">Dashboard</h3>
                            <h4 class="text-3xl">Dashboard</h4>
                            <h5 class="text-2xl">Dashboard</h5>
                            <h6 class="text-xl">Dashboard</h6>
                            <Editor :note="text" @save-note="saveNote" />
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </Layout>
</template>
