<script setup lang="ts">
import EditorJS, { OutputData } from "@editorjs/editorjs";
import { onMounted, ref, nextTick, watch } from "vue";
import Marker from "@editorjs/marker";
import GalleryImage from "../editorjs/GalleryImage";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import { Image } from "@/services/gallery/types.ts";
import CustomForm from "../editorjs/CustomForm";
import CustomBold from "../editorjs/inline-tool-bold";
import CustomItalic from "../editorjs/inline-tool-italic";
import CustomerReview from "../editorjs/CustomerReview";
import Modal from "@/components/Modal.vue";
import Api from "@/services/Api.ts";
import { AxiosError, AxiosResponse } from "axios";
import RadioToggle from "@/components/RadioToggle.vue";
import CheckBox from "@/components/CheckBox.vue";
import Button from "@/components/Button.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";

const isLoading = ref(true); // Loading state
const editorInstance = ref(null);
const editorRef = ref<HTMLDivElement | null>(null);

const props = withDefaults(defineProps<{
    note?: OutputData;
    placeholder?: string;
    tools?: object;
    defaultBlock?: string;
    autofocus?: boolean;
    galleryImageTool?: boolean;
    pasteWithoutFormatting?: boolean;
    readonly ?: boolean;
    customForm?: boolean;
    customerReview?: boolean;
    reusableBlock?: boolean;
}>(), {
    placeholder: "Type text or paste a link",
    tools: () => ({}),
    defaultBlock: "paragraph",
    autofocus: false,
    galleryImageTool: false,
    pasteWithoutFormatting: false,
    customForm: false,
    customerReview: false,
    reusableBlock: false,
});
const notes = ref(props.note);
const editorId = props?.note?.time
    ? props.note.time
    : Math.floor(Math.random() * 10000);

// --- Advanced feature state ---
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

// --- Merge tools prop with advanced features ---
const mergedTools = ref({ ...props.tools });
// to support strong and em tags in the editor
mergedTools.value["bold"] = {
    class: CustomBold,
    shortcut: 'CMD+B',
};
mergedTools.value["italic"] = {
    class: CustomItalic,
    shortcut: 'CMD+I',
};

if (props.galleryImageTool) {
    mergedTools.value["image"] = {
        class: GalleryImage,
        config: {
            onToggleImageModal: (data) => toggleImageModal(data),
            readOnly: false,
        },
        inlineToolbar: true,
    };
}
mergedTools.value["Marker"] = {
    class: Marker,
    shortcut: "CMD+SHIFT+M",
};

if (props.customForm) {
    mergedTools.value["customForm"] = {
        class: CustomForm,
        config: {
            showCustomFormModal: (data) => addForm(data),
        },
    };
}
if (props.customerReview) {
    mergedTools.value["customerReview"] = {
        class: CustomerReview,
        config: {
            showCustomerReviewModal: (data) => addCustomerReview(data),
        },
    };
}

// --- ReusableBlock class copied from PageEditor.vue ---
class ReusableBlock {
    api: any;
    config: any;
    holderId: string;
    block: any;
    readOnly: boolean;
    addReusableBlock: any;
    data: any;
    isSynced: boolean;
    syncKey: any;
    wrapper: HTMLDivElement;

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
    static get isReadOnlySupported() { return true; }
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
            if (block.holder.contains(this.wrapper)) {
                blockIndex = i;
                break;
            }
        }
        const currentIndex = blockIndex;
        const blocks = JSON.parse(reUsableblock.content).blocks;
        if (!reUsableblock.sync_content) {
            blocks.forEach((block, i) => {
                this.api.blocks.insert(
                    block.type,
                    block.data,
                    null,
                    currentIndex + i + 1,
                    true
                );
            });
            this.api.blocks.delete(blockIndex);
        } else {
            const nestedHolder = document.createElement("div");
            nestedHolder.id = `nested-editor-${Date.now()}`;
            this.wrapper.appendChild(nestedHolder);
            new EditorJS({
                holder: nestedHolder.id,
                data: JSON.parse(reUsableblock.content) || { blocks: [] },
                tools: mergedTools.value,
                readOnly: reUsableblock.sync_content,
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
    mergedTools.value["reusableBlock"] = {
        class: ReusableBlock,
        config: {
            showReusableBlock: (data) => addReusableBlock(data),
        },
    };
}

onMounted(async () => {
    if (props.galleryImageTool) {
        props.tools["image"] = {
            class: GalleryImage,
            config: {
                onToggleImageModal: (data) => toggleImageModal(data),
                readOnly: false,
            },
            inlineToolbar: true,
        };
    }
    props.tools["Marker"] = {
        class: Marker,
        shortcut: "CMD+SHIFT+M",
    };
    
    // Wait for next tick to ensure DOM is rendered
    await nextTick();
    
    // Debug: Log the current context
    console.log('Editor mounted, editorId:', editorId);
    console.log('Is in iframe context:', window !== window.top);
    
    // Use a more reliable approach with template ref
    const initEditor = () => {
        console.log('Attempting to initialize editor...');
        console.log('editorRef.value:', editorRef.value);
        console.log('DOM element by ID:', document.getElementById("editorjs" + editorId));
        
        if (editorRef.value) {
            console.log('Editor ref found, initializing...');
            initializeEditor();
        } else {
            console.warn(`Editor ref not found. Retrying in 100ms...`);
        }
    };
    
    // Start initialization with a small delay for iframe content
    initEditor();

    // Fetch advanced feature data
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

// Watch for changes in the note prop and update editor content
watch(() => props.note, (newNote, oldNote) => {
    // Only update readonly editors when content actually changes
    if (editorInstance.value && newNote && oldNote && props.readonly) {
        // Only update if the time has changed and we're not currently typing
        if (newNote.time !== oldNote.time && !isTyping) {
            console.log('Note prop changed for readonly editor, updating content...');
            try {
                // For readonly editors, just re-render the blocks
                editorInstance.value.blocks.render(newNote).then(() => {
                    console.log('Readonly editor content updated successfully');
                    notes.value = newNote;
                }).catch((error) => {
                    console.error('Failed to update readonly editor content:', error);
                });
            } catch (error) {
                console.error('Error updating readonly editor content:', error);
            }
        }
    }
}, { deep: true });

const initializeEditor = () => {
    console.log('Attempting to initialize editor...');
    console.log('editorRef.value:', editorRef.value);
    console.log('DOM element by ID:', document.getElementById("editorjs" + editorId));
    
    // Try ID-based approach first since it's more reliable
    const editorElement = document.getElementById("editorjs" + editorId);
    
    if (editorElement) {
        console.log('Using ID-based initialization');
        try {
            const editor = new EditorJS({
                holder: "editorjs" + editorId,
                placeholder: props.placeholder,
                tools: mergedTools.value,
                data: notes.value,
                defaultBlock: props.defaultBlock,
                autofocus: props.autofocus,
                readOnly: props.readonly,
                onReady: () => {
                    console.log('EditorJS is ready!');
                    isLoading.value = false;
                    editorInstance.value = editor;

                    // Add focus/blur listeners for editable editors to control autosave
                    if (!props.readonly) {
                        const editorElement = editorInstance.value.holder;
                        if (editorElement) {
                            editorElement.addEventListener('focusin', handleEditorFocus);
                            editorElement.addEventListener('focusout', handleEditorBlur);
                        }
                    }

                    // Add paste event listener
                    if (props.pasteWithoutFormatting) {
                        editorInstance.value.blocks.getBlockByIndex(0).holder.addEventListener('paste', (event) => {
                            event.preventDefault();
                            const text = event.clipboardData.getData('text');
                            document.execCommand('insertText', false, text);
                        });
                    }
                },
                onChange: () => {
                    if (props.pasteWithoutFormatting) {
                        const blocks = editorInstance.value.blocks.getBlocksCount();
                        // if there is more than one block, delete the last block
                        if (blocks > 1) {
                            editorInstance.value.blocks.delete(blocks - 1);
                        }
                    }
                    autoSave();
                },
            });
            return;
        } catch (error) {
            console.error("ID-based initialization failed:", error);
        }
    }
    
    // Fallback to ref-based approach
    if (editorRef.value) {
        console.log('Using ref-based initialization');
        try {
            const editor = new EditorJS({
                holder: editorRef.value,
                placeholder: props.placeholder,
                tools: mergedTools.value,
                data: notes.value,
                defaultBlock: props.defaultBlock,
                autofocus: props.autofocus,
                readOnly: props.readonly,
                onReady: () => {
                    console.log('EditorJS is ready!');
                    isLoading.value = false;
                    editorInstance.value = editor;
                    
                    // Add focus/blur listeners for editable editors to control autosave
                    // if (!props.readonly) {
                    //     const editorElement = editorInstance.value.holder;
                    //     if (editorElement) {
                    //         editorElement.addEventListener('focusin', handleEditorFocus);
                    //         editorElement.addEventListener('focusout', handleEditorBlur);
                    //     }
                    // }
                },
                // onChange: () => {
                //     autoSave();
                // },
            });
            return;
        } catch (error) {
            console.error("Ref-based initialization failed:", error);
        }
    }
    
    // If both approaches fail, retry
    console.warn(`Editor initialization failed. Retrying in 100ms...`);
    setTimeout(initializeEditor, 100);
};

const emit = defineEmits<{
    (event: "saveNote", value: object): object;
}>();
const getTrimmedText = (text) => {
    if (typeof text !== "string") {
        return text;
    }
    // replace all &nbsp; with empty string only at start of string
    text = text.replace(/^&nbsp;/g, "");
    // text = text.replace(/&nbsp;/g, "");
    return text.trim();
};
let autoSaveTimeout = null;
let isTyping = false;
let lastActivity = Date.now();

function autoSave(): void {
    if (!editorInstance.value || props.readonly) return;
    
    // Update activity timestamp
    lastActivity = Date.now();
    isTyping = true;
    
    // Clear previous timeout to prevent excessive saves
    if (autoSaveTimeout) {
        clearTimeout(autoSaveTimeout);
    }
    
    // Only save after user stops typing for 1 second
    autoSaveTimeout = setTimeout(() => {
        // Check if user is still actively typing
        if (Date.now() - lastActivity < 1000) {
            // Still typing, wait more
            autoSave();
            return;
        }
        
        isTyping = false;
        console.log('Autosaving content...');
        
        editorInstance.value.save().then((savedData) => {
        savedData.blocks = savedData.blocks
            .map((block) => {
                if (typeof block.data === "string") {
                    block.data = JSON.parse(block.data);
                }
                if (block.type === "list") {
                    block.data.items.forEach((item, index) => {
                        block.data.items[index] = getTrimmedText(item);
                    });
                }
                // if (block.type === "list") {
                //     block.data = processNestedItems(block.data);
                // }
                if (block.data !== undefined) {
                    block.data.text = getTrimmedText(block.data.text);
                }
                return block;
            })
            .filter(function(block) {
                if (block.type === "customForm" && ((block.data.customFormId === "") || (block.data.customFormId === undefined))) {
                    return false;
                }
                if (block.type === "reusableBlock" && ((block.data.id === "") || (block.data.id === undefined))) {
                    return false;
                }
                if (block.type === "customerReview" && (!block.data.customerReviewIds || block.data.customerReviewIds.length === 0)) {
                    return false;
                }
                if (block.type === "image" && block.data === undefined) {
                    return false;
                }
                return true;
            });
            notes.value = savedData;
            emit("saveNote", notes.value);
        });
    }, 1000);  // 1 second delay to prevent excessive saves
}

// Stop autosaving when user focuses out
function handleEditorBlur() {
    console.log('Editor lost focus, stopping autosave');
    isTyping = false;
    if (autoSaveTimeout) {
        clearTimeout(autoSaveTimeout);
        autoSaveTimeout = null;
    }
}

// Resume autosaving when user focuses back
function handleEditorFocus() {
    console.log('Editor gained focus');
    lastActivity = Date.now();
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

// --- Advanced feature methods (copied from PageEditor.vue) ---
const selectReusableBlock = async (block) => {
    if (!block) {
        showReusableBlockModal.value = false;
        return;
    }
    selectedReusableBlock.value = block;
    showReusableBlockModal.value = false;
    _addReusableBlock.value.addReusableBlock(block);
};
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

// --- Utility for nested list items ---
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
</script>
<template>
    <div v-if="editorId" class="editorx_body">
        <div ref="editorRef" :id="'editorjs' + editorId" class />
    </div>
    <Teleport to="body">
        <select-file ref="imageModal" @file-selected="selectThisImage" />
        <!-- CustomForm Modal -->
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
                <div class="absolute bg-white text-right p-4 left-0 bottom-3 right-0">
                    <Button
                        type="button"
                        class=""
                        @click="selectCustomForm(selectedCustomForm)"
                    >Select
                    </Button>
                </div>
            </div>
        </Modal>
        <!-- Reusable block modal -->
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
                <div class="absolute bottom-8 left-8">
                    <Button
                        type="button"
                        class=""
                        @click="selectReusableBlock(selectedReusableBlock)"
                    >Insert
                    </Button>
                </div>
            </div>
        </Modal>
        <!-- Customer Review Modal -->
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
                <div class="absolute bg-white text-right p-4 left-0 bottom-3 right-0">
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
    border: 2px solid #F1F3F5;
    box-sizing: border-box;
}
</style>
<style>
.reusable-block-wrapper  .codex-editor .codex-editor__redactor{
    padding-bottom: 0 !important;
}
</style>
