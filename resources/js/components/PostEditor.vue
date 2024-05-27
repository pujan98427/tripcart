<script setup lang="ts">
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
import { ref } from "vue";
import axios from "axios";

class MyImageTool extends ImageTool{
    removed(){
        const imageUrl = this._data.file.url;
        axios.post(props.fileUploadUrl+"/api/v1/delete-file", {imageUrl : imageUrl}).then((response) => {

        })
        console.log("Block data before delete", data);
    };
    // render() {
    //     this.wrapper = document.createElement('div');
    //
    //     // if (this.data && this.data.url) {
    //     const image = document.createElement('img');
    //     image.src = "http://127.0.0.1:8000/storage/user-4-gallery/phXUAjXBi6hvKWV086kOehtqoyquTCXnEOqE2UmY.webp";
    //     image.classList.add('image-tool__image');
    //     this.wrapper.appendChild(image);
    //     // } else {
    //     //     this.wrapper.innerHTML = 'Image data is not provided!';
    //     // }
    //
    //     return this.wrapper;
    // }
}

// class CustomImageTool extends ImageTool {
//     static get toolbox() {
//         return {
//             title: 'Image',
//             icon: '<svg width="14" height="14"><path d="M12.8 2.8L11.2 1.2C10.5 0.5 9.4 0.5 8.7 1.2L2 7.9V10H4.1L10.8 3.3C11.5 2.6 11.5 1.5 10.8 0.8L9.2 2.4L8.6 1.8L10.2 0.2C10.8 -0.4 11.9 -0.4 12.6 0.2L14.2 1.8C14.8 2.5 14.8 3.6 14.2 4.2L12.6 5.8L12 5.2L13.6 3.6L12.8 2.8ZM5 7L3 9V11H5L7 9L5 7Z" /></svg>'
//         };
//     }
//
//     constructor({ data, config, api, readOnly }) {
//         super({ data, config, api, readOnly });
//         this.config = config || {};
//     }
//
//     render() {
//         this.data = {
//             file: {
//                 url: this.config.defaultImageUrl
//             },
//             caption: '',
//             withBorder: true,
//             stretched: true,
//             withBackground: true
//         };
//
//         return super.render();
//     }
// }

interface PropsInterface {
    note?: object;
    placeholder?: string;
    fileUploadUrl?:string;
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
        delimiter: {
            class: Delimiter,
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
            class: MyImageTool,
            config: {
                endpoints: {
                    byFile: props.fileUploadUrl+"/api/v1/upload-file", // Your backend file uploader endpoint
                    byUrl: props.fileUploadUrl+"/api/v1/fetchUrl", // Your endpoint that provides uploading by Url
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
    if (typeof text !== 'string') {
        return text;
    }
    //text = text.replace(/&nbsp;/g, "");
    return text.trim();
};
function processNestedItems(obj) {
    for (let key in obj) {
        if (Array.isArray(obj[key])) {
            obj[key] = obj[key].map((item) => {
                if (typeof item === "object" && item !== null) {
                    return processNestedItems(item);
                } else {
                    return getTrimmedText(item);
                }
            });
        } else if (typeof obj[key] === "object" && obj[key] !== null) {
            processNestedItems(obj[key]);
        }
    }
    return obj;
}
function autoSave(): void {
    editor.save().then((savedData) => {
        savedData.blocks.forEach((block) => {
            if (typeof block.data === "string") {
                block.data = JSON.parse(block.data);
            }
            if (block.type === "list") {
                block.data = processNestedItems(block.data);
            }

            block.data.text = getTrimmedText(block.data.text);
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
