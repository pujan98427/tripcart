<script setup>
import RadioToggle from "@/components/RadioToggle.vue";
class ContactFrom {
    static get toolbox() {
        return {
            title: "Custom Form",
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
            html: data.html || "",
        };
        this.wrapper = document.createElement("div");
    }

    render() {
        this.wrapper.classList.add("custom-form-wrapper", "flex", "gap-4");

        if (this.data && this.data.html) {
            this._addForm(this.data.url, this.data.caption);
        } else {
            if (typeof this.addForm === "function") {
                this.addForm({
                    addCustomForm: this._addForm.bind(this)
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

    _addForm(customFormFields) {
        let innerWrapper = document.createElement("div");
        innerWrapper.classList.add("flex-1", "px-6", "py-4");
        customFormFields.forEach((field) => {
            let labelDiv = document.createElement("div");
            // add label element as child to labelDiv with classes text-sm font-semibold text-base-100
            let label = document.createElement("label");
            label.textContent = field.label;
            label.classList.add("text-sm", "font-semibold", "text-base-100");
            labelDiv.appendChild(label);

            if (field.is_required){
                let required = document.createElement("span");
                required.textContent = "Required";
                required.classList.add("ml-1.5", "text-[12px]", "text-base-80", "font-medium", "bg-base-20", "inline-block", "py-0.5", "px-2", "rounded-2xl");
                labelDiv.appendChild(required);
            }

            innerWrapper.appendChild(labelDiv);

            let element;
            switch (field.type) {
            case "text":
            case "email":
            case "number":
            case "phone":
                element = document.createElement("input");
                element.classList.add("w-full", "mt-2", "border", "text-sm", "placeholder:text-base-40", "border-base-30", "rounded-lg", "shadow-1", "py-2.5", "px-4");
                element.type = field.type;
                break;
            case "textarea":
                element = document.createElement("textarea");
                element.classList.add("w-full", "mt-2", "border", "text-sm", "placeholder:text-base-40", "border-base-30", "rounded-lg", "small-scroll", "shadow-1", "py-2.5", "px-4", "resize-none", "min-h-[80px]");
                break;
            case "radio":
                element = document.createElement("div");
                element.classList.add("flex", "items-center", "gap-4", "mt-4");
                field.options.forEach((option, index) => {
                    let radioToggleComponent = document.createElement("RadioToggle");
                    radioToggleComponent.setAttribute(":key", index);
                    radioToggleComponent.setAttribute(":label", option.label);
                    radioToggleComponent.setAttribute(":name", field.slug);
                    element.appendChild(radioToggleComponent);
                });
                break;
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
                element.classList.add("w-full", "mt-2", "border", "text-sm", "pl-4", "py-[7px]", "pr-8", "rounded-lg");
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
                // element.classList.add("block");
                element.placeholder = field.placeholder ?? "";
                // let label = document.createElement("label");
                // label.textContent = field.label;
                // label.appendChild(element);
                innerWrapper.appendChild(element);
            }
        });
        this.wrapper.appendChild(innerWrapper);
        return this.wrapper;
    }

    save(blockContent) {
        const html = blockContent.querySelector("#custom-form-html");
        return Object.assign(this.data, {
            html: html,
        });
    }
}
</script>

<template>
  
</template>

<style scoped>

</style>