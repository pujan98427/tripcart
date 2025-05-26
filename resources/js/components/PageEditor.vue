<script setup lang="ts">
import EditorJS from "@editorjs/editorjs";
import Header from "@editorjs/header";
import Delimiter from "@editorjs/delimiter";
import RawTool from "@editorjs/raw";
import Quote from "@editorjs/quote";
import Table from "@editorjs/table";
import Checklist from "@editorjs/checklist";
import Embed from "@editorjs/embed";
import { onMounted, ref } from "vue";
import Marker from "@editorjs/marker";
import { Image } from "@/services/gallery/types.ts";
import GalleryImage from "../editorjs/GalleryImage";
import CustomForm from "../editorjs/CustomForm";
import CustomerReview from "../editorjs/CustomerReview";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import Modal from "@/components/Modal.vue";
import Api from "@/services/Api.ts";
import { AxiosError, AxiosResponse } from "axios";
import RadioToggle from "@/components/RadioToggle.vue";
import CheckBox from "@/components/CheckBox.vue";
import Button from "@/components/Button.vue";
import Alert from "editorjs-alert";
import Iframe from "@hammaadhrasheedh/editorjs-iframe";
import EditorJsCustomList from "../editorjs/CustomEditorList";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";

interface PropsInterface {
    note?: object;
    placeholder?: string;
    customForm?: boolean;
    customerReview?: boolean;
    reusableBlock?:Boolean;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    placeholder: "Type text or paste a link",
});

const emits = defineEmits(["saveNote"]);

const notes = ref(props.note);
const customFormModal = ref(false);
const showReusableBlockModal = ref(false);
const customerReviewModal = ref(false);
const customForms = ref([]);
const reusableBlocks = ref([]);
const customerReviews = ref([]);
const selectedCustomForm = ref(null);
const selectedCustomerReview = ref<string[]>([]);
const selectedReusableBlock = ref(null);
const addCustomForm = ref(null);
const _addReusableBlock = ref(null);
const _addCustomerReview = ref(null);
const editorId = props?.note?.time
    ? props.note.time
    : Math.floor(Math.random() * 10000);
const tools = {
    header: {
        class: Header,
        inlineToolbar: ["link"],
    },
    list: {
        class: EditorJsCustomList,
        inlineToolbar: true,
        config: {
            defaultStyle: "unordered",
        },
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
                facebook: true,
                instagram: {
                    regex: /^https:\/\/(?:www\.)?instagram\.com\/(?:reels|reel|p)\/(.*)/,
                    embedUrl:
                        "https://www.instagram.com/p/<%= remote_id %>/embed",
                    html: '<iframe width="400" height="505" style="margin: 0 auto;" frameborder="0" scrolling="no" allowtransparency="true"></iframe>',
                    height: 505,
                    width: 400,
                    id: (groups) => {
                        if (groups.length > 0) {
                            const item = groups[0].split("/");
                            return item[0];
                        }
                    },
                },
            },
        },
    },

    image: {
        class: GalleryImage,
        config: {
            onToggleImageModal: (data) => toggleImageModal(data),
            readOnly: false
        },
        inlineToolbar: true,
    },
    Marker: {
        class: Marker,
    },
    alert: {
        class: Alert,
        inlineToolbar: true,
        shortcut: "CMD+SHIFT+A",
        config: {
            alertTypes: [
                "primary",
                "secondary",
                "info",
                "success",
                "warning",
                "danger",
                "light",
                "dark",
            ],
            defaultType: "primary",
            messagePlaceholder: "Enter something",
        },
    },
    iframe: Iframe,
};

if (props.customForm) {
    tools.customForm = {
        class: CustomForm,
        config: {
            showCustomFormModal: (data) => addForm(data),
        },
    };
}



if (props.customerReview) {
    tools.customerReview = {
        class: CustomerReview,
        config: {
            showCustomerReviewModal: (data) => addCustomerReview(data),
        },
    };
}

class ReusableBlock {
    static get toolbox() {
        return {
            title: "Reusable Block",
            icon:"<svg width=\"20\" height=\"20\" viewBox=\"0 0 20 20\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">\n" +
                "<path d=\"M1.91667 5.66667H12.3333M12.3333 5.66667V16.0833M12.3333 5.66667L16.0833 1.91667M16.5 11.781V2.16667C16.5 1.93331 16.5 1.81663 16.4546 1.7275C16.4146 1.6491 16.3509 1.58536 16.2725 1.54541C16.1834 1.5 16.0667 1.5 15.8333 1.5H6.21895C6.01513 1.5 5.91321 1.5 5.81731 1.52303C5.73228 1.54344 5.65099 1.57711 5.57643 1.6228C5.49233 1.67433 5.42027 1.7464 5.27614 1.89052L1.89052 5.27614C1.7464 5.42027 1.67433 5.49233 1.6228 5.57643C1.57711 5.65099 1.54344 5.73228 1.52303 5.81731C1.5 5.91321 1.5 6.01513 1.5 6.21895V15.8333C1.5 16.0667 1.5 16.1834 1.54541 16.2725C1.58536 16.3509 1.6491 16.4146 1.7275 16.4546C1.81663 16.5 1.93331 16.5 2.16667 16.5H11.781C11.9849 16.5 12.0868 16.5 12.1827 16.477C12.2677 16.4566 12.349 16.4229 12.4236 16.3772C12.5077 16.3257 12.5797 16.2536 12.7239 16.1095L16.1095 12.7239C16.2536 12.5797 16.3257 12.5077 16.3772 12.4236C16.4229 12.349 16.4566 12.2677 16.477 12.1827C16.5 12.0868 16.5 11.9849 16.5 11.781Z\" stroke=\"#111322\" stroke-width=\"1.39\" stroke-linecap=\"round\" stroke-linejoin=\"round\"/>\n" +
                "</svg>"
        };
    }

    constructor({ data, api, block, config }) {
        this.api = api;
        this.config = config || {};
        this.holderId = `reusable-editor-${Math.random().toString(36).substring(2, 9)}`;
        this.block = block;
        this.readOnly = config.readOnly;
        this.addReusableBlock = config.showReusableBlock;
        this.data = data || { content: null, synced: false };
        this.isSynced = data?.isSynced || false;
        this.syncKey = data?.syncKey || null;

        this.wrapper = document.createElement("div");
    }

    render() {
        this.wrapper.classList.add("reusable-block-wrapper");
        this.wrapper.id = "reusable-block-wrapper";

        // Holder for nested editor

        if (this.data && this.data.id) {
            this._addReusableBlock(this.data);
        } else {
            if (typeof this.addReusableBlock === "function") {
                this.addReusableBlock({
                    addReusableBlock: this._addReusableBlock.bind(this)
                });
            }
        }
        return this.wrapper;
    }

    /**
     * Notify core that read-only mode is supported
     *
     * @returns {boolean}
     */
    static get isReadOnlySupported() {
        return true;
    }

    _addReusableBlock(reUsableblock) {
        this.data.id = reUsableblock.id;
        this.data.content = reUsableblock.content;
        this.isSynced = reUsableblock.sync_content;
        this.wrapper.classList.add(reUsableblock.sync_content ? "synced" : "unsynced");

        const blockCount = this.api.blocks.getBlocksCount();

        let blockIndex = -1;
        for (let i = 0; i < blockCount; i++) {
            const block = this.api.blocks.getBlockByIndex(i);
            if (!block || !block.holder) continue;

            // Check if this block's DOM element contains your tool's wrapper
            if (block.holder.contains(this.wrapper)) {
                blockIndex = i;
                break;
            }
        }

        const currentIndex  = blockIndex;
        const blocks = JSON.parse(reUsableblock.content).blocks;

        if (!reUsableblock.sync_content){
            blocks.forEach((block, i) => {
                this.api.blocks.insert(
                    block.type,
                    block.data,
                    null,
                    currentIndex + i + 1, // +1 to insert *after* current block
                    true
                );
            });
            this.api.blocks.delete(blockIndex);
        }else {
            const nestedHolder = document.createElement("div");
            nestedHolder.id = `nested-editor-${Date.now()}`;
            this.wrapper.appendChild(nestedHolder);

            // Init nested Editor.js
            new EditorJS({
                holder: nestedHolder.id,
                data: JSON.parse(reUsableblock.content) || { blocks: [] },
                tools: tools,
                readOnly:reUsableblock.sync_content,
            });
        }



    }

    async save(blockContent) {
        return {
            id: this.data.id,
            content: this.data.content,
            sync_content: this.isSynced,
        };
    }
}

if (props.reusableBlock) {
    tools.reusableBlock = {
        class: ReusableBlock,
        config: {
            showReusableBlock: (data) => addReusableBlock(data),
        },
    };
}

const selectReusableBlock = async (block) => {
    if (!block) {
        showReusableBlockModal.value = false;
        return;
    }
    selectedReusableBlock.value = block;
    showReusableBlockModal.value = false;

    _addReusableBlock.value.addReusableBlock(block);
};

const editor = new EditorJS({
    holder: "editorjs" + editorId,
    placeholder: props.placeholder,
    minHeight: 100,
    tools: tools,
    onChange: () => {
        autoSave();
    },
    data: notes.value,
});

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
        savedData.blocks = savedData.blocks
            .map((block) => {
                if (typeof block.data === "string") {
                    block.data = JSON.parse(block.data);
                }
                if (block.type === "list") {
                    block.data = processNestedItems(block.data);
                }
                if (block.data !== undefined) {
                    block.data.text = getTrimmedText(block.data.text);
                }
                return block;
            })
            .filter(function (block) {
                if (
                    block.type === "customForm" &&
                    block.data.customFormId === ""
                ) {
                    return false;
                }
                if (
                    block.type === "reusableBlock" &&
                    block.data.id === ""
                ) {
                    return false;
                }
                if (
                    block.type === "customerReview" &&
                    (!block.data.customerReviewIds ||
                        block.data.customerReviewIds.length === 0)
                ) {
                    return false;
                }
                if (block.type === "image" && block.data === undefined) {
                    return false;
                }
                return true;
            });
        notes.value = savedData;
        emits("saveNote", notes.value);
    });
}

let editorImage = ref(null);
const imageModal = ref(null);
const toggleImageModal = (args = null): void => {
    editorImage = args;
    imageModal.value.openDialog();
};

function selectThisImage(image: Image, socialType = null) {
    editorImage.showImage(image);
}

const addForm = (args = null) => {
    customFormModal.value = true;
    addCustomForm.value = args;
};

const addReusableBlock = (args = null) => {
    showReusableBlockModal.value = true;
    selectedReusableBlock.value = null;
    _addReusableBlock.value = args;
};

const addCustomerReview = (args = null) => {
    customerReviewModal.value = true;
    _addCustomerReview.value = args;
    selectedCustomerReview.value = args?.selectedCustomerReview ?? [];
};

function closeModal() {
    customFormModal.value = false;
    customerReviewModal.value = false;
    showReusableBlockModal.value = false;
}

const selectCustomForm = async (form) => {
    if (!form) {
        customFormModal.value = false;
        return;
    }
    selectedCustomForm.value = form;
    customFormModal.value = false;
    let customFormHtml = [],
        customFormId = null;
    await Api()
        .post("blog-page/get-custom-form", { slug: form })
        .then((response: AxiosResponse) => {
            customFormHtml = response.data.data.customFormHtml;
            customFormId = response.data.data.customFormId;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
    addCustomForm.value.addCustomForm(customFormHtml, customFormId);
};

const selectCustomerReview = async () => {
    if (
        !selectedCustomerReview.value ||
        selectedCustomerReview.value.length === 0
    ) {
        customerReviewModal.value = false;
        return;
    }
    customerReviewModal.value = false;
    let customerReviewHtml = [];
    await Api()
        .post("blog-page/get-customer-review", {
            slugs: selectedCustomerReview.value,
        })
        .then((response: AxiosResponse) => {
            customerReviewHtml = response.data.data.customerReviewHtml;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
    _addCustomerReview.value.saveCustomerReview(
        customerReviewHtml,
        selectedCustomerReview.value,
    );
};

const customerReviewToggle = (slug: string) => {
    if (selectedCustomerReview.value.includes(slug)) {
        selectedCustomerReview.value = selectedCustomerReview.value.filter(
            (review) => review !== slug,
        );
    } else {
        selectedCustomerReview.value.push(slug);
    }
};
onMounted(() => {
    if (props.customForm) {
        Api()
            .get("custom-forms")
            .then((response: AxiosResponse) => {
                customForms.value = response.data.data;
            })
            .catch((error: AxiosError) => {
                // @ts-expect-error
                toast.error(error.response.data.message);
            });
    }

    if (props.reusableBlock) {
        Api()
            .get("reusable-blocks/tools")
            .then((response: AxiosResponse) => {
                reusableBlocks.value = response.data.data;
            })
            .catch((error: AxiosError) => {
                // @ts-expect-error
                toast.error(error.response.data.message);
            });
    }

    if (props.customerReview) {
        Api()
            .get("reviews/customer-reviews")
            .then((response: AxiosResponse) => {
                customerReviews.value = response.data.reviews;
                selectedCustomerReview.value =
                    response.data?.selectedReviews ?? [];
            })
            .catch((error: AxiosError) => {
                // @ts-expect-error
                toast.error(error.response.data.message);
            });
    }
});
</script>

<template>
    <div v-if="editorId" class="editorx_body">
        <div :id="'editorjs' + editorId" class />
    </div>
    <Teleport to="body">
        <select-file ref="imageModal" @file-selected="selectThisImage" />
        <Modal
            v-if="customFormModal"
            :maxHeight="'min-h-[300px]'"
            title="Select form"
            @addForm="addForm"
            @close-modal="closeModal"
        >
            <div class="border-b border-base-30 my-6"></div>
            <div class="">
                <div class="space-y-6 pb-20">
                    <div
                        class="flex items-center gap-2"
                        v-for="(customForm, index) in customForms"
                    >
                        <RadioToggle
                            name="customForm"
                            :label="customForm.title"
                            :value="customForm.slug"
                            @click="selectedCustomForm = customForm.slug"
                        ></RadioToggle>
                    </div>
                </div>

                <div
                    class="absolute bg-white text-right p-4 left-0 bottom-3 right-0"
                >
                    <Button
                        type="button"
                        class=""
                        @click="selectCustomForm(selectedCustomForm)"
                    >Select
                    </Button>
                </div>
            </div>
        </Modal>
<!--       Reusable block modal-->
        <Modal
            v-if="showReusableBlockModal"
            title="Select Reusable Block"
            :maxWidth="'max-w-[550px]'"
            :overflowTrue="'true'"
            @close-modal="closeModal"
        >
            <div class="border-b border-base-30 my-6"></div>
            <div class="">
                <v-select
                    v-model="selectedReusableBlock"
                    :options="reusableBlocks"
                    class="w-full"
                    clearable
                    placeholder="Select Reusable Block"
                    selectOnTab
                    label="title"
                >
                </v-select>
                <div
                    class="absolute bottom-8 left-8"
                >
                    <Button
                        type="button"
                        class=""
                        @click="selectReusableBlock(selectedReusableBlock)"
                    >Insert
                    </Button>
                </div>
            </div>
        </Modal>
<!--        End Reusable Block modal-->
        <Modal
            v-if="customerReviewModal"
            :maxHeight="'min-h-[300px]'"
            title="Select Reviews"
            @addCustomerReview="addCustomerReview"
            @close-modal="closeModal"
        >
            <div class="border-b border-base-30 my-6"></div>
            <div class="">
                <div class="space-y-6 pb-20">
                    <div
                        class="flex items-center gap-2"
                        v-for="(customerReview, index) in customerReviews"
                        :key="index"
                    >
                        <CheckBox
                            name="customerReview[]"
                            :label="customerReview.title"
                            :checked="
                                selectedCustomerReview.includes(
                                    customerReview.slug,
                                )
                            "
                            @click.prevent="
                                customerReviewToggle(customerReview.slug)
                            "
                        />
                    </div>
                </div>

                <div
                    class="absolute bg-white text-right p-4 left-0 bottom-3 right-0"
                >
                    <Button
                        type="button"
                        class=""
                        @click="selectCustomerReview()"
                    >Select
                    </Button>
                </div>
            </div>
        </Modal>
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
.embed-container {
    position: relative;
    padding-bottom: 125%; /* 4:5 aspect ratio */
    height: 0;
    overflow: hidden;
    max-width: 100%;
    background: #000;
}
</style>
<style>
.reusable-block-wrapper  .codex-editor .codex-editor__redactor{
    padding-bottom: 0 !important;
}
</style>
