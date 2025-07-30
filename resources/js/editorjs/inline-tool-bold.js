import { IconBold } from '@codexteam/icons';

export default class CustomBold {
    static get isInline() {
        return true;
    }

    static get sanitize() {
        return {
            b: {},
            strong: {}, // add support for strong tag
        };
    }

    static get pasteConfig() {
        return {
            tags: ['b', 'strong'],
        };
    }

    constructor({ api }) {
        this.api = api;

        this.button = null;
        this.tag = 'B';
        this.class = this.api.styles.inlineToolButton;
    }

    render() {
        this.button = document.createElement('button');
        this.button.type = 'button';
        this.button.innerHTML = IconBold;
        this.button.classList.add(this.class);

        return this.button;
    }

    surround(range) {
        if (this.state) {
            this.unwrap(range);
        } else {
            this.wrap(range);
        }
    }

    wrap(range) {
        const selectedText = range.extractContents();
        const mark = document.createElement(this.tag);
        mark.appendChild(selectedText);
        range.insertNode(mark);
        this.api.selection.expandToTag(mark);
    }

    unwrap(range) {
        const mark = this.api.selection.findParentTag(this.tag) ||
            this.api.selection.findParentTag('STRONG');
        if (!mark) return;

        const text = document.createTextNode(mark.textContent);
        mark.parentNode.replaceChild(text, mark);
        this.api.selection.expandToTag(text);
    }

    checkState(selection) {
        const mark = this.api.selection.findParentTag(this.tag) ||
            this.api.selection.findParentTag('STRONG');
        this.state = !!mark;

        if (this.button) {
            this.button.classList.toggle(this.api.styles.inlineToolButtonActive, this.state);
        }
    }

    get state() {
        return this._state;
    }

    set state(val) {
        this._state = val;
    }
}
