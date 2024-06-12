class Form {
    static get toolbox() {
        return {
            title: 'Form',
            icon: '<svg width="18" height="18" viewBox="0 0 24 24"><path d="M3 6h18v2H3V6zm0 5h12v2H3v-2zm0 5h18v2H3v-2z"/></svg>'
        };
    }

    constructor({ data }) {
        this.data = {
            button_style: 'primary',
            button_text: 'Submit',
            button_url: '/contact-us',
        };

    }

    render() {
        this.wrapper = document.createElement('div');
        //First Name
        this.first_name_label = document.createElement('label');
        this.first_name_label.innerText = this.data.first_name_label || 'First Name:';
        this.first_name_label.contentEditable = true;
        this.first_name_label.style.display = 'inline-block';
        this.first_name_label.style.marginRight = '10px';

        this.first_name_input = document.createElement('input');
        this.first_name_input.type = 'text';
        this.first_name_input.placeholder = 'Enter text';
        this.first_name_input.value = this.data.text || '';

        this.wrapper.appendChild(this.first_name_label);
        this.wrapper.appendChild(this.first_name_input);
        //Last Name
        this.last_name_label = document.createElement('label');
        this.last_name_label.innerText = this.data.last_name_label || 'Last Name:';
        this.last_name_label.contentEditable = true;
        this.last_name_label.style.display = 'inline-block';
        this.last_name_label.style.marginRight = '10px';

        this.last_name_input = document.createElement('input');
        this.last_name_input.type = 'text';
        this.last_name_input.placeholder = 'Enter text';
        this.last_name_input.value = this.data.text || '';

        this.wrapper.appendChild(this.last_name_label);
        this.wrapper.appendChild(this.last_name_input);
        //Email
        this.email_label = document.createElement('label');
        this.email_label.innerText = this.data.email_label || 'Email Address:';
        this.email_label.contentEditable = true;
        this.email_label.style.display = 'inline-block';
        this.email_label.style.marginRight = '10px';

        this.email_input = document.createElement('input');
        this.email_input.type = 'email';
        this.email_input.placeholder = 'Enter email';
        this.email_input.value = this.data.email || '';

        this.wrapper.appendChild(this.email_label);
        this.wrapper.appendChild(this.email_input);
        //contact
        this.contact_label = document.createElement('label');
        this.contact_label.innerText = this.data.contact_label || 'Contact Number:';
        this.contact_label.contentEditable = true;
        this.contact_label.style.display = 'inline-block';
        this.contact_label.style.marginRight = '10px';

        this.contact_input = document.createElement('input');
        this.contact_input.type = 'tel';
        this.contact_input.pattern = '[0-9]{3}-[0-9]{3}-[0-9]{4}';
        this.contact_input.placeholder = 'Enter contact number';
        this.contact_input.value = this.data.contact || '';

        this.wrapper.appendChild(this.contact_label);
        this.wrapper.appendChild(this.contact_input);
        //textarea
        this.test_area_label = document.createElement('label');
        this.test_area_label.innerText = this.data.test_area_label || 'Subject:';
        this.test_area_label.contentEditable = true;
        this.test_area_label.style.display = 'inline-block';
        this.test_area_label.style.marginRight = '10px';

        this.text_area_input = document.createElement('textarea');
        this.text_area_input.placeholder = 'Enter text';
        this.text_area_input.value = this.data.text || '';

        this.wrapper.appendChild(this.test_area_label);
        this.wrapper.appendChild(this.text_area_input);
        //button
        const button = document.createElement('button');
        const inputText = document.createElement('input');
        const inputUrl = document.createElement('input');
        const selectStyle = document.createElement('select');

        inputText.placeholder = 'Button text';
        inputText.value ='Submit';

        inputUrl.placeholder = 'Button URL';
        inputUrl.value = '/contact-us';

        selectStyle.innerHTML = `
        <option value="btn-primary" ${this.data.button_style === 'primary' ? 'selected' : ''}>Primary</option>
        <option value="btn-secondary" ${this.data.button_style === 'secondary' ? 'selected' : ''}>Secondary</option>
        `;

        inputText.addEventListener('input', (event) => {
        this.data.button_text = event.target.value;
        button.innerText = this.data.button_text;
        });

        inputUrl.addEventListener('input', (event) => {
        this.data.button_url = event.target.value;
        button.href = this.data.button_url;
        });

        selectStyle.addEventListener('change', (event) => {
        this.data.button_style = event.target.value;
        button.className = `btn ${this.data.button_style}`;
        });

        button.innerText = this.data.button_text;
        button.href = this.data.button_url;
        button.className = `btn ${this.data.button_style}`;

        this.wrapper.appendChild(inputText);
        this.wrapper.appendChild(inputUrl);
        this.wrapper.appendChild(selectStyle);
        this.wrapper.appendChild(button);
        return this.wrapper;
    }

    save(blockContent) {
        return {
            first_name_label: this.first_name_label.innerText,
            contact: this.input.value,
        };
    }
}

export default Form;
