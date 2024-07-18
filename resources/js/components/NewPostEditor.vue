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
import GalleryImage from "../editorjs/GalleryImage";
import Marker from "@editorjs/marker";
import CustomForm from "../editorjs/CustomForm";

interface PropsInterface {
    note?: object;
    placeholder?: string;
    fileUploadUrl?: string;
    selectedImage?: object;
    customForm?: boolean;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    placeholder: "Type text or paste a link",
});

const emits = defineEmits([
<<<<<<< Updated upstream
  "saveNote",
  "showCustomFormModal",
  "toggleImageModal"
=======
    "saveNote",
    "showCustomFormModal",
    "toggleImageModalPost",
>>>>>>> Stashed changes
]);

const notes = ref(props.note);
const editorId = props?.note?.time
    ? props.note.time
    : Math.floor(Math.random() * 10000);
const tools = {
<<<<<<< Updated upstream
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
    config: {
      onToggleImageModal: (data) => emits("toggleImageModal", data)
=======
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
>>>>>>> Stashed changes
    },

    image: {
        class: GalleryImage,
        config: {
            onToggleImageModalPost: (data) =>
                emits("toggleImageModalPost", data),
        },
        inlineToolbar: true,
    },
    Marker: {
        class: Marker,
        shortcut: "CMD+SHIFT+M",
    },
};

if (props.customForm) {
    tools.customForm = {
        class: CustomForm,
        config: {
            showCustomFormModal: (data) => emits("showCustomFormModal", data),
        },
    };
}

const editor = new EditorJS({
    holder: "editorjs" + editorId,
    placeholder: props.placeholder,
    config: {
        minHeight: 100,
    },
    tools: tools,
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
            if (block.data !== undefined) {
                block.data.text = getTrimmedText(block.data.text);
            }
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
