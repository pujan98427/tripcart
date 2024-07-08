export default class ContactFrom {
    static get toolbox() {
        return {
            title: "Custom Form",
            // icon: "<svg width=\"17\" height=\"15\" viewBox=\"0 0 336 276\" xmlns=\"http://www.w3.org/2000/svg\"><path d=\"M291 150V79c0-19-15-34-34-34H79c-19 0-34 15-34 34v42l67-44 81 72 56-29 42 30zm0 52l-43-30-56 30-81-67-66 39v23c0 19 15 34 34 34h178c17 0 31-13 34-29zM79 0h178c44 0 79 35 79 79v118c0 44-35 79-79 79H79c-44 0-79-35-79-79V79C0 35 35 0 79 0z\"/></svg>"
            icon: "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"20\" height=\"20\" viewBox=\"0 0 20 20\" fill=\"none\">\n" +
                "  <path d=\"M16.6663 10.4167V5.66666C16.6663 4.26653 16.6663 3.56647 16.3939 3.03169C16.1542 2.56128 15.7717 2.17883 15.3013 1.93915C14.7665 1.66666 14.0665 1.66666 12.6663 1.66666H7.33301C5.93288 1.66666 5.23281 1.66666 4.69803 1.93915C4.22763 2.17883 3.84517 2.56128 3.60549 3.03169C3.33301 3.56647 3.33301 4.26653 3.33301 5.66666V14.3333C3.33301 15.7335 3.33301 16.4335 3.60549 16.9683C3.84517 17.4387 4.22763 17.8212 4.69803 18.0608C5.23281 18.3333 5.93288 18.3333 7.33301 18.3333H9.99967M11.6663 9.16666H6.66634M8.33301 12.5H6.66634M13.333 5.83333H6.66634M12.083 15.8333L13.7497 17.5L17.4997 13.75\" stroke=\"currentcolor\" stroke-width=\"1.67\" stroke-linecap=\"round\" stroke-linejoin=\"round\"/>\n" +
                "</svg>"
        };
    }

    constructor({ data, api, block, config }) {
        this.api = api;
        this.block = block;
        this.readOnly = config.readOnly;
        this.addForm = config.showCustomFormModal;
        this.data = {
            url: data.url || "",
            caption: data.caption || "",
            withBorder: data.withBorder !== undefined ? data.withBorder : false,
            withBackground: data.withBackground !== undefined ? data.withBackground : false,
            stretched: data.stretched !== undefined ? data.stretched : false
        };
        this.wrapper = document.createElement("div");
    }

    render() {
        this.wrapper.classList.add("custom-form-wrapper", "flex", "gap-4");
        if (typeof this.addForm === "function") {
            this.addForm({
                addCustomForm: this._addForm.bind(this)
            });
        }
        // if (this.data && this.data.url) {
        //     this._addForm(this.data.url, this.data.caption);
        // } else {
        //     // emit toggleImageModalPost event to open the image modal
        //     this.onToggleImageModalPost({
        //         showImage: this._addForm.bind(this)
        //     });
        // }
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

    _addForm(customFormFields) {
        let innerWrapper = document.createElement("div");
        innerWrapper.classList.add("flex-1", "px-6", "py-4");

        customFormFields.forEach((field) => {
            let element;
            switch (field.type) {
            case "text":
            case "email":
            case "number":
            case "phone":
                element = document.createElement("input");
                element.classList.add("rounded-lg", "shadow-1", "h-11", "border", "border-base-30", "w-full", "text-base-100", "placeholder-base-40", "text-sm", "py-2.5", "px-4", "w-full", "mt-2", "w-full", "mt-2");
                element.type = field.type;
                break;
            case "textarea":
                element = document.createElement("textarea");
                element.classList.add("w-full", "mt-2", "border", "text-sm", "placeholder:text-base-40", "border-base-30", "rounded-lg", "small-scroll", "shadow-1", "py-2.5", "px-4", "resize-none", "min-h-[80px]");
                break;
            case "radio":
            case "checkbox":
                element = document.createElement("div");
                element.classList.add("flex", "items-center", "gap-4", "mt-4");
                field.options.forEach((option) => {
                    let optionElement = document.createElement("input");
                    optionElement.type = field.type;
                    optionElement.value = option.label;
                    let label = document.createElement("label");
                    label.textContent = option.label;
                    label.appendChild(optionElement);
                    element.appendChild(label);
                });
                break;
            case "select":
                element = document.createElement("select");
                field.options.forEach((option) => {
                    let optionElement = document.createElement("option");
                    optionElement.value = option.label;
                    optionElement.textContent = option.label;
                    element.appendChild(optionElement);
                });
                break;
            }
            if (element) {
                element.name = field.slug;
                element.classList.add("block");
                element.placeholder = field.placeholder ?? "";
                let label = document.createElement("label");
                label.textContent = field.label;
                label.appendChild(element);
                innerWrapper.appendChild(label);
            }
        });
        this.wrapper.appendChild(innerWrapper);
        return this.wrapper;
    }

    save(blockContent) {
        const img = blockContent.querySelector("img");
        const caption = blockContent.querySelector("[contenteditable]");
        if (img !== null) {
            return Object.assign(this.data, {
                url: img.src,
                caption: caption.innerHTML || ""
            });
        }
    }

    renderSettings() {
        const wrapper = document.createElement("div");

        this.settings.forEach(tune => {
            let button = document.createElement("div");

            button.title = tune.title;
            button.classList.add(this.api.styles.settingsButton);
            button.classList.toggle(this.api.styles.settingsButtonActive, this.data[tune.name]);
            button.innerHTML = tune.icon;
            wrapper.appendChild(button);

            button.addEventListener("click", () => {
                this._toggleTune(tune.name);
                button.classList.toggle(this.api.styles.settingsButtonActive);
            });
        });

        return wrapper;
    }

    _toggleTune(tune) {
        this.data[tune] = !this.data[tune];
        this._acceptTuneView();
    }


    /**
     * Add specified class corresponds with activated tunes
     * @private
     */
    _acceptTuneView() {
        this.settings.forEach(tune => {
            this.wrapper.classList.toggle(tune.name, !!this.data[tune.name]);
            // if (tune.name === 'stretched') {
            //     this.block.stretched = !!this.data.stretched;
            // }
        });
    }
}
