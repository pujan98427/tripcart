{{-- Alpine.js Traveller Form Component --}}
<div x-data="{
    form_fields: [
        {
            id: 1745831892395,
            columns: [
                {
                    id: 1745831892396,
                    fields: [
                        {
                            id: 1745831913146,
                            type: 'email',
                            label: 'First Name',
                            placeholder: 'Enter your First Name',
                            description: null,
                            required: true,
                            disable: false,
                        },
                    ],
                },
                {
                    id: 1745831947465,
                    fields: [
                        {
                            id: 1745831956561,
                            type: 'email',
                            label: 'Last Name',
                            placeholder: 'Enter your Email here...',
                            description: null,
                            required: true,
                        },
                    ],
                },
            ],
        },
        {
            id: 1745910748425,
            columns: [
                {
                    id: 1745910748425.6245,
                    fields: [
                        {
                            id: 1745910748425.7888,
                            type: 'email',
                            label: 'Email Address',
                            placeholder: 'Enter your First Name',
                            description: null,
                            required: true,
                            disable: false,
                        },
                    ],
                },
                {
                    id: 1745910789806,
                    fields: [
                        {
                            id: 1745910796307,
                            type: 'number',
                            label: 'Phone Number',
                            placeholder: null,
                            description: null,
                            required: true,
                            disable: false,
                        },
                    ],
                },
            ],
        },
        {
            id: 1745831943993,
            columns: [
                {
                    id: 1745831943995,
                    fields: [
                        {
                            id: 1745832254437,
                            type: 'date',
                            label: 'Enter you DOB',
                            placeholder: null,
                            description: null,
                            required: true,
                            disable: false,
                        },
                    ],
                },
                {
                    id: 1745910720045,
                    fields: [
                        {
                            id: 1745910723691,
                            type: 'country',
                            label: 'Nationality',
                            placeholder: null,
                            description: null,
                            required: false,
                            disable: false,
                            options: [
                                {
                                    label: 'Option 1',
                                    value: 'Option 1',
                                },
                                {
                                    label: 'Option 2',
                                    value: 'Option 2',
                                },
                            ],
                        },
                    ],
                },
            ],
        },
        {
            id: 1745990234093,
            columns: [
                {
                    id: 1745990234094,
                    fields: [
                        {
                            id: 1745990238541,
                            type: 'select',
                            label: 'Select your Gender',
                            placeholder: 'select your gender',
                            description: null,
                            required: false,
                            disable: false,
                            options: [
                                {
                                    label: 'Male',
                                    value: 'Option 1',
                                },
                                {
                                    label: 'Female',
                                    value: 'Option 2',
                                },
                                {
                                    label: 'Other',
                                    value: 'Option 3',
                                },
                            ],
                        },
                    ],
                },
            ],
        },
        {
            id: 1745990298959,
            columns: [
                {
                    id: 1745990298960,
                    fields: [
                        {
                            id: 1745990309268,
                            type: 'checkbox',
                            label: 'Checkbox',
                            placeholder: null,
                            description: null,
                            required: false,
                            disable: false,
                            options: [
                                {
                                    label: 'Option 1',
                                    value: 'Option 1',
                                },
                                {
                                    label: 'Option 2',
                                    value: 'Option 2',
                                },
                                {
                                    label: 'Option 3',
                                    value: 'Option 3',
                                },
                                {
                                    label: 'Option 4',
                                    value: 'Option 4',
                                },
                            ],
                        },
                    ],
                },
                {
                    id: 1745990334854,
                    fields: [
                        {
                            id: 1745990339696,
                            type: 'radio',
                            label: 'Radio option',
                            placeholder: null,
                            description: null,
                            required: false,
                            disable: false,
                            options: [
                                {
                                    label: 'Option 1',
                                    value: 'Option 1',
                                },
                                {
                                    label: 'Option 2',
                                    value: 'Option 2',
                                },
                            ],
                        },
                    ],
                },
            ],
        },
    ],
    getActiveColumns(row) {
        return row.columns.filter(column => !column.disabled);
    }
}">
    <template x-for="(row, rowIndex) in form_fields" :key="row.id">
        <div class="mb-6">
            <div :class="`grid grid-cols-1 md:grid-cols-${getActiveColumns(row).length} gap-4`">
                <template x-for="(column, columnIndex) in row.columns" :key="column.id">
                    <div x-show="!column.disabled">
                        <template x-for="(field, fieldIndex) in column.fields" :key="field.id">
                            <div class="mb-4">
                                <label :for="'field-' + field.id" class="font-semibold text-tc_sm block mb-1">
                                    <span x-text="field.label"></span>
                                    <span x-show="field.required" class="text-red-500">*</span>
                                </label>
                                <template x-if="field.type === 'email' || field.type === 'text' || field.type === 'number'">
                                    <input
                                        :type="field.type"
                                        :id="'field-' + field.id"
                                        :placeholder="field.placeholder"
                                        :required="field.required"
                                        :disabled="field.disable"
                                        class="rounded shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm pl-4"
                                    />
                                </template>
                                <template x-if="field.type === 'select' || field.type === 'country'">
                                    <select
                                        :id="'field-' + field.id"
                                        :required="field.required"
                                        :disabled="field.disable"
                                        class="sass-ui text-[16px] border-2 h-14 border-[rgb(var(--base-color-30))] pl-4 py-2 pr-8 w-full rounded"
                                    >
                                        <option value="" x-text="field.placeholder"></option>
                                        <template x-for="option in field.options" :key="option.value">
                                            <option :value="option.value" x-text="option.label"></option>
                                        </template>
                                    </select>
                                </template>
                                <template x-if="field.type === 'checkbox'">
                                    <div class="space-y-2">
                                        <template x-for="option in field.options" :key="option.value">
                                            <div class="flex items-center">
                                                <input
                                                    type="checkbox"
                                                    :id="'field-' + field.id + '-' + option.value"
                                                    :value="option.value"
                                                    :required="field.required"
                                                    :disabled="field.disable"
                                                    class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded"
                                                />
                                                <label :for="'field-' + field.id + '-' + option.value" class="ml-2 block text-sm text-gray-700" x-text="option.label"></label>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                                <template x-if="field.type === 'radio'">
                                    <div class="space-y-2">
                                        <template x-for="option in field.options" :key="option.value">
                                            <div class="flex items-center">
                                                <input
                                                    type="radio"
                                                    :id="'field-' + field.id + '-' + option.value"
                                                    :name="'field-' + field.id"
                                                    :value="option.value"
                                                    :required="field.required"
                                                    :disabled="field.disable"
                                                    class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300"
                                                />
                                                <label :for="'field-' + field.id + '-' + option.value" class="ml-2 block text-sm text-gray-700" x-text="option.label"></label>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                                <template x-if="field.type === 'date'">
                                    <input
                                        type="date"
                                        :id="'field-' + field.id"
                                        :required="field.required"
                                        :disabled="field.disable"
                                        class="rounded shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm pl-4"
                                    />
                                </template>
                                <p x-if="field.description" class="mt-1 text-sm text-gray-500" x-text="field.description"></p>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </template>
</div>

@push("scripts")
    <script>
        // Reusable Form Components
        function formLabel() {
            return {
                init() {
                    // Component initialization
                },
            };
        }

        function formInput() {
            return {
                init() {
                    // Component initialization
                },
            };
        }

        function formTextarea() {
            return {
                init() {
                    // Component initialization
                },
            };
        }

        function formDate() {
            return {
                init() {
                    // Component initialization
                },
            };
        }

        function formSelect() {
            return {
                init() {
                    // Component initialization
                },
            };
        }

        function formError() {
            return {
                init() {
                    // Component initialization
                },
            };
        }

        function formDescription() {
            return {
                init() {
                    // Component initialization
                },
            };
        }

        // Main Form Component
        function travellerForm() {
            return {
                formData: {
                    lead_travelers: {
                        type: 'lead_traveller',
                        form_fields: [
                            {
                                id: 1745831892395,
                                columns: [
                                    {
                                        id: 1745831892396,
                                        fields: [
                                            {
                                                id: 1745831913146,
                                                type: 'email',
                                                label: 'First Name',
                                                placeholder:
                                                    'Enter your First Name',
                                                description: null,
                                                required: true,
                                                disable: false,
                                            },
                                        ],
                                    },
                                    {
                                        id: 1745831947465,
                                        fields: [
                                            {
                                                id: 1745831956561,
                                                type: 'email',
                                                label: 'Last Name',
                                                placeholder:
                                                    'Enter your Email here...',
                                                description: null,
                                                required: true,
                                            },
                                        ],
                                    },
                                ],
                            },
                            {
                                id: 1745910748425,
                                columns: [
                                    {
                                        id: 1745910748425.6245,
                                        fields: [
                                            {
                                                id: 1745910748425.7888,
                                                type: 'email',
                                                label: 'Email Address',
                                                placeholder:
                                                    'Enter your First Name',
                                                description: null,
                                                required: true,
                                                disable: false,
                                            },
                                        ],
                                    },
                                    {
                                        id: 1745910789806,
                                        fields: [
                                            {
                                                id: 1745910796307,
                                                type: 'number',
                                                label: 'Phone Number',
                                                placeholder: null,
                                                description: null,
                                                required: true,
                                                disable: false,
                                            },
                                        ],
                                    },
                                ],
                            },
                            {
                                id: 1745831943993,
                                columns: [
                                    {
                                        id: 1745831943995,
                                        fields: [
                                            {
                                                id: 1745832254437,
                                                type: 'date',
                                                label: 'Enter you DOB',
                                                placeholder: null,
                                                description: null,
                                                required: true,
                                                disable: false,
                                            },
                                        ],
                                    },
                                    {
                                        id: 1745910720045,
                                        fields: [
                                            {
                                                id: 1745910723691,
                                                type: 'country',
                                                label: 'Nationality',
                                                placeholder: null,
                                                description: null,
                                                required: false,
                                                disable: false,
                                                options: [
                                                    {
                                                        label: 'Option 1',
                                                        value: 'Option 1',
                                                    },
                                                    {
                                                        label: 'Option 2',
                                                        value: 'Option 2',
                                                    },
                                                ],
                                            },
                                        ],
                                    },
                                ],
                            },
                            {
                                id: 1745990234093,
                                columns: [
                                    {
                                        id: 1745990234094,
                                        fields: [
                                            {
                                                id: 1745990238541,
                                                type: 'select',
                                                label: 'Select your Gender',
                                                placeholder:
                                                    'select your gender',
                                                description: null,
                                                required: false,
                                                disable: false,
                                                options: [
                                                    {
                                                        label: 'Male',
                                                        value: 'Option 1',
                                                    },
                                                    {
                                                        label: 'Female',
                                                        value: 'Option 2',
                                                    },
                                                    {
                                                        label: 'Other',
                                                        value: 'Option 3',
                                                    },
                                                ],
                                            },
                                        ],
                                    },
                                ],
                            },
                            {
                                id: 1745990298959,
                                columns: [
                                    {
                                        id: 1745990298960,
                                        fields: [
                                            {
                                                id: 1745990309268,
                                                type: 'checkbox',
                                                label: 'Checkbox',
                                                placeholder: null,
                                                description: null,
                                                required: false,
                                                disable: false,
                                                options: [
                                                    {
                                                        label: 'Option 1',
                                                        value: 'Option 1',
                                                    },
                                                    {
                                                        label: 'Option 2',
                                                        value: 'Option 2',
                                                    },
                                                    {
                                                        label: 'Option 3',
                                                        value: 'Option 3',
                                                    },
                                                    {
                                                        label: 'Option 4',
                                                        value: 'Option 4',
                                                    },
                                                ],
                                            },
                                        ],
                                    },
                                    {
                                        id: 1745990334854,
                                        fields: [
                                            {
                                                id: 1745990339696,
                                                type: 'radio',
                                                label: 'Radio option',
                                                placeholder: null,
                                                description: null,
                                                required: false,
                                                disable: false,
                                                options: [
                                                    {
                                                        label: 'Option 1',
                                                        value: 'Option 1',
                                                    },
                                                    {
                                                        label: 'Option 2',
                                                        value: 'Option 2',
                                                    },
                                                ],
                                            },
                                        ],
                                    },
                                ],
                            },
                        ],
                    },
                },
                countries: [
                    { id: 1, name: 'Afghanistan' },
                    { id: 2, name: 'Aland Islands' },
                    { id: 3, name: 'Albania' },
                    { id: 4, name: 'Algeria' },
                    { id: 5, name: 'American Samoa' },
                    { id: 6, name: 'Andorra' },
                    { id: 7, name: 'Angola' },
                    { id: 8, name: 'Anguilla' },
                    { id: 9, name: 'Antarctica' },
                    { id: 10, name: 'Antigua And Barbuda' },
                ],
                formValues: {},
                errors: {},

                init() {
                    this.initializeFormValues();
                },

                initializeFormValues() {
                    this.formData.lead_travelers.form_fields.forEach((row) => {
                        row.columns.forEach((column) => {
                            column.fields.forEach((field) => {
                                if (!field.disabled) {
                                    this.formValues[field.id] = '';
                                }
                            });
                        });
                    });
                },

                validateField(field) {
                    if (field.required && !this.formValues[field.id]) {
                        this.errors[field.id] = `${field.label} is required`;
                        return false;
                    }
                    return true;
                },
            };
        }

        // Register Alpine.js Components
        document.addEventListener('alpine:init', () => {
            Alpine.data('formLabel', formLabel);
            Alpine.data('formInput', formInput);
            Alpine.data('formTextarea', formTextarea);
            Alpine.data('formDate', formDate);
            Alpine.data('formSelect', formSelect);
            Alpine.data('formError', formError);
            Alpine.data('formDescription', formDescription);
            Alpine.data('formCheckbox', formCheckbox);
            Alpine.data('formRadio', formRadio);
            Alpine.data('formCountrySelect', formCountrySelect);
        });
    </script>
@endpush
