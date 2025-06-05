{{-- Alpine.js Traveller Form Component --}}
<div x-data="travellerForm({{ $travellerCount }})" x-init="init()">
    <div x-show="isDataAvailable">
        {{-- Lead Traveler Section --}}
        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-4">Lead Traveler</h2>
            <template x-for="(section, sectionIndex) in formData.lead_travelers" :key="section.id">
                <div class="mb-6">
                    <div :class="`grid grid-cols-1 md:grid-cols-${section.columns.length} gap-4`">
                        <template x-for="(column, columnIndex) in section.columns" :key="column.id">
                            <div>
                                <template x-for="(field, fieldIndex) in column.fields" :key="field.id">
                                    <div class="form-group">
                                        <template x-if="field.label !== null">
                                            <label :for="`lead-field-${field.id}`" class="font-semibold text-tc_sm block mb-1">
                                                <span x-text="field.label"></span>
                                                <span x-show="field.required" class="text-red-500">*</span>
                                            </label>
                                        </template>
                                        
                                        <template x-if="field.type === 'text' || field.type === 'email' || field.type === 'number'">
                                            <input
                                                :type="field.type"
                                                :id="`lead-field-${field.id}`"
                                                :placeholder="field.placeholder"
                                                :required="field.required"
                                                :disabled="field.disable"
                                                x-model="formValues[`lead-${field.id}`]"
                                                class="rounded shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm pl-4"
                                            />
                                        </template>

                                        <template x-if="field.type === 'select' || field.type === 'country'">
                                            <select
                                                :id="`lead-field-${field.id}`"
                                                :required="field.required"
                                                :disabled="field.disable"
                                                x-model="formValues[`lead-${field.id}`]"
                                                class="sass-ui text-[16px] border-2 h-14 border-[rgb(var(--base-color-30))] pl-4 py-2 pr-8 w-full rounded"
                                            >
                                                <option value="" x-text="field.placeholder"></option>
                                                <template x-for="option in field.options" :key="option.value">
                                                    <option :value="option.value" x-text="option.label"></option>
                                                </template>
                                            </select>
                                        </template>

                                        <template x-if="field.type === 'date'">
                                            <input
                                                type="date"
                                                :id="`lead-field-${field.id}`"
                                                :required="field.required"
                                                :disabled="field.disable"
                                                x-model="formValues[`lead-${field.id}`]"
                                                class="rounded shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm px-4"
                                            />
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>
        <div class="mb-4">
            <p class="text-lg font-semibold">Total Travellers: <span x-text="travellerCount"></span></p>
        </div>
        {{-- Additional Travelers Section --}}
        <template x-if="travellerCount > 1">
            <div class="mt-8">
                <h2 class="text-xl font-semibold mb-4">Additional Travelers</h2>
                <template x-for="(traveler, index) in additionalTravelers" :key="index">
                    <div class="mb-8 p-4 border border-gray-200 rounded-lg">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium" x-text="`Traveler ${index + 2}`"></h3>
                            <button 
                                @click="removeAdditionalTraveler(index)"
                                class="text-red-500 hover:text-red-700"
                            >
                                Remove
                            </button>
                        </div>
                        <template x-for="(section, sectionIndex) in formData.lead_travelers" :key="section.id">
                            <div class="mb-6">
                                <div :class="`grid grid-cols-1 md:grid-cols-${section.columns.length} gap-4`">
                                    <template x-for="(column, columnIndex) in section.columns" :key="column.id">
                                        <div>
                                            <template x-for="(field, fieldIndex) in column.fields" :key="field.id">
                                                <div class="form-group">
                                                    <template x-if="field.label !== null">
                                                        <label :for="`additional-${index}-field-${field.id}`" class="font-semibold text-tc_sm block mb-1">
                                                            <span x-text="field.label"></span>
                                                            <span x-show="field.required" class="text-red-500">*</span>
                                                        </label>
                                                    </template>
                                                    
                                                    <template x-if="field.type === 'text' || field.type === 'email' || field.type === 'number'">
                                                        <input
                                                            :type="field.type"
                                                            :id="`additional-${index}-field-${field.id}`"
                                                            :placeholder="field.placeholder"
                                                            :required="field.required"
                                                            :disabled="field.disable"
                                                            x-model="formValues[`additional-${index}-${field.id}`]"
                                                            class="rounded shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm pl-4"
                                                        />
                                                    </template>

                                                    <template x-if="field.type === 'select' || field.type === 'country'">
                                                        <select
                                                            :id="`additional-${index}-field-${field.id}`"
                                                            :required="field.required"
                                                            :disabled="field.disable"
                                                            x-model="formValues[`additional-${index}-${field.id}`]"
                                                            class="sass-ui text-[16px] border-2 h-14 border-[rgb(var(--base-color-30))] pl-4 py-2 pr-8 w-full rounded"
                                                        >
                                                            <option value="" x-text="field.placeholder"></option>
                                                            <template x-for="option in field.options" :key="option.value">
                                                                <option :value="option.value" x-text="option.label"></option>
                                                            </template>
                                                        </select>
                                                    </template>

                                                    <template x-if="field.type === 'date'">
                                                        <input
                                                            type="date"
                                                            :id="`additional-${index}-field-${field.id}`"
                                                            :required="field.required"
                                                            :disabled="field.disable"
                                                            x-model="formValues[`additional-${index}-${field.id}`]"
                                                            class="rounded shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm px-4"
                                                        />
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
        </template>
    </div>
</div>

@push("scripts")
    <script>
        // Main Form Component
        function travellerForm(initialCount) {
            return {
                formData: {
                    lead_travelers: [],
                    additional_travelers: [],
                    custom_checkout_enabled: true,
                },
                formValues: {},
                errors: {},
                isDataAvailable: false,
                travellerCount: initialCount,
                additionalTravelers: [],

                init() {
                    // Initialize form data from the server
                    this.formData = @json($formData ?? null);
                    this.isDataAvailable =
                        this.formData !== null &&
                        this.formData.lead_travelers !== null;

                    if (this.isDataAvailable) {
                        this.initializeFormValues();
                        this.updateAdditionalTravelers();
                    }

                    // Listen for traveller count updates from Livewire
                    Livewire.on('update-traveller-specified-count', (category, action) => {
                        this.travellerCount = action === 'add' ? this.travellerCount + 1 : this.travellerCount - 1;
                        this.updateAdditionalTravelers();
                    });
                },

                initializeFormValues() {
                    // Initialize lead travelers form values
                    if (this.formData.lead_travelers) {
                        this.formData.lead_travelers.forEach((section) => {
                            section.columns.forEach((column) => {
                                column.fields.forEach((field) => {
                                    if (!field.disable) {
                                        this.formValues[`lead-${field.id}`] =
                                            '';
                                    }
                                });
                            });
                        });
                    }
                },

                updateAdditionalTravelers() {
                    const additionalCount = Math.max(0, this.travellerCount - 1);
                    this.additionalTravelers = Array(additionalCount).fill({});
                    
                    // Initialize additional traveler form values
                    this.additionalTravelers.forEach((_, index) => {
                        if (this.formData.lead_travelers) {
                            this.formData.lead_travelers.forEach((section) => {
                                section.columns.forEach((column) => {
                                    column.fields.forEach((field) => {
                                        if (!field.disable) {
                                            this.formValues[
                                                `additional-${index}-${field.id}`
                                            ] = '';
                                        }
                                    });
                                });
                            });
                        }
                    });
                },

                removeAdditionalTraveler(index) {
                    this.additionalTravelers.splice(index, 1);
                    this.travellerCount--;
                },

                validateField(field, prefix) {
                    const fieldId = `${prefix}-${field.id}`;
                    if (field.required && !this.formValues[fieldId]) {
                        this.errors[fieldId] =
                            `${field.label || field.placeholder} is required`;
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
