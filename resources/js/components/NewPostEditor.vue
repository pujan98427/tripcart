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

class MyImageTool extends ImageTool{
    private selectedImage: any;
    static get toolbox() {
        return {
            title: 'Image',
            icon:"<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 20 24\" width=\"20\" height=\"20\"><path d=\"M19,2H5A3,3,0,0,0,2,5V19a3,3,0,0,0,3,3H19a2.81,2.81,0,0,0,.49-.05l.3-.07.07,0h0l.05,0,.37-.14.13-.07c.1-.06.21-.11.31-.18a3.79,3.79,0,0,0,.38-.32l.07-.09a2.69,2.69,0,0,0,.27-.32l.09-.13a2.31,2.31,0,0,0,.18-.35,1,1,0,0,0,.07-.15c.05-.12.08-.25.12-.38l0-.15A2.6,2.6,0,0,0,22,19V5A3,3,0,0,0,19,2ZM5,20a1,1,0,0,1-1-1V14.69l3.29-3.3h0a1,1,0,0,1,1.42,0L17.31,20Zm15-1a1,1,0,0,1-.07.36,1,1,0,0,1-.08.14.94.94,0,0,1-.09.12l-5.35-5.35.88-.88a1,1,0,0,1,1.42,0h0L20,16.69Zm0-5.14L18.12,12a3.08,3.08,0,0,0-4.24,0l-.88.88L10.12,10a3.08,3.08,0,0,0-4.24,0L4,11.86V5A1,1,0,0,1,5,4H19a1,1,0,0,1,1,1ZM13.5,6A1.5,1.5,0,1,0,15,7.5,1.5,1.5,0,0,0,13.5,6Z\"></path></svg>" ,  // image svg icon
        };
    }

    constructor({data, api, config}) {
        super({data, api, config});
        this.data = data;
        this.api = api;
        this.config = config;
        this.selectedImage = data.file ? data.file.url : null;
    }

    render() {
        const wrapper = document.createElement('div');

        if (this.selectedImage) {
            const img = document.createElement('img');
            img.src = this.selectedImage;
            wrapper.appendChild(img);
        }

        // Directly call openGallery when the tool is rendered
        this.openGallery();

        return wrapper;
    }

    openGallery() {
        // Emit the toggleImageModal event
        // const event = new CustomEvent('toggleImageModal', {
        //     detail: {
        //         onSelect: this.onImageSelect.bind(this)
        //     }
        // });
        // document.dispatchEvent(event);
        emits('toggleImageModalPost');

        setTimeout(() => {
            // Simulate selecting an image
            this.onImageSelect('https://via.placeholder.com/150');
        }, 5000);
    }

    onImageSelect(imageUrl) {
        this.selectedImage = imageUrl;
        this.data.file = { url: imageUrl };
        this._renderSelectedImage();
    }

    _renderSelectedImage() {
        const wrapper = this.api.blocks.getCurrentBlockHolder().querySelector('div');
        wrapper.innerHTML = '';  // Clear existing content

        const img = document.createElement('img');
        img.src = this.selectedImage;

        const caption = document.createElement('div');
        caption.contentEditable = true;
        caption.innerText = this.data.caption || 'Enter a caption';

        wrapper.appendChild(img);
        wrapper.appendChild(caption);
    }
}

document.addEventListener('toggleImageModal', (event) => {
    emits('toggleImageModalPost', {
        onSelect: event.detail.onSelect,
    });
});


interface PropsInterface {
    note?: object;
    placeholder?: string;
    fileUploadUrl?:string;
    selectedImage?:object;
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
        },
    },
    onChange: () => {
        autoSave();
    },
    data: notes.value,
});
//
// const emits = defineEmits<{
//     (event: "saveNote", value: object): object;
//     toggleImageModalPost;
// }>();

const emits = defineEmits([
    "saveNote",
    "toggleImageModalPost"
]);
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
        emits("saveNote", notes.value);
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
