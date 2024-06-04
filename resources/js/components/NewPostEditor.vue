<script setup lang="ts">
import EditorJS from "@editorjs/editorjs";
import Header from "@editorjs/header";
import Delimiter from "@editorjs/delimiter";
import LinkTool from "@editorjs/link";
import RawTool from "@editorjs/raw";
import Quote from "@editorjs/quote";
import Table from "@editorjs/table";
import Checklist from "@editorjs/checklist";
import NestedList from "@editorjs/nested-list";
import Embed from "@editorjs/embed";
import { ref } from "vue";

class MyImageTool {
    static get toolbox() {
        return {
            title: "Image",
            icon: "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 20 24\" width=\"20\" height=\"20\"><path d=\"M19,2H5A3,3,0,0,0,2,5V19a3,3,0,0,0,3,3H19a2.81,2.81,0,0,0,.49-.05l.3-.07.07,0h0l.05,0,.37-.14.13-.07c.1-.06.21-.11.31-.18a3.79,3.79,0,0,0,.38-.32l.07-.09a2.69,2.69,0,0,0,.27-.32l.09-.13a2.31,2.31,0,0,0,.18-.35,1,1,0,0,0,.07-.15c.05-.12.08-.25.12-.38l0-.15A2.6,2.6,0,0,0,22,19V5A3,3,0,0,0,19,2ZM5,20a1,1,0,0,1-1-1V14.69l3.29-3.3h0a1,1,0,0,1,1.42,0L17.31,20Zm15-1a1,1,0,0,1-.07.36,1,1,0,0,1-.08.14.94.94,0,0,1-.09.12l-5.35-5.35.88-.88a1,1,0,0,1,1.42,0h0L20,16.69Zm0-5.14L18.12,12a3.08,3.08,0,0,0-4.24,0l-.88.88L10.12,10a3.08,3.08,0,0,0-4.24,0L4,11.86V5A1,1,0,0,1,5,4H19a1,1,0,0,1,1,1ZM13.5,6A1.5,1.5,0,1,0,15,7.5,1.5,1.5,0,0,0,13.5,6Z\"></path></svg>"  // image svg icon
        };
    }

    render() {
        //call openGallery when the tool is rendered and append image from selectedImage prop and return wrapper where selectedImage prop is ref from parent component
        const wrapper = document.createElement("div");
        // access selectedImage prop from parent component
        if (this.props.selectedImage) {
            const img = document.createElement("img");
            img.src = this.props.selectedImage.path;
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
        emits("toggleImageModalPost");

        setTimeout(() => {
            // Simulate selecting an image
            this.onImageSelect("https://via.placeholder.com/150");
        }, 5000);
    }

    onImageSelect(imageUrl) {
        this.selectedImage = imageUrl;
        this.data.file = { url: imageUrl };
        this._renderSelectedImage();
    }

    _renderSelectedImage() {
        const wrapper = this.api.blocks.getCurrentBlockHolder().querySelector("div");
        wrapper.innerHTML = "";  // Clear existing content

        const img = document.createElement("img");
        img.src = this.selectedImage;

        const caption = document.createElement("div");
        caption.contentEditable = true;
        caption.innerText = this.data.caption || "Enter a caption";

        wrapper.appendChild(img);
        wrapper.appendChild(caption);
    }

    save(blockContent) {
        const caption = blockContent.querySelector("div").innerText;
        return {
            file: "http://127.0.0.1:8000/storage/user-3-gallery/EYn7Orrw1TtgO7Z9I9SbQ8HHuBTapoAaJY9Sq5Fh.webp",
            caption: caption
        };
    }
}

interface PropsInterface {
    note?: object;
    placeholder?: string;
    fileUploadUrl?: string;
    selectedImage?: object;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    placeholder: "Type text or paste a link"
});
const emits = defineEmits([
    "saveNote",
    "toggleImageModalPost"
]);
document.addEventListener("toggleImageModal", (event) => {
    emits("toggleImageModalPost", {
        onSelect: event.detail.onSelect
    });
});

class GalleryImage {
    private block;
    static get toolbox() {
        return {
            title: "Image",
            icon: "<svg width=\"17\" height=\"15\" viewBox=\"0 0 336 276\" xmlns=\"http://www.w3.org/2000/svg\"><path d=\"M291 150V79c0-19-15-34-34-34H79c-19 0-34 15-34 34v42l67-44 81 72 56-29 42 30zm0 52l-43-30-56 30-81-67-66 39v23c0 19 15 34 34 34h178c17 0 31-13 34-29zM79 0h178c44 0 79 35 79 79v118c0 44-35 79-79 79H79c-44 0-79-35-79-79V79C0 35 35 0 79 0z\"/></svg>"
        };
    }

    constructor({ data, api, block }) {
        this.api = api;
        this.block = block;
        this.data = {
            url: data.url || '',
            caption: data.caption || '',
            withBorder: data.withBorder !== undefined ? data.withBorder : false,
            withBackground: data.withBackground !== undefined ? data.withBackground : false,
            stretched: data.stretched !== undefined ? data.stretched : false,
        };
        this.wrapper = document.createElement("div");
        this.settings = [
            {
                name: 'withBorder',
                icon: `<svg width="20" height="20" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M15.8 10.592v2.043h2.35v2.138H15.8v2.232h-2.25v-2.232h-2.4v-2.138h2.4v-2.28h2.25v.237h1.15-1.15zM1.9 8.455v-3.42c0-1.154.985-2.09 2.2-2.09h4.2v2.137H4.15v3.373H1.9zm0 2.137h2.25v3.325H8.3v2.138H4.1c-1.215 0-2.2-.936-2.2-2.09v-3.373zm15.05-2.137H14.7V5.082h-4.15V2.945h4.2c1.215 0 2.2.936 2.2 2.09v3.42z"/></svg>`
            },
            {
                name: 'stretched',
                icon: `<svg width="17" height="10" viewBox="0 0 17 10" xmlns="http://www.w3.org/2000/svg"><path d="M13.568 5.925H4.056l1.703 1.703a1.125 1.125 0 0 1-1.59 1.591L.962 6.014A1.069 1.069 0 0 1 .588 4.26L4.38.469a1.069 1.069 0 0 1 1.512 1.511L4.084 3.787h9.606l-1.85-1.85a1.069 1.069 0 1 1 1.512-1.51l3.792 3.791a1.069 1.069 0 0 1-.475 1.788L13.514 9.16a1.125 1.125 0 0 1-1.59-1.591l1.644-1.644z"/></svg>`
            },
            {
                name: 'withBackground',
                icon: `<svg width="20" height="20" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10.043 8.265l3.183-3.183h-2.924L4.75 10.636v2.923l4.15-4.15v2.351l-2.158 2.159H8.9v2.137H4.7c-1.215 0-2.2-.936-2.2-2.09v-8.93c0-1.154.985-2.09 2.2-2.09h10.663l.033-.033.034.034c1.178.04 2.12.96 2.12 2.089v3.23H15.3V5.359l-2.906 2.906h-2.35zM7.951 5.082H4.75v3.201l3.201-3.2zm5.099 7.078v3.04h4.15v-3.04h-4.15zm-1.1-2.137h6.35c.635 0 1.15.489 1.15 1.092v5.13c0 .603-.515 1.092-1.15 1.092h-6.35c-.635 0-1.15-.489-1.15-1.092v-5.13c0-.603.515-1.092 1.15-1.092z"/></svg>`
            }
        ];
    }

    render() {
        // emit toggleImageModalPost event to open the image modal
        emits("toggleImageModalPost", {
            socialType: "image",
            showImage: this._createImage.bind(this),
        });

        this.wrapper = document.createElement("div");
        this.wrapper.classList.add("simple-image");
        if (this.data && this.data.url){
            this._createImage(this.data.url, this.data.caption);
            return this.wrapper;
        }

        return this.wrapper;
    }

    _createImage(url, captionText = null){
        const image = document.createElement("img");
        const caption = document.createElement("input");

        image.src = url;
        caption.placeholder = "Caption...";
        caption.contentEditable = true;
        caption.value = captionText || '';

        this.wrapper.innerHTML = "";
        this.wrapper.appendChild(image);
        this.wrapper.appendChild(caption);

        this._acceptTuneView();
    }

    save(blockContent) {
        const img = blockContent.querySelector("img");
        const caption = blockContent.querySelector('input');
        return Object.assign(this.data, {
            url: img.src,
            caption: caption.innerHTML ||''
        });
    }

    renderSettings(){
        const wrapper = document.createElement('div');

        this.settings.forEach( tune => {
            let button = document.createElement('div');

            button.classList.add(this.api.styles.settingsButton);
            button.classList.toggle(this.api.styles.settingsButtonActive, this.data[tune.name]);
            button.innerHTML = tune.icon;
            wrapper.appendChild(button);

            button.addEventListener('click', () => {
                this._toggleTune(tune.name);
                button.classList.toggle(this.api.styles.settingsButtonActive);
            });
        });

        return wrapper;
    }

    _toggleTune(tune) {
        this.data[tune] = !this.data[tune];
        this._acceptTuneView();
    }


    /**
     * Add specified class corresponds with activated tunes
     * @private
     */
    _acceptTuneView() {
        this.settings.forEach( tune => {
            this.wrapper.classList.toggle(tune.name, !!this.data[tune.name]);
            if (tune.name === 'stretched') {
                this.block.stretched = !!this.data.stretched;
                // this.api.blocks.stretchBlock(this.api.blocks.getCurrentBlockIndex(), !!this.data.stretched);
            }
        });
    }
}

const notes = ref(props.note);
const editorId = props?.note?.time
    ? props.note.time
    : Math.floor(Math.random() * 10000);

const editor = new EditorJS({
    holder: "editorjs" + editorId,
    placeholder: props.placeholder,
    config: {
        minHeight: 100
    },
    tools: {
        header: {
            class: Header,
            inlineToolbar: ["link"]
        },
        list: {
            class: NestedList,
            inlineToolbar: true,
            config: {
                defaultStyle: "unordered"
            }
        },
        LinkTool: {
            class: LinkTool,
            inlineToolbar: true
        },
        RawTool: {
            class: RawTool,
            inlineToolbar: true
        },
        quote: {
            class: Quote,
            inlineToolbar: true,
            shortcut: "CMD+SHIFT+O",
            config: {
                quotePlaceholder: "Enter a quote",
                captionPlaceholder: "Quote's author"
            }
        },
        checklist: {
            class: Checklist,
            inlineToolbar: true
        },
        delimiter: {
            class: Delimiter,
            inlineToolbar: true
        },
        table: {
            class: Table,
            inlineToolbar: true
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
                        id: (groups) => groups.join("/embed/")
                    }
                }
            }
        },

        image: {
            class: GalleryImage,
            inlineToolbar: true
        }
    },
    onChange: () => {
        autoSave();
    },
    data: notes.value
});
//
// const emits = defineEmits<{
//     (event: "saveNote", value: object): object;
//     toggleImageModalPost;
// }>();


const getTrimmedText = (text) => {
    if (typeof text !== "string") {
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

.simple-image {
    padding: 20px 0;
}

.simple-image img {
    max-width: 100%;
    margin-bottom: 15px;
}

.simple-image input {
    width: 100%;
    padding: 10px;
    border: 1px solid #e4e4e4;
    border-radius: 3px;
    outline: none;
    font-size: 14px;
}

</style>
