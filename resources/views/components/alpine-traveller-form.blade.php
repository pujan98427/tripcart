{{-- Alpine.js Traveller Form Component --}}
<div x-data="travellerForm()">
    <div x-show="isDataAvailable">
        {{-- Traveler Form Section Component --}}
        <template x-for="(travelerType, type) in { lead: formData.lead_travelers, additional: formData.additional_travelers }" :key="type">
            <div x-show="travelerType && travelerType.length > 0" class="mb-8">
                <h2 class="text-xl font-semibold mb-4" x-text="type === 'lead' ? 'Lead Traveler' : 'Additional Travelers'"></h2>
                <template x-for="(section, sectionIndex) in travelerType" :key="section.id">
                    <div class="mb-6">
                        
                        <label x-show="section.groupLabel"  class="font-semibold text-tc_sm block mb-2">
                            <span x-text="section.groupLabel"></span>
                            <span  class="text-red-500">*</span>
                        </label>
                        <div :class="`grid grid-cols-1 md:grid-cols-${section.columns.length} gap-4`">
                            <template x-for="(column, columnIndex) in section.columns" :key="column.id">
                                <div>
                                    <template x-for="(field, fieldIndex) in column.fields" :key="field.id">
                                        <div class="">
                                            <template x-if="field.label !== null" x-show="field.label !== null">
                                                <label :for="`${type}-field-${field.id}`" class="font-semibold text-tc_sm block mb-1">
                                                    <span x-text="field.label"></span>
                                                    <span x-show="field.required" class="text-red-500">*</span>
                                                </label>
                                            </template>
                                         
                                            <template x-if="field.type === 'email' || field.type === 'text' || field.type === 'number' || field.type === 'telephone'">
                                                <input
                                                    :type="field.type"
                                                    :id="`${type}-field-${field.id}`"
                                                    :placeholder="field.placeholder"
                                                    :required="field.required"
                                                    :disabled="field.disable"
                                                    :class="[field.class, 'rounded shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm pl-4']"
                                                />
                                            </template>
                                            <template x-if="field.type === 'select' || field.type === 'country'">
                                                <select
                                                    :id="`${type}-field-${field.id}`"
                                                    :required="field.required"
                                                    :disabled="field.disable"
                                                    :class="[field.class, 'sass-ui text-[16px] border-2 h-14 border-[rgb(var(--base-color-30))] pl-4 py-2 pr-8 w-full rounded']"
                                                >
                                                    <option value="" x-text="field.placeholder"></option>
                                                    <template x-for="option in field.options" :key="option.value">
                                                        <option :value="option.value" x-text="option.label"></option>
                                                    </template>
                                                </select>
                                            </template>
                                            <template x-if="field.type === 'date'">
                                                <div class="">
                                                    <input
                                                        type="date"
                                                        :id="`${type}-field-${field.id}`"
                                                        :required="field.required"
                                                        :disabled="field.disable"
                                                        :class="[field.class, 'rounded shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm px-4']"
                                                    />

                                                </div>
                                            </template>
                                            <template x-if="field.description !== null" x-show="field.description !== null">
                                                <p x-if="field.description" class="mt-1 text-sm text-gray-500" x-text="field.description"></p>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </template>
    </div>
</div>

@push("scripts")
    <script>
        // Main Form Component
        function travellerForm() {
            return {
                formData: {
                    lead_travelers: [],
                    additional_travelers: [],
                    custom_checkout_enabled: true
                },
                formValues: {},
                errors: {},
                isDataAvailable: false,

                init() {
                    // Initialize form data from the server
                    this.formData = @json($formData ?? null);
                    this.isDataAvailable = this.formData !== null && this.formData.lead_travelers !== null;
                    
                    if (this.isDataAvailable) {
                        this.initializeFormValues();
                    }
                },

                initializeFormValues() {
                    // Initialize lead travelers form values
                    if (this.formData.lead_travelers) {
                        this.formData.lead_travelers.forEach((section) => {
                            section.columns.forEach((column) => {
                                column.fields.forEach((field) => {
                                    if (!field.disable) {
                                        this.formValues[`lead-${field.id}`] = '';
                                    }
                                });
                            });
                        });
                    }

                    // Initialize additional travelers form values
                    if (this.formData.additional_travelers) {
                        this.formData.additional_travelers.forEach((section) => {
                            section.columns.forEach((column) => {
                                column.fields.forEach((field) => {
                                    if (!field.disable) {
                                        this.formValues[`additional-${field.id}`] = '';
                                    }
                                });
                            });
                        });
                    }
                },

                validateField(field, prefix) {
                    const fieldId = `${prefix}-${field.id}`;
                    if (field.required && !this.formValues[fieldId]) {
                        this.errors[fieldId] = `${field.label || field.placeholder} is required`;
                        return false;
                    }
                    return true;
                },
            };
        }

        // Register Alpine.js Components
        document.addEventListener('alpine:init', () => {
            Alpine.data('travellerForm', travellerForm);
        });
    </script>
@endpush
