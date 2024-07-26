<script setup lang="ts">
import EditorJS, { OutputData } from "@editorjs/editorjs";
import { onMounted, ref } from "vue";
import Marker from "@editorjs/marker";
import GalleryImage from "../editorjs/GalleryImage";
import CustomForm from "../editorjs/CustomForm";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import { Image } from "@/services/gallery/types.ts";

interface PropsInterface {
  note?: OutputData;
  placeholder?: string;
  tools?: object;
  defaultBlock?: string;
  autofocus?: boolean;
  galleryImageTool?: boolean;
  customForm?: boolean;
}

const props = withDefaults(defineProps<PropsInterface>(), {
  placeholder: "Type text or paste a link",
  tools: {},
  defaultBlock: 'paragraph',
  autofocus: false,
  galleryImageTool: false,
  customForm: false
});

onMounted(() => {
  if (props.galleryImageTool) {
    props.tools["image"] = {
      class: GalleryImage,
      config: {
        onToggleImageModal: (data) => toggleImageModal(data),
      },
      inlineToolbar: true
    };
  }
  if(props.customForm) {
    props.tools["customForm"] = {
      class: CustomForm,
      config: {
        showCustomFormModal: (data) => emits("showCustomFormModal", data)
      }
    }
  }
  props.tools["Marker"] = {
    class: Marker,
    shortcut: "CMD+SHIFT+M"
  };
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
  tools: props.tools,
  onChange: () => {
    autoSave();
  },
  data: notes.value,
  defaultBlock: props.defaultBlock,
  autofocus: props.autofocus,
});

const emit = defineEmits<{
  (event: "saveNote", value: object): object;
  (event: "toggleImageModal", data: object);
}>();

const getTrimmedText = (text) => {
  if (typeof text !== 'string') {
    return text;
  }
  // replace all &nbsp; with empty string only at start of string
  text = text.replace(/^&nbsp;/g, "");
  // text = text.replace(/&nbsp;/g, "");
  return text.trim();
};

function autoSave(): void {
  editor.save().then((savedData) => {
    savedData.blocks.forEach((block) => {
      if(typeof block.data === 'string'){
        block.data = JSON.parse(block.data);
      }
      if(block.type === "list"){
        block.data.items.forEach((item, index) => {
          block.data.items[index] =  getTrimmedText(item);
        })
      }
      if (block.data !== undefined) {
        block.data.text = getTrimmedText(block.data.text);
      }

    })

    notes.value = savedData;
    emit("saveNote", notes.value);
  });
}

let editorImage = ref(null);
const imageModal = ref(null);

const toggleImageModal = (args = null): void => {
  editorImage = args;
  imageModal.value.openDialog();
};

function selectThisImage(image: Image, socialType = null) {
  editorImage.showImage(image.path, image.caption);
}
</script>

<template>
  <div v-if="editorId" class="editorx_body">
    <div :id="'editorjs' + editorId" class />
  </div>
  <Teleport to="body">
    <select-file ref="imageModal" @file-selected="selectThisImage" />
  </Teleport>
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