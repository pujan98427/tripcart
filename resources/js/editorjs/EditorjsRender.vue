<script setup lang="ts">
import list from './renderers/list.vue';
import paragraph from './renderers/parapgraph.vue';
import heading from './renderers/heading.vue';
import raw from './renderers/raw.vue';

interface BlockDataInterface {
    style?: 'ordered' | 'unordered';
    items?: string[];
    level?: number;
    text?: string;
    html?: string;
}

interface DataInterface {
    id: string;
    type: string;
    data: BlockDataInterface;
}

interface PropsInterface {
    blocks: Array<DataInterface>;
}

const props = defineProps<PropsInterface>();
</script>

<template>
    <template v-for="block in props.blocks">
        <heading
            v-if="block.type === 'header'"
            :level="block.data.level"
            :text="block.data.text"
        />
        <paragraph v-if="block.type === 'paragraph'" :text="block.data.text" />
        <list
            v-if="block.type === 'list'"
            :style="block.data.style"
            :items="block.data.items"
        />
        <raw
            v-if="block.type === 'raw' || block.type === 'RawTool'"
            :html="block.data.html"
        />
    </template>
</template>
