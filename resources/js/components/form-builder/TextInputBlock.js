class TextInput {
    static get toolbox() {
        return {
            title: 'Text Input',
            icon: '<svg width="18" height="18" viewBox="0 0 24 24"><path d="M3 6h18v2H3V6zm0 5h12v2H3v-2zm0 5h18v2H3v-2z"/></svg>'
        };
    }

    constructor({ data }) {
        this.data = data || {};
    }

    render() {
        this.wrapper = document.createElement('div');

        this.label = document.createElement('label');
        this.label.innerText = this.data.label || 'Label:';
        this.label.contentEditable = true;
        this.label.style.display = 'inline-block';
        this.label.style.marginRight = '10px';

        this.input = document.createElement('input');
        this.input.type = 'text';
        this.input.placeholder = 'Enter text';
        this.input.value = this.data.text || '';

        this.wrapper.appendChild(this.label);
        this.wrapper.appendChild(this.input);

        return this.wrapper;
    }

    save(blockContent) {
        return {
            label: this.label.innerText,
            text: this.input.value,
        };
    }
}

export default TextInput;
