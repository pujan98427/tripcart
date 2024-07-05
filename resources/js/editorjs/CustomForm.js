export default class ContactFrom {
    static get toolbox() {
        return {
            title: "Custom Form",
            icon: "<svg width=\"17\" height=\"15\" viewBox=\"0 0 336 276\" xmlns=\"http://www.w3.org/2000/svg\"><path d=\"M291 150V79c0-19-15-34-34-34H79c-19 0-34 15-34 34v42l67-44 81 72 56-29 42 30zm0 52l-43-30-56 30-81-67-66 39v23c0 19 15 34 34 34h178c17 0 31-13 34-29zM79 0h178c44 0 79 35 79 79v118c0 44-35 79-79 79H79c-44 0-79-35-79-79V79C0 35 35 0 79 0z\"/></svg>"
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
        this.wrapper.classList.add("custom-form-wrapper");
        this.addForm({
            addCustomForm: this._addForm.bind(this)
        });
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
        customFormFields.forEach((field) => {
            console.log(field);
        });


        const image = document.createElement("img");
        const caption = document.createElement("div");
        // image.src = url;
        // image.onerror = () => {
        //     console.error("Error loading image:", url);
        //     image.alt = "Image not found";
        // };
        // caption.contentEditable = true;
        // caption.classList.add("image-caption");
        // caption.innerHTML = captionText;
        // //add data placeholder
        // caption.dataset.placeholder = "Caption...";
        //
        // this.wrapper.innerHTML = "";
        // this.wrapper.appendChild(image);
        //
        // if (this.readOnly) {
        //     caption.contentEditable = false;
        // }
        //
        // if (caption.innerHTML || !this.readOnly) {
        //     this.wrapper.appendChild(caption);
        // }

        this._acceptTuneView();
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
