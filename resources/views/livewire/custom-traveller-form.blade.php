{{-- Main container for the custom traveller form --}}
<div>
    {{-- Check if form data exists and has lead travelers section --}}
    @if(isset($formData['lead_travelers']['form_fields']))
    <div class="space-y-6">
        {{-- Loop through each row in the form --}}
        @foreach($formData['lead_travelers']['form_fields'] as $row)
            {{-- Count how many columns have enabled fields in this row --}}
            @php
                $enabledColumns = collect($row['columns'])->filter(function($column) {
                    return collect($column['fields'])->contains(function($field) {
                        return !$field['disabled'];
                    });
                })->count();
            @endphp
            
            {{-- Only render the row if it has enabled columns --}}
            @if($enabledColumns > 0)
            <div class="grid grid-cols-1 md:grid-cols-{{ $enabledColumns }} gap-4">
                {{-- Loop through each column in the row --}}
                @foreach($row['columns'] as $column)
                    {{-- Check if this column has any enabled fields --}}
                    @php
                        $hasEnabledFields = collect($column['fields'])->contains(function($field) {
                            return !$field['disabled'];
                        });
                    @endphp
                    
                    {{-- Only render the column if it has enabled fields --}}
                    @if($hasEnabledFields)
                    <div class="space-y-4">
                        {{-- Loop through each field in the column --}}
                        @foreach($column['fields'] as $field)
                            {{-- Only render enabled fields --}}
                            @if(!$field['disabled'])
                            <div class="form-group">
                                {{-- Text, Email, and Number Input Fields --}}
                                @if($field['type'] === 'text' || $field['type'] === 'email' || $field['type'] === 'number')
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    {{ $field['label'] }}
                                    {{-- Show required indicator if field is required --}}
                                    @if($field['required'])
                                    <span class="text-red-500">*</span>
                                    @endif
                                </label>
                                <input 
                                    type="{{ $field['type'] }}"
                                    wire:model="formValues.{{ $field['id'] }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                                    placeholder="{{ $field['placeholder'] }}"
                                >
                                {{-- Show field description if exists --}}
                                @if($field['description'])
                                <p class="mt-1 text-sm text-gray-500">{{ $field['description'] }}</p>
                                @endif

                                {{-- Textarea Field --}}
                                @elseif($field['type'] === 'textarea')
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    {{ $field['label'] }}
                                    @if($field['required'])
                                    <span class="text-red-500">*</span>
                                    @endif
                                </label>
                                <textarea 
                                    wire:model="formValues.{{ $field['id'] }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                                    placeholder="{{ $field['placeholder'] }}"
                                    rows="3"
                                ></textarea>
                                @if($field['description'])
                                <p class="mt-1 text-sm text-gray-500">{{ $field['description'] }}</p>
                                @endif

                                {{-- Date Input Field --}}
                                @elseif($field['type'] === 'date')
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    {{ $field['label'] }}
                                    @if($field['required'])
                                    <span class="text-red-500">*</span>
                                    @endif
                                </label>
                                <input 
                                    type="date"
                                    wire:model="formValues.{{ $field['id'] }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                                >
                                @if($field['description'])
                                <p class="mt-1 text-sm text-gray-500">{{ $field['description'] }}</p>
                                @endif

                                {{-- Checkbox Field with Options --}}
                                @elseif($field['type'] === 'checkbox')
                                <div class="space-y-2">
                                    {{-- Show field label if exists --}}
                                    @if($field['label'])
                                    <label class="block text-sm font-medium text-gray-700">
                                        {{ $field['label'] }}
                                        @if($field['required'])
                                        <span class="text-red-500">*</span>
                                        @endif
                                    </label>
                                    @endif
                                    {{-- List of checkbox options --}}
                                    <ul>
                                        @foreach($field['options'] as $option)
                                        <li>
                                            {{-- Custom checkbox styling --}}
                                            <span class="inline-flex items-center" >
                                                <input 
                                                    type="checkbox"
                                                    id="{{ $field['id'] }}-{{ $option['value'] }}"
                                                    wire:model="formValues.{{ $field['id'] }}"
                                                    value="{{ $option['value'] }}"
                                                    class="hidden simple-checkbox"
                                                >
                                                <span  for="{{ $field['id'] }}-{{ $option['value'] }}" class="rounded border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] cursor-pointer w-5 h-5"></span>
                                            </span>
                                            <label class="text-[rgb(var(--base-color-100))] ml-3 font-medium text-tc_sm">{{ $option['label'] }}</label>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>

                                {{-- Country Selection Dropdown --}}
                                @elseif($field['type'] === 'country')
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    {{ $field['label'] }}
                                    @if($field['required'])
                                    <span class="text-red-500">*</span>
                                    @endif
                                </label>
                                <select 
                                    wire:model="formValues.{{ $field['id'] }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                                >
                                    <option value="">Select a country</option>
                                    @foreach($countries as $country)
                                    <option value="{{ $country['id'] }}">{{ $country['name'] }}</option>
                                    @endforeach
                                </select>
                                @if($field['description'])
                                <p class="mt-1 text-sm text-gray-500">{{ $field['description'] }}</p>
                                @endif
                                @endif
                            </div>
                            @endif
                        @endforeach
                    </div>
                    @endif
                @endforeach
            </div>
            @endif
        @endforeach
    </div>
    @endif
</div>