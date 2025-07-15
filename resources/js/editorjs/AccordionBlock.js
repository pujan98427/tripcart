import EditorJS from "@editorjs/editorjs";

export default class AccordionBlock {
    constructor({ data, api, config }) {
        this.api = api;
        this.data = data || { items: [] };
        this.wrapper = null;
        this.subEditors = [];
        this.blockTools = null; // Will be loaded lazily
        this.readOnly = config?.readOnly || false;
    }

    static get toolbox() {
        return {
            title: "Accordion",
            icon: "<svg width=\"17\" height=\"15\"><path d=\"M1 3h15v2H1V3zm0 5h15v2H1V8zm0 5h15v2H1v-2z\" fill=\"currentColor\"/></svg>",
        };
    }
    /**
     * Notify core that read-only mode is supported
     *
     * @returns {boolean}
     */
    static get isReadOnlySupported() {
        return true;
    }

    async getBlockTools() {
        if (!this.blockTools) {
            const { getAllTools } = await import("@/editorjs/editorTools.ts");
            this.blockTools = getAllTools();
        }
        return this.blockTools;
    }

    render() {
        this.wrapper = document.createElement("div");
        this.wrapper.classList.add("accordion-block");

        // Only show add button if not in read-only mode
        if (!this.readOnly) {
            const addButton = document.createElement("button");
            addButton.innerText = "➕ Add Accordion Item";
            addButton.addEventListener("click", () => this.addItem());
            this.wrapper.appendChild(addButton);
        }

        (this.data.items || []).forEach((item, index) =>
            this.addItem(item, index),
        );

        return this.wrapper;
    }

    async addItem(
        itemData = { title: null, content: null },
        index = this.subEditors.length,
    ) {
        const itemWrapper = document.createElement("div");
        itemWrapper.classList.add("accordion-item");

        const toggleBtn = document.createElement("button");
        toggleBtn.innerText = "⯈ Toggle";
        toggleBtn.addEventListener("click", () => {
            contentHolder.classList.toggle("hidden");
        });

        const titleHolder = document.createElement("div");
        const contentHolder = document.createElement("div");

        itemWrapper.appendChild(toggleBtn);
        
        // Only show remove button if not in read-only mode
        if (!this.readOnly) {
            const removeBtn = document.createElement("button");
            removeBtn.innerText = "❌ Remove";
            removeBtn.addEventListener("click", () => {
                this.subEditors.splice(index, 1);
                itemWrapper.remove();
            });
            itemWrapper.appendChild(removeBtn);
        }
        
        itemWrapper.appendChild(document.createTextNode("Title:"));
        itemWrapper.appendChild(titleHolder);
        itemWrapper.appendChild(document.createTextNode("Content:"));
        itemWrapper.appendChild(contentHolder);

        this.wrapper.appendChild(itemWrapper);

        // Get tools lazily to avoid circular dependency
        const blockTools = await this.getBlockTools();

        const titleEditor = new EditorJS({
            holder: titleHolder,
            tools: blockTools,
            data: itemData.title || { blocks: [] },
            minHeight: 30,
            readOnly: this.readOnly, // Pass read-only state to nested editor
        });

        const contentEditor = new EditorJS({
            holder: contentHolder,
            tools: blockTools,
            data: itemData.content || { blocks: [] },
            minHeight: 30,
            readOnly: this.readOnly, // Pass read-only state to nested editor
        });

        this.subEditors.push({ titleEditor, contentEditor });
    }

    async save() {
        const items = [];

        for (let { titleEditor, contentEditor } of this.subEditors) {
            const title = await titleEditor.save();
            const content = await contentEditor.save();
            items.push({ title, content });
        }

        return { items };
    }
}
