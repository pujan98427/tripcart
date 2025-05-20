<div class="">
    <style>
        .remove-spin-button::-webkit-outer-spin-button,
        .remove-spin-button::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .remove-spin-button[type="number"] {
            -moz-appearance: textfield;
        }
    </style>
    <form class="mt-6 space-y-4 md:space-y-6">
        @if ($errors)
            @foreach ($errors as $error)
                @if (
                    !str_contains($error, 'person.') &&
                        !str_contains($error, 'category') &&
                        !str_contains($error, 'accommodation') &&
                        !str_contains($error, 'terms'))
                    <span class="text-red-500 error-element block">{{ $error }}</span>
                @endif
            @endforeach
        @endif
        @foreach ($travellers as $traveller_index => $traveller)
            @php
                $travellerFormFields = $traveller_index == 0 ? $formData['lead_travelers'] : $formData['additional_travelers'];
            @endphp
            <div class="space-y-4 md:space-y-6">
                <h4 class="text-tc_lg inline-flex items-center gap-2">
                    {{ $translations['Traveller'] }} {{ $loop->iteration }}
                    <span>
                    @if($loop->index === 0)
                        ({{ $translations['Lead Traveller'] }})
                    @else
                        ({{ $traveller=='Adult' ? $translations['Adult'] : ($traveller=='Child' ? $translations['Child'] : $traveller) }})
                    @endif
                    </span>
                </h4>
                <input id="category-{{ $traveller_index }}" type="hidden" name="person[{{ $loop->index }}][category]" form="checkout-form" value="{{ $traveller }}"/>
                @foreach ($travellerFormFields as $sectionIndex => $section)
                    <div class="mb-6">
                        @if($section['groupLabel'])
                            <label class="font-semibold text-tc_sm block mb-2">
                                <span>{{ $section['groupLabel'] }}</span>
                                @php
                                    $hasRequiredField = collect($section['columns'])->contains(function ($column) {
                                        return collect($column['fields'])->contains(function ($field) {
                                            return isset($field['required']) && $field['required'] === true;
                                        });
                                    });
                                @endphp
                                @if ($hasRequiredField)
                                <span class="text-red-500">*</span>
                                @endif
                            </label>
                        @endif
                        <div class="grid grid-cols-1 md:grid-cols-{{ count($section['columns']) }} gap-4">
                            @foreach ($section['columns'] as $columnIndex => $column)
                                <div>
                                    @foreach ($column['fields'] as $fieldIndex => $field)
                                        <div class="form-group">
                                            @if ($field['label'] !== null)
                                                <label for="{{ $field['name'] }}-{{ $traveller_index }}" class="font-semibold text-tc_sm block mb-1">
                                                    {{ $field['label'] }}
                                                    @if ($field['required'])
                                                        <span class="text-red-500">*</span>
                                                    @endif
                                                </label>
                                            @endif
                                            
                                            @if (in_array($field['type'], ['text', 'email', 'number', 'telephone']))
                                                <input
                                                    form="checkout-form"
                                                    type="{{ $field['type'] }}"
                                                    id="{{ $field['name'] }}-{{ $traveller_index }}"
                                                    name="person[{{ $loop->index }}][{{ $field['name'] }}]"
                                                    placeholder="{{ $field['placeholder'] }}"
                                                    value="{{ $oldData['person'][$loop->index][$field['name']] ?? '' }}"
                                                    @if ($field['required']) required @endif
                                                    @if ($field['disable']) disabled @endif
                                                    class="rounded shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm pl-4"
                                                />
                                            @endif
    
                                            @if ($field['type'] == 'select')
                                                <select
                                                    form="checkout-form"
                                                    id="{{ $field['name'] }}-{{ $traveller_index }}"
                                                    name="person[{{ $loop->index }}][{{ $field['name'] }}]"
                                                    @if ($field['required']) required @endif
                                                    @if ($field['disable']) disabled @endif
                                                    class="sass-ui text-[16px] border-2 h-14 border-[rgb(var(--base-color-30))] pl-4 py-2 pr-8 w-full rounded"
                                                >
                                                    <option value="">{{ $field['placeholder'] }}</option>
                                                    @foreach ($field['options'] as $option)
                                                        <option value="{{ $option['value'] }}" @if($oldData['person'][$loop->index][$field['name']] ?? '' == $option['value']) selected @endif>{{ $option['label'] }}</option>
                                                    @endforeach
                                                </select>
                                            @endif
                                            @if ($field['type'] == 'country')
                                                <select
                                                    form="checkout-form"
                                                    id="{{ $field['name'] }}-{{ $traveller_index }}"
                                                    name="person[{{ $loop->index }}][{{ $field['name'] }}]"
                                                    @if ($field['required']) required @endif
                                                    @if ($field['disable']) disabled @endif
                                                    class="sass-ui text-[16px] border-2 h-14 border-[rgb(var(--base-color-30))] pl-4 py-2 pr-8 w-full rounded"
                                                >
                                                    <option value="">{{ $field['placeholder'] }}</option>
                                                    @foreach ($nationalities as $nationality)
                                                        <option value="{{ $nationality['id'] }}" @if($oldData['person'][$loop->index][$field['name']] ?? '' == $nationality['id']) selected @endif>{{ $nationality['name'] }}</option>
                                                    @endforeach
                                                </select>
                                            @endif
    
                                            @if ($field['type'] === 'date')
                                                <input
                                                    form="checkout-form"
                                                    type="date"
                                                    id="{{ $field['name'] }}-{{ $traveller_index }}"
                                                    name="person[{{ $loop->index }}][{{ $field['name'] }}]"
                                                    value="{{ $oldData['person'][$loop->index][$field['name']] ?? '' }}"
                                                    @if ($field['required']) required @endif
                                                    @if ($field['disable']) disabled @endif
                                                    class="rounded shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm px-4"
                                                />
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
            @if (!$loop->last)
                <div class="border-b border-[rgb(var(--base-color-30))] my-4  md:my-8">
                </div>
            @endif
        @endforeach
    </form>
</div>

<script>
    setTimeout(() => {
        const firstErrorLabel = document.querySelector('.error-message-label');
        if (firstErrorLabel && firstErrorLabel.textContent.trim() !== "") {
            firstErrorLabel.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
            const inputField = firstErrorLabel.closest('div').querySelector('input, select, textarea');
            if (inputField) {
                inputField.focus();
            }
        }
    }, 500);
</script>
