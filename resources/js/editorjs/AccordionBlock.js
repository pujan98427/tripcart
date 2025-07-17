import EditorJS from "@editorjs/editorjs";
export default class AccordionBlock {
    constructor({ data, api, config}) {
        this.api = api;
        this.data = data || [];
        this.wrapper = null;
        this.subEditors = [];
        this.blockTools = {
            title: null,
            content: null,
        }; // Will be loaded lazily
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
        if (!this.blockTools.title && !this.blockTools.content) {
            const { getSelectedTools } = await import("@/editorjs/editorTools.ts"); 
            this.blockTools.title = getSelectedTools(["nestedList", "header", "underline"]);
            this.blockTools.content = getSelectedTools(["header", "nestedList", "list", "RawTool", "quote", "checklist", "delimiter", "table", "embed", "Marker", "alert", "iframe"]);
        }
        return this.blockTools;
    }

    render() {
        this.wrapper = document.createElement("div");
        this.wrapper.classList.add("accordion-block");
        this.wrapper.classList.add("p-4", "border", "border-gray-300", "rounded-md");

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
        const itemWrapper = !this.readOnly ? document.createElement("div") : document.createElement("details");
        itemWrapper.classList.add("accordion-item");

        const titleHolder = !this.readOnly ? document.createElement("div") : document.createElement("summary");
        titleHolder.classList.add("accordion-title", "text-blue-500", "hover:underline", "font-bold");
        const contentHolder = document.createElement("div");
        contentHolder.classList.add("accordion-content");

        // Only show remove button if not in read-only mode
        if (!this.readOnly) {
            const removeBtn = document.createElement("button");
            removeBtn.innerText = "❌ Remove";
            removeBtn.addEventListener("click", () => {
                this.removeItem(index, itemWrapper);
            });
            titleHolder.appendChild(removeBtn);
        }

        itemWrapper.appendChild(titleHolder);
        itemWrapper.appendChild(contentHolder);

        this.wrapper.appendChild(itemWrapper);

        // Get tools lazily to avoid circular dependency
        let titleEditor, contentEditor;
        
        try {
            const blockTools = await this.getBlockTools();

            titleEditor = new EditorJS({
                holder: titleHolder,
                tools: blockTools.title,
                data: itemData.title || { blocks: []},
                minHeight: 32,
                readOnly: this.readOnly,
                placeholder: "Enter title",
            });

            contentEditor = new EditorJS({
                holder: contentHolder,
                tools: blockTools.content,
                data: itemData.content || { blocks: []},
                minHeight: 32,
                readOnly: this.readOnly,
                placeholder: "Enter content",
            });

            // Wait for editors to be ready before adding to subEditors
            if (titleEditor.isReady) {
                await titleEditor.isReady;
            }
            if (contentEditor.isReady) {
                await contentEditor.isReady;
            }

            this.subEditors.push({ titleEditor, contentEditor });
            
        } catch (error) {
            console.error("Error creating EditorJS instances:", error);
            
            // Clean up on error
            if (titleEditor && typeof titleEditor.destroy === "function") {
                titleEditor.destroy();
            }
            if (contentEditor && typeof contentEditor.destroy === "function") {
                contentEditor.destroy();
            }
            
            // Remove the created DOM elements
            itemWrapper.remove();
            throw error;
        }

        // Create a new DetailsSummary instance
        if (this.readOnly) {
            new AccordionBlock.DetailsSummary(itemWrapper);
        }

        // If the item is the first one, open it
        // if (index === 0) {
        //     itemWrapper.open = true;
        // }
    }

    removeItem(index, itemWrapper) {
        try {
            // Find the editor pair at the specified index
            const editorPair = this.subEditors[index];
            
            if (editorPair) {
                // Destroy title editor
                if (editorPair.titleEditor && typeof editorPair.titleEditor.destroy === "function") {
                    editorPair.titleEditor.destroy();
                }
                
                // Destroy content editor
                if (editorPair.contentEditor && typeof editorPair.contentEditor.destroy === "function") {
                    editorPair.contentEditor.destroy();
                }
            }
            
            // Remove from editors array
            this.subEditors.splice(index, 1);
            
            // Remove DOM element
            itemWrapper.remove();
            
        } catch (error) {
            console.error("Error removing accordion item:", error);
            // Still try to remove the DOM element even if cleanup failed
            itemWrapper.remove();
        }
    }

    /**
     * Validates the state of all editors and logs diagnostic information
     * Useful for debugging editor initialization issues
     * @returns {Object} Validation report
     */
    validateEditors() {
        const report = {
            totalEditors: this.subEditors.length,
            validEditors: 0,
            invalidEditors: [],
            details: []
        };

        this.subEditors.forEach((editorPair, index) => {
            const editorStatus = {
                index,
                titleEditor: {
                    exists: !!editorPair.titleEditor,
                    hasSave: editorPair.titleEditor && typeof editorPair.titleEditor.save === "function",
                    isReady: editorPair.titleEditor && editorPair.titleEditor.isReady
                },
                contentEditor: {
                    exists: !!editorPair.contentEditor,
                    hasSave: editorPair.contentEditor && typeof editorPair.contentEditor.save === "function",
                    isReady: editorPair.contentEditor && editorPair.contentEditor.isReady
                }
            };

            if (editorStatus.titleEditor.hasSave && editorStatus.contentEditor.hasSave) {
                report.validEditors++;
            } else {
                report.invalidEditors.push(index);
            }

            report.details.push(editorStatus);
        });

        console.log("Accordion Editor Validation Report:", report);
        return report;
    }

    /**
     * Saves all accordion items with comprehensive error handling
     * Handles cases where editors may not be initialized or ready
     * @returns {Object} Object containing accordion items data
     */
    async save() {
        const items = [];

        for (let i = 0; i < this.subEditors.length; i++) {
            const { titleEditor, contentEditor } = this.subEditors[i];
            
            try {
                // Check if editors exist and have save method
                if (!titleEditor || typeof titleEditor.save !== "function") {
                    console.error(`Title editor at index ${i} is not properly initialized or missing save method`);
                    continue;
                }
                
                if (!contentEditor || typeof contentEditor.save !== "function") {
                    console.error(`Content editor at index ${i} is not properly initialized or missing save method`);
                    continue;
                }

                // Wait for editors to be ready if they have isReady property
                if (titleEditor.isReady) {
                    await titleEditor.isReady;
                }
                if (contentEditor.isReady) {
                    await contentEditor.isReady;
                }

                const title = await titleEditor.save();
                const content = await contentEditor.save();

                items.push({ title, content });
                
            } catch (error) {
                console.error(`Error saving accordion item ${i}:`, error);
                // Add empty item to maintain structure
                items.push({ 
                    title: { blocks: [] }, 
                    content: { blocks: [] } 
                });
            }
        }

        return { items };
    }

    destroy() {
        try {
            // Clean up all sub editors
            this.subEditors.forEach((editorPair, index) => {
                try {
                    if (editorPair.titleEditor && typeof editorPair.titleEditor.destroy === "function") {
                        editorPair.titleEditor.destroy();
                    }
                    if (editorPair.contentEditor && typeof editorPair.contentEditor.destroy === "function") {
                        editorPair.contentEditor.destroy();
                    }
                } catch (error) {
                    console.error(`Error destroying editor pair at index ${index}:`, error);
                }
            });

            // Clear the editors array
            this.subEditors = [];
            
            // Clean up the wrapper
            if (this.wrapper && this.wrapper.parentNode) {
                this.wrapper.parentNode.removeChild(this.wrapper);
            }
            
        } catch (error) {
            console.error("Error destroying AccordionBlock:", error);
        }
    }

}