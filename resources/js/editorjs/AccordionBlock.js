import EditorJS from "@editorjs/editorjs";
export default class AccordionBlock {
    constructor({ data, api, config}) {
        this.api = api;
        this.data = data || [];
        this.wrapper = null;
        this.subEditors = [];
        this.blockTools = null; // Will be loaded lazily
        this.readOnly = config?.readOnly || false;
    }

    /**
     * DetailsSummary class for smooth accordion animations
     * 
     * Based on code by Louis Hoebregts from CSS Tricks
     * Source: "How to Animate the Details Element Using WAAPI"
     * URL: https://css-tricks.com/how-to-animate-the-details-element-using-waapi/
     * 
     * Adapted for use in EditorJS accordion block
     */
    static DetailsSummary = class {
        constructor(el) {
            // Store the <details> element
            this.el = el;
            // Store the <summary> element
            this.summary = el.querySelector(".accordion-title") || null;
            // Store the <div class="accordion-content"> element
            this.content = el.querySelector(".accordion-content") || null;

            // Store the animation object (so we can cancel if if needed)
            this.animation = null;
            // Store if the element is closing
            this.isClosing = false;
            // Store if the element is expanding
            this.isExpanding = false;
            // Detect user clicks on the summary element
            this.summary?.addEventListener("click", (e) => this.onClick(e));
        }


        onClick(e) {
            // Stop default behaviour form the browser
            e.preventDefault();
            // Add an overflow on the <details> to avoid content overflowing
            this.el.style.overflow = "hidden";
            // Check if the element is being closed or is already closed
            if (this.isClosing || !this.el.open) {
                this.open();
            // Check if the element is being opened of is already open
            } else if (this.isExpanding || this.el.open) {
                this.shrink();
            }
        }

        shrink() {
            // Set the element as "being closed"
            this.isClosing = true;

            // Store the current height of the element
            const startHeight = `${this.el.scrollHeight}px`;
            // Calculate the height of the summary
            const endHeight = `${this.summary.offsetHeight}px`;

            // If there is already an animation running
            if (this.animation) {
                // Cancel the animation
                this.animation.cancel();
            }

            // Start a WAAPI animation
            this.animation = this.el.animate({
                // Set the keyframes from the startHeight to endHeight
                height: [startHeight, endHeight],
            }, {
                duration: 300,
                easing: "ease-out"
            });

            // When the animation if complete, call onAnimationFinish()
            this.animation.onfinish = () => this.onAnimationFinish(false);
            // If the animation is cancelled, isClosing variable is set to false
            this.animation.onCancel = () => this.isClosing = false;
        }

        open () {
            // Apply a fixed height on the element
            this.el.style.height = `${this.el.offsetHeight}px`;
            // Force the [open] attribute on the details element
            this.el.open = true;
            // Wait for the next frame to call the expand function
            window.requestAnimationFrame(() => this.expand());
        }

        expand() {
            // Set the element as "being expanded"
            this.isExpanding = true;
            // Get the current fixed height of the element
            const startHeight = `${this.el.offsetHeight}px`;
            // Calculate the open height of the element (summary height + content height)
            const endHeight = `${this.summary.offsetHeight + this.content.offsetHeight}px`;

            // If there is already an animation running
            if (this.animation) {
                // Cancel the current animation
                this.animation.cancel();
            }

            // Start a WAAPI animation
            this.animation = this.el.animate({
                // Set the keyframes from the startHeight to endHeight
                height: [startHeight, endHeight],
            }, {
                duration: 400,
                easing: "ease-out",
            });

            // When the animation is complete, call onAnimationFinish()
            this.animation.onfinish = () => this.onAnimationFinish(true);
            // If the animation is cancelled, isExpanding variable is set to false
            this.animation.onCancel = () => this.isExpanding = false;
        }

        onAnimationFinish(open) {
            // Set the open attribute based on the parameter
            this.el.open = open;
            // Clear the stored animation
            this.animation = null;
            // Reset isClosing and isExpanding
            this.isClosing = false;
            this.isExpanding = false;
            // Remove the overflow hidden and fixed height
            this.el.style.height = this.el.style.overflow = "";
        }
    };

    static get toolbox() {
        return {
            title: "Accordion",
            icon: "<svg width='17' height='15' viewBox='0 0 17 15' fill='none' xmlns='http://www.w3.org/2000/svg'><path d='M1 1.5H16M1 7.5H16M1 13.5H16' stroke='#000' stroke-width='2' stroke-linecap='round'/></svg>"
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
        const itemWrapper = document.createElement("details");
        itemWrapper.classList.add("accordion-item");

        const titleHolder = document.createElement("summary");
        titleHolder.classList.add("accordion-title", "text-blue-500", "hover:underline", "font-bold");
        const contentHolder = document.createElement("div");
        contentHolder.classList.add("accordion-content");

        // Only show remove button if not in read-only mode
        if (!this.readOnly) {
            const removeBtn = document.createElement("button");
            removeBtn.innerText = "❌ Remove";
            removeBtn.addEventListener("click", () => {
                this.subEditors.splice(index, 1);
                itemWrapper.remove();
            });
            titleHolder.appendChild(removeBtn);
        }

        itemWrapper.appendChild(titleHolder);
        itemWrapper.appendChild(contentHolder);

        this.wrapper.appendChild(itemWrapper);

        // Get tools lazily to avoid circular dependency

        const blockTools = await this.getBlockTools();

        const titleEditor = new EditorJS({
            holder: titleHolder,
            tools: blockTools,
            data: itemData.title || { blocks: []},
            minHeight: 32,
            readOnly: this.readOnly,
            placeholder: "Enter title",
        });

        const contentEditor = new EditorJS({
            holder: contentHolder,
            tools: blockTools,
            data: itemData.content || { blocks: []},
            minHeight: 32,
            readOnly: this.readOnly,
            placeholder: "Enter content",
        });

        this.subEditors.push({ titleEditor, contentEditor });

        // Create a new DetailsSummary instance
        new AccordionBlock.DetailsSummary(itemWrapper);

        // If the item is the first one, open it
        // if (index === 0) {
        //     itemWrapper.open = true;
        // }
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