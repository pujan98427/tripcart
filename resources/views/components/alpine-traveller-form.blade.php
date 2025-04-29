{{-- Alpine.js Traveller Form Component --}}
<div x-data="travellerForm()" class="space-y-6">
    <template x-for="(row, rowIndex) in formData.lead_travelers.form_fields" :key="row.id">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <template x-for="(column, colIndex) in row.columns" :key="column.id" >
                <div class="space-y-4">
                    <template x-for="(field, fieldIndex) in column.fields" :key="field.id">
                        <div class="form-group" x-show="!field.disabled">
                            {{-- Form Label Component --}}
                            <div x-data="formLabel()" x-init="init()">
                                <label class="font-semibold text-tc_sm">
                                    <span x-text="field.label"></span>
                                    <span x-show="field.required" class="text-red-500">*</span>
                                </label>
                            </div>

                            {{-- Description Component --}}
                          

                            {{-- Text, Email, and Number Input Fields --}}
                            <template x-if="['text', 'email', 'number','date'].includes(field.type)">
                                <div x-data="formInput()" x-init="init()">
                                    <input 
                                        :type="field.type"
                                        x-model="formValues[field.id]"
                                        class="rounded  shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm pl-4 "
                                        :placeholder="field.placeholder"
                                        :required="field.required"
                                    >
                                </div>
                            </template>
                            <div x-data="formDescription()" x-init="init()">
                                <p x-show="field.description" class="mt-1 text-sm text-gray-500" x-text="field.description"></p>
                            </div>

                            {{-- Textarea Field --}}
                            <template x-if="field.type === 'textarea'">
                                <div x-data="formTextarea()" x-init="init()">
                                    <textarea 
                                        x-model="formValues[field.id]"
                                        class="mt-1.5 w-full border border-base-30 min-h-[100px] text-sm rounded shadow-1 py-2.5 px-4"
                                        :placeholder="field.placeholder"
                                        :required="field.required"
                                        rows="3"
                                    ></textarea>
                                </div>
                            </template>

                          

                            {{-- Country Selection Dropdown --}}
                            <template x-if="field.type === 'country'">
                                <div x-data="formSelect()" x-init="init()">
                                    <select 
                                        x-model="formValues[field.id]"
                                        class=" sass-ui text-[16px] border-2 h-14 border-[rgb(var(--base-color-30))] pl-4 py-2 pr-8 w-full rounded"
                                        :required="field.required"
                                    >
                                        <option value="">Select a country</option>
                                        <template x-for="country in countries" :key="country.id">
                                            <option :value="country.id" x-text="country.name"></option>
                                        </template>
                                    </select>
                                </div>
                            </template>

                            {{-- Error Message --}}
                            <div x-data="formError()" x-init="init()">
                                <p x-show="errors[field.id]" class="mt-1 text-sm text-red-600" x-text="errors[field.id]"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </template>
</div>

@push('scripts')
<script>
// Reusable Form Components
function formLabel() {
    return {
        init() {
            // Component initialization
        }
    }
}

function formInput() {
    return {
        init() {
            // Component initialization
        }
    }
}

function formTextarea() {
    return {
        init() {
            // Component initialization
        }
    }
}

function formDate() {
    return {
        init() {
            // Component initialization
        }
    }
}

function formSelect() {
    return {
        init() {
            // Component initialization
        }
    }
}

function formError() {
    return {
        init() {
            // Component initialization
        }
    }
}

function formDescription() {
    return {
        init() {
            // Component initialization
        }
    }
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
                                        type: 'text',
                                        label: 'First Name',
                                        placeholder: 'Enter your First Name',
                                        description: 'hello this is description',
                                        required: true,
                                        disabled: false
                                    }
                                ]
                            },
                            {
                                id: 1745831947465,
                                fields: [
                                    {
                                        id: 1745831956561,
                                        type: 'text',
                                        label: 'Last Name',
                                        placeholder: 'Enter your Last Name',
                                        description: null,
                                        required: true,
                                        disabled: false
                                    }
                                ]
                            }
                        ]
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
                                        placeholder: 'Enter your Email',
                                        description: null,
                                        required: true,
                                        disabled: false
                                    }
                                ]
                            },
                            {
                                id: 1745910789806,
                                fields: [
                                    {
                                        id: 1745910796307,
                                        type: 'number',
                                        label: 'Phone Number',
                                        placeholder: null,
                                        description: 'this is phone description',
                                        required: true,
                                        disabled: false
                                    }
                                ]
                            }
                        ]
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
                                        label: 'Enter your DOB',
                                        placeholder: null,
                                        description: null,
                                        required: true,
                                        disabled: false
                                    }
                                ]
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
                                        disabled: false
                                    }
                                ]
                            }
                        ]
                    }
                ]
            },
            additional_travelers: null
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
            { id: 10, name: 'Antigua And Barbuda' }
        ],
        formValues: {},
        errors: {},
        
        init() {
            this.initializeFormValues();
        },
        
        initializeFormValues() {
            this.formData.lead_travelers.form_fields.forEach(row => {
                row.columns.forEach(column => {
                    column.fields.forEach(field => {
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
        }
    }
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
});
</script>
@endpush 