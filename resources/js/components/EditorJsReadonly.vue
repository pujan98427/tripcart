<template>
    <div class="editorjs-content" ref="editorjsContainer"></div>
</template>

<script>
import EditorJS from "@editorjs/editorjs";
import Header from "@editorjs/header";
import Delimiter from "@editorjs/delimiter";
import LinkTool from "@editorjs/link";
import RawTool from "@editorjs/raw";
import Quote from "@editorjs/quote";
import Table from "@editorjs/table";
import Checklist from "@editorjs/checklist";
import ImageTool from "@editorjs/image";
import NestedList from "@editorjs/nested-list";
import Embed from "@editorjs/embed";

export default {
    props: {
        editorData: {
            type: Object,
            required: true
        }
    },
    mounted() {
        const tools = {
            header: Header,
            delimiter: Delimiter,
            link: LinkTool,
            raw: RawTool,
            quote: Quote,
            table: Table,
            checklist: Checklist,
            image: ImageTool,
            nestedList: NestedList,
            embed: Embed
        };

        const editor = new EditorJS({
            holder: this.$refs.editorjsContainer,
            data: this.editorData,
            readOnly: true,
            tools: tools
        });
    }
};
</script>
