import EditorJS from '@editorjs/editorjs';
import CustomForm from "../editorjs/CustomForm";
import {getAllTools} from "@/editorjs/editorTools.ts";
import GalleryImage from "@/editorjs/GalleryImage.js";
import CustomerReview from "@/editorjs/CustomerReview.js";

const blockTools = getAllTools();
blockTools.customForm = {
    class: CustomForm,
};
blockTools.image = {
    class: GalleryImage,
};
blockTools.customerReview={
    class: CustomerReview,
};
// Remove nestedList and add list from reusable block
delete blockTools.nestedList;
import EditorJsCustomList from "../editorjs/CustomEditorList";
blockTools.list = {
    class: EditorJsCustomList,
    inlineToolbar: true,
    config: {
        defaultStyle: "unordered",
    },
};

// remove nestedlist and add list from reusable block


export default class ReusableBlock {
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

    _addReusableBlock(block) {
        // this.wrapper.innerHTML = '<div class="codex-editor__redactor" style="padding-bottom: 100px;"><div class="ce-block" data-cy="block-wrapper" data-id="cg-3s9PMEq"><div class="ce-block__content"><div class="ce-paragraph cdx-block" contenteditable="true" data-placeholder-active="Type text or paste a link" data-empty="false">Hi there</div></div></div><div class="ce-block" data-cy="block-wrapper" data-id="wyHpE2yXQ8"><div class="ce-block__content"><div class="cdx-alert cdx-alert-primary cdx-alert-align-left"><div class="cdx-alert__message" contenteditable="true" data-placeholder="Enter something" data-empty="false">Alert</div></div></div></div><div class="ce-block" data-cy="block-wrapper" data-id="Lq_chYciC8"><div class="ce-block__content"><blockquote class="cdx-block cdx-quote"><div class="cdx-input cdx-quote__text" contenteditable="true" data-placeholder="Enter a quote" data-empty="false">Quote</div><div class="cdx-input cdx-quote__caption" contenteditable="true" data-placeholder="Quote\'s author" data-empty="true"></div></blockquote></div></div></div>';

        // const currentIndex = this.api.blocks.getCurrentBlockIndex();
        // const blocks = JSON.parse(block.content).blocks;
        //
        // blocks.forEach((block, i) => {
        //     this.api.blocks.insert(
        //         block.type,
        //         block.data,
        //         null,
        //         currentIndex + i + 1, // +1 to insert *after* current block
        //         true
        //     );
        // });

        this.data.id = block.id;
        this.data.content = block.content;
        this.isSynced = block.sync_content;

        const nestedHolder = document.createElement("div");
        nestedHolder.id = `nested-editor-${Date.now()}`;
        this.wrapper.appendChild(nestedHolder);

        // Init nested Editor.js
        new EditorJS({
            holder: nestedHolder.id,
            data: JSON.parse(block.content) || { blocks: [] },
            tools: getAllTools(),
            readOnly: true,
        });
    }

    async save(blockContent) {
        // const nestedData = await this.nestedEditor.save();
        return {
            id: this.data.id,
            content: this.data.content,
            sync_content: this.isSynced,
        };
    }
}
