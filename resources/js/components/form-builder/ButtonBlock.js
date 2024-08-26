class Button {
    static get toolbox() {
        return {
            title: 'Button',
            icon: '<svg width="18" height="18" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 5H16V7H4V5Z" fill="currentColor"/><path d="M4 9H16V11H4V9Z" fill="currentColor"/><path d="M4 13H16V15H4V13Z" fill="currentColor"/></svg>'
        };
    }

    constructor({ data }) {
        this.data = {
            text: data.text || 'Submit',
            url: data.url || '',
            style: data.style || 'primary'
        };
    }

    render() {
        this.wrapper = document.createElement('div');
        this.wrapper.style.display = 'flex';
        this.wrapper.style.flexDirection = 'column';
        this.wrapper.style.gap = '10px';

        // Create input for button text
        this.inputText = document.createElement('input');
        this.inputText.type = 'text';
        this.inputText.placeholder = 'Button text';
        this.inputText.value = this.data.text;
        this.inputText.style.padding = '5px';
        this.inputText.style.border = '1px solid #ccc';
        this.inputText.style.borderRadius = '4px';

        // Create input for button URL
        this.inputUrl = document.createElement('input');
        this.inputUrl.type = 'text';
        this.inputUrl.placeholder = 'Button URL';
        this.inputUrl.value = this.data.url;
        this.inputUrl.style.padding = '5px';
        this.inputUrl.style.border = '1px solid #ccc';
        this.inputUrl.style.borderRadius = '4px';

        // Create select for button style
        this.selectStyle = document.createElement('select');
        this.selectStyle.innerHTML = `
            <option value="primary" ${this.data.style === 'primary' ? 'selected' : ''}>Primary</option>
            <option value="secondary" ${this.data.style === 'secondary' ? 'selected' : ''}>Secondary</option>
        `;
        this.selectStyle.style.padding = '5px';
        this.selectStyle.style.border = '1px solid #ccc';
        this.selectStyle.style.borderRadius = '4px';

        // Create the button preview
        this.button = document.createElement('a');
        this.button.innerText = this.data.text;
        this.button.href = this.data.url;
        this.button.type = "submit";
        this.button.className = `btn ${this.data.style}`;
        this.button.style.display = 'inline-block';
        this.button.style.padding = '10px 20px';
        this.button.style.textDecoration = 'none';
        this.button.style.color = '#fff';
        this.button.style.borderRadius = '4px';
        this.updateButtonStyle();

        // Append inputs and button to wrapper
        this.wrapper.appendChild(this.inputText);
        this.wrapper.appendChild(this.inputUrl);
        this.wrapper.appendChild(this.selectStyle);
        this.wrapper.appendChild(this.button);

        // Add event listeners
        this.inputText.addEventListener('input', (event) => {
            this.data.text = event.target.value;
            this.button.innerText = this.data.text;
        });

        this.inputUrl.addEventListener('input', (event) => {
            this.data.url = event.target.value;
            this.button.href = this.data.url;
        });

        this.selectStyle.addEventListener('change', (event) => {
            this.data.style = event.target.value;
            this.updateButtonStyle();
        });

        return this.wrapper;
    }

    updateButtonStyle() {
        this.button.className = `btn ${this.data.style}`;
        if (this.data.style === 'primary') {
            this.button.style.backgroundColor = '#007bff';
        } else if (this.data.style === 'secondary') {
            this.button.style.backgroundColor = '#6c757d';
        }
    }

    save(blockContent) {
        return {
            text: this.data.text,
            url: this.data.url,
            style: this.data.style
        };
    }
}

export default Button;
