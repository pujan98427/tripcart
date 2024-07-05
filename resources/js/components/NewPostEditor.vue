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
import CustomForm from "../editorjs/CustomForm";

interface PropsInterface {
  note?: object;
  placeholder?: string;
  fileUploadUrl?: string;
  selectedImage?: object;
}

// class CustomForm{
//   static get toolbox() {
//     return {
//       title: "Contact Form",
//       icon: "<svg width=\"17\" height=\"15\" viewBox=\"0 0 336 276\" xmlns=\"http://www.w3.org/2000/svg\"><path d=\"M291 150V79c0-19-15-34-34-34H79c-19 0-34 15-34 34v42l67-44 81 72 56-29 42 30zm0 52l-43-30-56 30-81-67-66 39v23c0 19 15 34 34 34h178c17 0 31-13 34-29zM79 0h178c44 0 79 35 79 79v118c0 44-35 79-79 79H79c-44 0-79-35-79-79V79C0 35 35 0 79 0z\"/></svg>"
//     };
//   }
//
//   constructor({data, api}) {
//     this.data = data;
//     this.api = api;
//     this.wrapper = document.createElement("div");
//   }
//
//   render() {
//     this.wrapper = document.createElement('div');
//     this.wrapper.classList.add('contact-form');
//     this.wrapper.innerHTML = `
//       <form>
//         <input type="text" name="name" placeholder="Name" />
//         <input type="email" name="email" placeholder="Email" />
//         <textarea name="message" placeholder="Message"></textarea>
//       </form>
//     `;
//
//     return this.wrapper;
//   }
//
//   save(blockContent) {
//     return {
//       name: blockContent.querySelector('input[name="name"]').value,
//       email: blockContent.querySelector('input[name="email"]').value,
//       message: blockContent.querySelector('textarea[name="message"]').value
//     };
//   }
// }

const props = withDefaults(defineProps<PropsInterface>(), {
  placeholder: "Type text or paste a link"
});
const emits = defineEmits([
  "saveNote",
  "showCustomFormModal",
  "toggleImageModalPost"
]);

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
      config: {
        onToggleImageModalPost: (data) => emits("toggleImageModalPost", data)
      },
      inlineToolbar: true
    },
    customForm: {
      class: CustomForm,
      config: {
        showCustomFormModal: (data) => emits("showCustomFormModal", data)
      }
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
