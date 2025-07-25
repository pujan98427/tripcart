export default class FAQsBlock {
    constructor({ data, api, config}) {
        this.api = api;
        this.data = data || [];
        this.wrapper = null;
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
            // Check if the clicked element is a link or is inside a link
            const isLinkClick = e.target.closest("a");
            
            // Only prevent default if it's not a link click
            if (!isLinkClick) {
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
                duration: 250,
                easing: "cubic-bezier(0.4, 0, 0.2, 1)"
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
                duration: 250,
                easing: "cubic-bezier(0.4, 0, 0.2, 1)",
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

    /**
     * Creates reusable HTML templates for accordion items
     */
    static createTemplates() {
        if (!FAQsBlock._templates) {
            FAQsBlock._templates = {};
            
            // Edit mode template
            const editTemplate = document.createElement("template");
            editTemplate.innerHTML = `
                <div class="accordion-item">
                    <button class="accordion-remove-btn">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13.3333 4.99996V4.33329C13.3333 3.39987 13.3333 2.93316 13.1517 2.57664C12.9919 2.26304 12.7369 2.00807 12.4233 1.84828C12.0668 1.66663 11.6001 1.66663 10.6667 1.66663H9.33333C8.39991 1.66663 7.9332 1.66663 7.57668 1.84828C7.26308 2.00807 7.00811 2.26304 6.84832 2.57664C6.66667 2.93316 6.66667 3.39987 6.66667 4.33329V4.99996M8.33333 9.58329V13.75M11.6667 9.58329V13.75M2.5 4.99996H17.5M15.8333 4.99996V14.3333C15.8333 15.7334 15.8333 16.4335 15.5608 16.9683C15.3212 17.4387 14.9387 17.8211 14.4683 18.0608C13.9335 18.3333 13.2335 18.3333 11.8333 18.3333H8.16667C6.76654 18.3333 6.06647 18.3333 5.53169 18.0608C5.06129 17.8211 4.67883 17.4387 4.43915 16.9683C4.16667 16.4335 4.16667 15.7334 4.16667 14.3333V4.99996" stroke="currentColor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <div class="accordion-title-wrapper">
                        <label class="accordion-label accordion-label--title">Question</label>
                        <div class="accordion-title-flex">
                            <div class="accordion-title cdx-input cdx-quote__text" contenteditable="true" data-placeholder="Enter title..."></div>
                            <div class="accordion-title-controls">
                                <select class="accordion-heading-selector">
                                    <option value="h2">Heading 2</option>
                                    <option value="h3">Heading 3</option>
                                    <option value="h4">Heading 4</option>
                                    <option value="h5">Heading 5</option>
                                    <option value="h6">Heading 6</option>
                                    <option value="div">No Heading</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <label class="accordion-label accordion-label--content">Answer</label>
                    <div class="accordion-content cdx-input cdx-quote__text" contenteditable="true" data-placeholder="Enter content..."></div>
                </div>
            `;
            
            // Read-only mode template
            const readOnlyTemplate = document.createElement("template");
            readOnlyTemplate.innerHTML = `
                <details class="accordion-item">
                    <summary class="accordion-title">
                        <svg width="12" height="8" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11 6.5L6 1.5L1 6.5" stroke="currentcolor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </summary>
                    <div class="accordion-content"></div>
                </details>
            `;
            
            FAQsBlock._templates = {
                edit: editTemplate,
                readOnly: readOnlyTemplate
            };
        }
        
        return FAQsBlock._templates;
    }

    static get toolbox() {
        return {
            title: "FAQs",
            icon: `<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M14.8333 8.33333C15.7668 8.33333 16.2335 8.33333 16.59 8.15168C16.9036 7.99189 17.1586 7.73692 17.3183 7.42332C17.5 7.0668 17.5 6.60009 17.5 5.66667V5.16667C17.5 4.23325 17.5 3.76654 17.3183 3.41002C17.1586 3.09641 16.9036 2.84145 16.59 2.68166C16.2335 2.5 15.7668 2.5 14.8333 2.5H5.16667C4.23325 2.5 3.76654 2.5 3.41002 2.68166C3.09641 2.84144 2.84144 3.09641 2.68166 3.41002C2.5 3.76654 2.5 4.23325 2.5 5.16667V5.66667C2.5 6.60009 2.5 7.0668 2.68166 7.42332C2.84144 7.73692 3.09641 7.99189 3.41002 8.15168C3.76654 8.33333 4.23325 8.33333 5.16667 8.33333H14.8333Z" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M14.8333 17.5C15.7668 17.5 16.2335 17.5 16.59 17.3183C16.9036 17.1586 17.1586 16.9036 17.3183 16.59C17.5 16.2335 17.5 15.7668 17.5 14.8333V14.3333C17.5 13.3999 17.5 12.9332 17.3183 12.5767C17.1586 12.2631 16.9036 12.0081 16.59 11.8483C16.2335 11.6667 15.7668 11.6667 14.8333 11.6667H5.16667C4.23325 11.6667 3.76654 11.6667 3.41002 11.8483C3.09641 12.0081 2.84144 12.2631 2.68166 12.5767C2.5 12.9332 2.5 13.3999 2.5 14.3333V14.8333C2.5 15.7668 2.5 16.2335 2.68166 16.59C2.84144 16.9036 3.09641 17.1586 3.41002 17.3183C3.76654 17.5 4.23325 17.5 5.16667 17.5H14.8333Z" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                `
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

    /**
      * Empty Accordion is not empty Block
      * @returns true
    */
    // static get contentless() {
    //     return true;
    // }

    /**
     * Helper method to add classes conditionally
     * @param {HTMLElement} element - Element to add classes to
     * @param {Object} classMap - Object with class names as keys and conditions as values
     */
    addConditionalClasses(element, classMap) {
        Object.entries(classMap).forEach(([className, condition]) => {
            element.classList.toggle(className, condition);
        });
    }

    render() {
        this.wrapper = document.createElement("div");
        this.wrapper.classList.add("cdx-block");
        // Add classes using helper method
        this.addConditionalClasses(this.wrapper, {
            "accordion-block--read-only": this.readOnly,
            "accordion-block--edit": !this.readOnly
        });

        // Only show add button if not in read-only mode
        if (!this.readOnly) {
            const addButton = document.createElement("button");
            addButton.type = "button";
            addButton.className = "accordion-add-btn";
            addButton.setAttribute("aria-label", "Add new accordion item");
            addButton.innerHTML = `
                <svg width="15" height="14" viewBox="0 0 15 14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M7.49984 1.16675V12.8334M1.6665 7.00008H13.3332" stroke="currentColor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Add New Item</span>
            `;
            addButton.addEventListener("click", () => this.addItem());
            this.wrapper.appendChild(addButton);
        }

        const items = this.data.items || [];
        
        // If no items exist, add one default item
        if (items.length === 0) {
            this.addItem();
        } else {
            // Add existing items
            items.forEach((item) => this.addItem(item));
        }
        
        return this.wrapper;
    }

    addItem(itemData = { title: "", content: "", titleTag: "h2" }) {
        // Create document fragment for batch DOM operations
        const fragment = document.createDocumentFragment();
        
        // Get templates
        const templates = FAQsBlock.createTemplates();
        
        // Clone the appropriate template
        const templateContent = !this.readOnly 
            ? templates.edit.content.cloneNode(true)
            : templates.readOnly.content.cloneNode(true);
            
        // Get the main wrapper element from the cloned template
        const itemWrapper = templateContent.firstElementChild;

        if (!this.readOnly) {
            // Set up remove button event listener for edit mode
            const removeBtn = itemWrapper.querySelector(".accordion-remove-btn");
            removeBtn.addEventListener("click", () => {
                this.removeItem(itemWrapper);
            });

            // Set up heading selector
            const headingSelector = itemWrapper.querySelector(".accordion-heading-selector");
            headingSelector.value = itemData.titleTag || "h2";
            headingSelector.addEventListener("change", (e) => {
                this.changeHeadingTag(itemWrapper, e.target.value);
            });
        }

        // Get references to the editor containers
        const titleHolder = itemWrapper.querySelector(".accordion-title");
        const contentHolder = itemWrapper.querySelector(".accordion-content");

        // Set content and make non-editable in read-only mode
        if (this.readOnly) {
            // Create the appropriate heading tag inside the summary element
            const headingTag = itemData.titleTag || "h2";
            if (headingTag !== "div") {
                const headingElement = document.createElement(headingTag);
                headingElement.innerHTML = itemData.title || "";
                titleHolder.appendChild(headingElement);
            } else {
                titleHolder.innerHTML = itemData.title || "";
            }
            contentHolder.innerHTML = itemData.content || "";
            contentHolder.contentEditable = false;
        } else {
            // Set initial content for edit mode and apply heading tag
            titleHolder.innerHTML = itemData.title || "";
            contentHolder.innerHTML = itemData.content || "";
            
            // Apply the heading tag in edit mode
            this.changeHeadingTag(itemWrapper, itemData.titleTag || "h2", false);
        }

        // Append to fragment first, then to wrapper in one operation
        fragment.appendChild(itemWrapper);
        this.wrapper.appendChild(fragment);

        // Create a new DetailsSummary instance for read-only mode
        if (this.readOnly) {
            new FAQsBlock.DetailsSummary(itemWrapper);
        }
    }

    /**
     * Changes the heading tag of the title element
     * @param {HTMLElement} itemWrapper - The accordion item wrapper
     * @param {string} newTag - The new tag name (h1, h2, h3, h4, h5, h6, div)
     * @param {boolean} updateSelector - Whether to update the selector value
     */
    changeHeadingTag(itemWrapper, newTag, updateSelector = true) {
        const currentTitleElement = itemWrapper.querySelector(".accordion-title");
        if (!currentTitleElement) return;

        // Store current content and attributes
        const currentContent = currentTitleElement.innerHTML;
        const currentClasses = currentTitleElement.className;
        const currentAttributes = {};
        
        // Copy relevant attributes
        Array.from(currentTitleElement.attributes).forEach(attr => {
            if (["contenteditable", "data-placeholder"].includes(attr.name)) {
                currentAttributes[attr.name] = attr.value;
            }
        });

        // Create new element with the selected tag
        const newTitleElement = document.createElement(newTag);
        newTitleElement.className = currentClasses;
        newTitleElement.innerHTML = currentContent;
        
        // Apply stored attributes
        Object.entries(currentAttributes).forEach(([name, value]) => {
            newTitleElement.setAttribute(name, value);
        });

        // Replace the old element with the new one
        currentTitleElement.parentNode.replaceChild(newTitleElement, currentTitleElement);

        // Update selector if needed
        if (updateSelector) {
            const selector = itemWrapper.querySelector(".accordion-heading-selector");
            if (selector) {
                selector.value = newTag;
            }
        }

        // Focus the new element if it was focused before
        if (document.activeElement === currentTitleElement) {
            newTitleElement.focus();
        }
    }

    removeItem(itemWrapper) {
        try {
            // Remove DOM element
            itemWrapper.remove();
        } catch (error) {
            console.error("Error removing accordion item:", error);
            // Still try to remove the DOM element even if cleanup failed
            itemWrapper.remove();
        }
    }

    /**
     * Saves all accordion items with HTML content and heading tags
     * @returns {Object} Object containing accordion items data
     */
    save() {
        const items = [];
        const accordionItems = this.wrapper.querySelectorAll(".accordion-item");

        accordionItems.forEach((item) => {
            const titleElement = item.querySelector(".accordion-title");
            const contentElement = item.querySelector(".accordion-content");
            
            if (titleElement && contentElement) {
                const titleTag = titleElement.tagName.toLowerCase();
                items.push({
                    title: titleElement?.innerHTML ?? "",
                    content: contentElement?.innerHTML ?? "",
                    titleTag: titleTag
                });
            }
        });

        return { items };
    }

    /**
   * Sanitizer rules
   * @returns sanitizer rules
   */
    static get sanitize() {
        return {
            title: {
                br: true,
            },
            content: {
                br: true,
            }
        };
    }

    destroy() {
        try {
            // Clean up the wrapper
            if (this.wrapper && this.wrapper.parentNode) {
                this.wrapper.parentNode.removeChild(this.wrapper);
            }
            
        } catch (error) {
            console.error("Error destroying FAQsBlock:", error);
        }
    }
}